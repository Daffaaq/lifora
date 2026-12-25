<?php

/**
 * CRUD Subtest Target Career
 * Lokasi: lifora/main/target-karir/subtest-karir/subtestKarirController.php
 *
 * GET  ?action=list      daftar subtest + daftar kategori + csrf_token
 * GET  ?action=detail&id=1
 * POST ?action=create    code_category_tc, name_subtest_tc, is_active
 * POST ?action=update    id, code_category_tc, name_subtest_tc, is_active
 * POST ?action=delete    id
 * Tabel subtest tidak punya code_user, jadi pemilik dicek lewat kategorinya.
 */
session_start();
require_once __DIR__ . '/../../../helper/guard.php';
require_once __DIR__ . '/../../../helper/connection.php';

header('Content-Type: application/json; charset=utf-8');

function respond($success, $message, $data = null, $status = 200)
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit();
}

function query($sql, $params = [])
{
    global $connection;
    $stmt = sqlsrv_query($connection, $sql, $params);
    if ($stmt === false) {
        $errors = sqlsrv_errors();
        error_log(print_r($errors, true));
        // 2601 / 2627 = melanggar UNIQUE
        if (in_array($errors[0]['code'] ?? 0, [2601, 2627])) {
            respond(false, 'Data sudah ada.', null, 409);
        }
        respond(false, 'Terjadi kesalahan pada server.', null, 500);
    }
    return $stmt;
}

// ===== Autentikasi: code_user selalu dari session, bukan dari input =====
$code_user = $_SESSION['code_user'] ?? '';
if (!isAuthenticated() || $code_user === '') {
    respond(false, 'Silakan login terlebih dahulu.', null, 401);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$action = $_GET['action'] ?? 'list';
$method = $_SERVER['REQUEST_METHOD'];

if (in_array($action, ['create', 'update', 'delete'], true)) {
    if ($method !== 'POST') {
        respond(false, 'Gunakan method POST.', null, 405);
    }
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        respond(false, 'Token tidak valid, muat ulang halaman.', null, 403);
    }
}

// ===== Helper input =====
function inputId($source)
{
    $id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        respond(false, 'ID tidak valid.', null, 422);
    }
    return $id;
}

function inputSubtest($code_user, $ignore_id = 0)
{
    $category = trim((string) ($_POST['code_category_tc'] ?? ''));
    $name = trim((string) ($_POST['name_subtest_tc'] ?? ''));
    $is_active = (string) ($_POST['is_active'] ?? '1') === '0' ? 0 : 1;

    if ($category === '') {
        respond(false, 'Pilih kategori.', null, 422);
    }
    if (!preg_match('/^.{1,150}$/u', $name)) {
        respond(false, 'Nama subtest wajib diisi, maksimal 150 karakter.', null, 422);
    }

    // Kategori harus milik user yang login
    $stmt = query(
        "SELECT TOP 1 id FROM category_target_carrers WHERE code_category_tc = ? AND code_user = ?",
        [$category, $code_user]
    );
    if (!sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        respond(false, 'Kategori tidak ditemukan.', null, 422);
    }

    $stmt = query(
        "SELECT TOP 1 id FROM subtest_target_carrers
         WHERE code_category_tc = ? AND name_subtest_tc = ? AND id <> ?",
        [$category, $name, $ignore_id]
    );
    if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        respond(false, 'Nama subtest sudah ada di kategori ini.', null, 409);
    }

    return [$category, $name, $is_active];
}

function fetchAll($stmt)
{
    $rows = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $rows[] = $row;
    }
    return $rows;
}

$select = "SELECT s.id, s.code_category_tc, c.name_category_tc,
                  s.code_subtest_tc, s.name_subtest_tc,
                  CAST(s.is_active AS INT) AS is_active,
                  CONVERT(VARCHAR(19), s.created_at, 120) AS created_at
           FROM subtest_target_carrers s
           INNER JOIN category_target_carrers c ON c.code_category_tc = s.code_category_tc
           WHERE c.code_user = ?";

$owned = "code_category_tc IN (SELECT code_category_tc FROM category_target_carrers WHERE code_user = ?)";

switch ($action) {

    // ===== READ =====
    case 'list':
        $items = fetchAll(query($select . " ORDER BY s.created_at DESC, s.id DESC", [$code_user]));
        $categories = fetchAll(query(
            "SELECT code_category_tc, name_category_tc, CAST(is_active AS INT) AS is_active
             FROM category_target_carrers WHERE code_user = ? ORDER BY name_category_tc",
            [$code_user]
        ));
        respond(true, 'OK', [
            'items' => $items,
            'categories' => $categories,
            'csrf_token' => $_SESSION['csrf_token']
        ]);

    case 'detail':
        $stmt = query($select . " AND s.id = ?", [$code_user, inputId($_GET)]);
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        if (!$row) {
            respond(false, 'Data tidak ditemukan.', null, 404);
        }
        respond(true, 'OK', $row);

        // ===== CREATE =====
    case 'create':
        [$category, $name, $is_active] = inputSubtest($code_user);
        $code = 'STC' . date('ymd') . strtoupper(bin2hex(random_bytes(4)));

        query(
            "INSERT INTO subtest_target_carrers (code_category_tc, code_subtest_tc, name_subtest_tc, is_active)
             VALUES (?, ?, ?, ?)",
            [$category, $code, $name, $is_active]
        );
        respond(true, 'Subtest berhasil ditambahkan.', ['code_subtest_tc' => $code], 201);

        // ===== UPDATE =====
    case 'update':
        $id = inputId($_POST);
        [$category, $name, $is_active] = inputSubtest($code_user, $id);

        $stmt = query(
            "UPDATE subtest_target_carrers
             SET code_category_tc = ?, name_subtest_tc = ?, is_active = ?, updated_at = SYSDATETIME()
             WHERE id = ? AND $owned",
            [$category, $name, $is_active, $id, $code_user]
        );
        if (sqlsrv_rows_affected($stmt) < 1) {
            respond(false, 'Data tidak ditemukan.', null, 404);
        }
        respond(true, 'Subtest berhasil diperbarui.');

        // ===== DELETE =====
    case 'delete':
        $stmt = query(
            "DELETE FROM subtest_target_carrers WHERE id = ? AND $owned",
            [inputId($_POST), $code_user]
        );
        if (sqlsrv_rows_affected($stmt) < 1) {
            respond(false, 'Data tidak ditemukan.', null, 404);
        }
        respond(true, 'Subtest berhasil dihapus.');

    default:
        respond(false, 'Action tidak dikenal.', null, 400);
}
