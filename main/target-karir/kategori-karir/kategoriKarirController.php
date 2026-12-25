<?php

/**
 * CRUD Category Target Career
 * Lokasi: lifora/main/category-career/api.php
 *
 * GET  api.php?action=list            daftar + csrf_token
 * GET  api.php?action=detail&id=1
 * POST api.php?action=create          name_category_tc, is_active
 * POST api.php?action=update          id, name_category_tc, is_active
 * POST api.php?action=delete          id
 * Semua POST wajib menyertakan csrf_token.
 */
session_start();
require_once __DIR__ . '../../../../helper/guard.php';
require_once __DIR__ . '../../../../helper/connection.php';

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

function inputCategory($code_user, $ignore_id = 0)
{
    $name = trim((string) ($_POST['name_category_tc'] ?? ''));
    $is_active = (string) ($_POST['is_active'] ?? '1') === '0' ? 0 : 1;

    if (!preg_match('/^.{1,150}$/u', $name)) {
        respond(false, 'Nama kategori wajib diisi, maksimal 150 karakter.', null, 422);
    }

    $stmt = query(
        "SELECT TOP 1 id FROM category_target_carrers
         WHERE code_user = ? AND name_category_tc = ? AND id <> ?",
        [$code_user, $name, $ignore_id]
    );
    if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        respond(false, 'Nama kategori sudah ada.', null, 409);
    }

    return [$name, $is_active];
}

$select = "SELECT id, code_category_tc, name_category_tc,
                  CAST(is_active AS INT) AS is_active,
                  CONVERT(VARCHAR(19), created_at, 120) AS created_at,
                  CONVERT(VARCHAR(19), updated_at, 120) AS updated_at
           FROM category_target_carrers
           WHERE code_user = ?";

switch ($action) {

    // ===== READ =====
    case 'list':
        $stmt = query($select . " ORDER BY created_at DESC, id DESC", [$code_user]);
        $rows = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $rows[] = $row;
        }
        respond(true, 'OK', ['items' => $rows, 'csrf_token' => $_SESSION['csrf_token']]);

    case 'detail':
        $stmt = query($select . " AND id = ?", [$code_user, inputId($_GET)]);
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        if (!$row) {
            respond(false, 'Data tidak ditemukan.', null, 404);
        }
        respond(true, 'OK', $row);

        // ===== CREATE =====
    case 'create':
        [$name, $is_active] = inputCategory($code_user);
        $code = 'CTC' . date('ymd') . strtoupper(bin2hex(random_bytes(4)));

        query(
            "INSERT INTO category_target_carrers (code_user, code_category_tc, name_category_tc, is_active)
             VALUES (?, ?, ?, ?)",
            [$code_user, $code, $name, $is_active]
        );
        respond(true, 'Kategori berhasil ditambahkan.', ['code_category_tc' => $code], 201);

        // ===== UPDATE =====
    case 'update':
        $id = inputId($_POST);
        [$name, $is_active] = inputCategory($code_user, $id);

        $stmt = query(
            "UPDATE category_target_carrers
             SET name_category_tc = ?, is_active = ?, updated_at = SYSDATETIME()
             WHERE id = ? AND code_user = ?",
            [$name, $is_active, $id, $code_user]
        );
        if (sqlsrv_rows_affected($stmt) < 1) {
            respond(false, 'Data tidak ditemukan.', null, 404);
        }
        respond(true, 'Kategori berhasil diperbarui.');

        // ===== DELETE =====
    case 'delete':
        $stmt = query(
            "SELECT TOP 1 s.id FROM subtest_target_carrers s
             INNER JOIN category_target_carrers c ON c.code_category_tc = s.code_category_tc
             WHERE c.id = ? AND c.code_user = ?",
            [inputId($_POST), $code_user]
        );
        if (sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            respond(false, 'Kategori masih punya subtest, hapus subtestnya dulu.', null, 409);
        }
        $stmt = query(
            "DELETE FROM category_target_carrers WHERE id = ? AND code_user = ?",
            [inputId($_POST), $code_user]
        );
        if (sqlsrv_rows_affected($stmt) < 1) {
            respond(false, 'Data tidak ditemukan.', null, 404);
        }
        respond(true, 'Kategori berhasil dihapus.');

    default:
        respond(false, 'Action tidak dikenal.', null, 400);
}
