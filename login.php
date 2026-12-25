<?php
session_start();
require_once __DIR__ . '/helper/guard.php';

if (isAuthenticated()) {
    header('Location: /lifora/main/dashboard/');
    exit();
}

require_once __DIR__ . '/helper/connection.php';

$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['error_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi field kosong
    if ($identity === '' || $password === '') {
        $_SESSION['error_message'] = "Silakan isi semua field.";
        header("Location: /lifora/login.php");
        exit();
    }

    // Cari berdasarkan username atau email
    $sql = "SELECT
        id,
        code_user,
        name,
        username,
        email,
        password,
        is_active
    FROM users
    WHERE username = ? OR email = ?";

    $params = [$identity, $identity];
    $stmt = sqlsrv_query($connection, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    // Validasi akun dan password
    if (!$row || $password !== $row['password']) {
        $_SESSION['error_message'] = "Email, username atau password salah.";
        header("Location: /lifora/login.php");
        exit();
    }

    // Validasi status akun
    if ((int) $row['is_active'] !== 1) {
        $_SESSION['error_message'] = "Akun sedang dinonaktifkan.";
        header("Location: /lifora/login.php");
        exit();
    }

    // Ambil waktu server SQL
    $sql_datetime = "SELECT SYSDATETIME() AS server_datetime";
    $stmt_datetime = sqlsrv_query($connection, $sql_datetime);

    if ($stmt_datetime !== false) {
        $row_datetime = sqlsrv_fetch_array($stmt_datetime, SQLSRV_FETCH_ASSOC);
        $server_datetime = $row_datetime['server_datetime']->format('d-m-Y H:i:s');
    } else {
        $server_datetime = date('d-m-Y H:i:s');
    }

    // Update last login
    $sql_update = "UPDATE users
                   SET last_login = SYSDATETIME()
                   WHERE id = ?";

    sqlsrv_query($connection, $sql_update, [$row['id']]);

    // Regenerate session ID
    session_regenerate_id(true);

    // Session utama
    $_SESSION['login'] = [
        'id'        => $row['id'],
        'code_user' => $row['code_user'],
        'username'  => $row['username'],
        'nama'      => $row['name'],
        'email'     => $row['email'],
        'datetime'  => $server_datetime,
        'status'    => true
    ];

    // Session tambahan
    $_SESSION['id'] = $row['id'];
    $_SESSION['code_user'] = $row['code_user'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['user_name'] = $row['name'];
    $_SESSION['email'] = $row['email'];

    header("Location: /lifora/main/dashboard/");
    exit();
}
?>


<?php
// Pastikan variabel selalu ada (isi dari proses login Anda, mis. dari session/controller)
$error_message = $error_message ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Lifora | Manage Your Day, Build Your Future</title>
    <meta name="description" content="Lifora - Manage Your Day, Build Your Future.">

    <link rel="icon" type="image/png" href="./assets/images/lifora.ico">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap');

        :root {
            --ink: #0f1a3d;
            --deep: #1a2a72;
            --blue: #4f6bff;
            --sun: #ff9f43;
            --sun-soft: #ffd8a8;
            --mint: #34d399;
            --paper: #f3f6ff;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            overflow: hidden;
            overscroll-behavior: none;
        }

        body {
            background: var(--paper);
            font-family: 'DM Sans', system-ui, sans-serif;
        }

        .login-container {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: stretch;
        }

        .logo-tile {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(15, 26, 61, .25);
        }

        .logo-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        /* ===== Hero ===== */
        .login-hero {
            flex: 1.25;
            position: relative;
            overflow: hidden;
            min-height: 0;
            padding: clamp(20px, 4.5vh, 48px) clamp(24px, 4vw, 56px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: clamp(12px, 2.5vh, 28px);
            color: #fff;
            background:
                radial-gradient(55% 45% at 88% 8%, rgba(255, 159, 67, .38), transparent 70%),
                radial-gradient(50% 50% at 0% 100%, rgba(79, 107, 255, .35), transparent 70%),
                linear-gradient(160deg, var(--ink) 0%, var(--deep) 100%);
        }

        .login-hero>* {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo .logo-tile {
            width: 52px;
            height: 52px;
            padding: 8px;
            flex: none;
        }

        .brand-logo b {
            display: block;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -.01em;
        }

        .brand-logo small {
            display: block;
            font-size: .75rem;
            color: #aab4e6;
            margin-top: -2px;
        }

        .hero-content h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: clamp(1.8rem, min(3.8vw, 6.4vh), 3.5rem);
            line-height: 1.05;
            letter-spacing: -.03em;
            max-width: 14ch;
            margin: 0 0 16px;
        }

        .hero-content p {
            color: #c3cbf0;
            font-size: 1rem;
            line-height: 1.65;
            max-width: 44ch;
            margin: 0;
        }

        /* ===== Ilustrasi: rencana hari ini -> tujuan ===== */
        .flow-wrap {
            width: 100%;
            max-width: 540px;
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            align-items: center;
        }

        .flow-wrap svg {
            width: 100%;
            height: 100%;
            max-height: 100%;
            overflow: visible;
            display: block;
        }

        .flow-wrap text {
            font-family: 'DM Sans', sans-serif;
        }

        .cap {
            font-size: 12px;
            font-weight: 600;
            fill: #aab4e6;
        }

        .task rect.card {
            fill: rgba(255, 255, 255, .08);
            stroke: rgba(255, 255, 255, .18);
            stroke-width: 1.2;
        }

        .task .t {
            font-size: 14px;
            font-weight: 700;
            fill: #fff;
        }

        .task .s {
            font-size: 11.5px;
            fill: #aab4e6;
        }

        .task .box {
            fill: none;
            stroke: rgba(255, 255, 255, .45);
            stroke-width: 1.6;
        }

        .task.done .box {
            fill: var(--mint);
            stroke: none;
        }

        .task .tick {
            fill: none;
            stroke: var(--ink);
            stroke-width: 2.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 20;
            stroke-dashoffset: 20;
            animation: draw .5s ease-out calc(var(--d) + .5s) forwards;
        }

        .task.now rect.card {
            stroke: var(--sun);
        }

        .task.now .box {
            stroke: var(--sun);
        }

        .ring {
            fill: none;
            stroke: var(--sun);
            stroke-width: 1.5;
            transform-box: fill-box;
            transform-origin: center;
            animation: ring 2.4s ease-out 1.6s infinite;
            opacity: 0;
        }

        .goal .l {
            font-size: 13.5px;
            font-weight: 700;
            fill: #fff;
        }

        .goal .v {
            font-size: 12px;
            fill: #c3cbf0;
            text-anchor: end;
        }

        .goal .track {
            fill: rgba(255, 255, 255, .12);
        }

        .goal .fill {
            fill: var(--sun);
            transform-box: fill-box;
            transform-origin: left center;
            transform: scaleX(0);
            animation: grow 1.1s cubic-bezier(.2, .8, .2, 1) var(--d) forwards;
        }

        .goal.blue .fill {
            fill: #8da0ff;
        }

        .task,
        .goal {
            opacity: 0;
            animation: rise .6s cubic-bezier(.2, .8, .2, 1) var(--d) forwards;
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes grow {
            to {
                transform: scaleX(1);
            }
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0;
            }
        }

        @keyframes ring {
            0% {
                opacity: .8;
                transform: scale(1);
            }

            100% {
                opacity: 0;
                transform: scale(1.06);
            }
        }

        .hero-footer {
            font-size: .8rem;
            color: #8c97d1;
        }

        /* ===== Form ===== */
        .login-form-area {
            flex: 1;
            min-height: 0;
            overflow: hidden;
            padding: clamp(16px, 4vh, 48px) clamp(20px, 4vw, 56px);
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(40% 35% at 100% 0%, rgba(255, 159, 67, .22), transparent 70%),
                radial-gradient(35% 30% at 0% 100%, rgba(79, 107, 255, .16), transparent 70%),
                var(--paper);
        }

        .form-wrapper {
            width: 100%;
            max-width: 440px;
            max-height: 100%;
            padding: clamp(22px, 4.5vh, 40px) clamp(22px, 3vw, 36px);
            background: rgba(255, 255, 255, .9);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border: 1px solid #fff;
            border-radius: 24px;
            box-shadow: 0 30px 60px -20px rgba(15, 26, 61, .25), 0 2px 6px rgba(15, 26, 61, .06);
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-logo {
            width: 64px;
            height: 64px;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #dfe5fb;
        }

        .form-header h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            letter-spacing: -.03em;
            color: var(--ink);
            margin: 0 0 6px;
        }

        .form-header p {
            color: #5b6490;
            font-size: .95rem;
            margin: 0;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: #2a3466;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            font-size: 1.15rem;
            color: #8e98c9;
            pointer-events: none;
            transition: color .2s;
        }

        .modern-input {
            width: 100%;
            padding: 14px 44px 14px 46px;
            font: 500 .95rem 'DM Sans', sans-serif;
            color: var(--ink);
            background: #fff;
            border: 1.5px solid #dde3f7;
            border-radius: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .modern-input::placeholder {
            color: #a3acd3;
            font-weight: 400;
        }

        .modern-input:hover {
            border-color: #b9c4f0;
        }

        .modern-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(79, 107, 255, .2);
        }

        .modern-input:focus~.input-icon {
            color: var(--blue);
        }

        .btn-toggle-pwd {
            position: absolute;
            right: 8px;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: 0;
            border-radius: 8px;
            color: #8e98c9;
            cursor: pointer;
            transition: background .2s, color .2s;
        }

        .btn-toggle-pwd:hover {
            background: #edf0fd;
            color: var(--ink);
        }

        .caps-hint {
            display: none;
            margin-top: 8px;
            font-size: .78rem;
            color: #c2410c;
            font-weight: 600;
        }

        .caps-hint.show {
            display: block;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 4px 0 24px;
            font-size: .86rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #5b6490;
            cursor: pointer;
            user-select: none;
        }

        .remember-me input {
            accent-color: var(--blue);
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--blue);
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font: 700 1rem 'DM Sans', sans-serif;
            color: #fff;
            background: linear-gradient(135deg, #5b76ff 0%, #3b4fd6 100%);
            border: 0;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 10px 24px -8px rgba(59, 79, 214, .6);
            transition: transform .2s, box-shadow .2s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px -10px rgba(59, 79, 214, .7);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit.loading {
            pointer-events: none;
            opacity: .85;
        }

        .btn-submit.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .btn-submit:focus-visible,
        .modern-input:focus-visible,
        .forgot-link:focus-visible {
            outline: 3px solid rgba(255, 159, 67, .8);
            outline-offset: 2px;
        }

        .form-note {
            margin-top: 22px;
            text-align: center;
            font-size: .85rem;
            color: #5b6490;
        }

        .form-note a {
            color: var(--blue);
            font-weight: 700;
            text-decoration: none;
        }

        .form-note a:hover {
            text-decoration: underline;
        }

        /* ===== Responsive ===== */
        @media (max-height: 760px) {

            .form-logo,
            .hero-content p {
                display: none;
            }

            .form-header {
                margin-bottom: 18px;
            }

            .form-header h2 {
                font-size: 1.6rem;
            }

            .field-group {
                margin-bottom: 12px;
            }

            .modern-input {
                padding-top: 11px;
                padding-bottom: 11px;
            }

            .form-options {
                margin-bottom: 16px;
            }

            .form-note {
                margin-top: 14px;
            }

            .btn-submit {
                padding: 12px;
            }
        }

        @media (max-height: 560px) {
            .flow-wrap {
                display: none;
            }
        }

        @media (max-width: 992px) {
            .login-hero {
                display: none;
            }

            .login-form-area {
                padding: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .task,
            .goal {
                animation: none;
                opacity: 1;
            }

            .goal .fill {
                animation: none;
                transform: none;
            }

            .task .tick {
                animation: none;
                stroke-dashoffset: 0;
            }

            .ring {
                display: none;
            }

            .btn-submit {
                transition: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">

        <!-- Sisi kiri: branding + ilustrasi -->
        <div class="login-hero">

            <div class="brand-logo">
                <span class="logo-tile"><img src="./assets/images/lifora.ico" alt="Logo Lifora"></span>
                <div>
                    <b>Lifora</b>
                    <small>Manage Your Day, Build Your Future</small>
                </div>
            </div>

            <div class="hero-content">
                <h1>Atur hari ini, capai tujuanmu nanti.</h1>
                <p>Catat tugas harian dan pantau progres target pribadimu di satu tempat.</p>
            </div>

            <div class="flow-wrap" aria-hidden="true">
                <svg viewBox="0 0 520 340" preserveAspectRatio="xMinYMid meet" xmlns="http://www.w3.org/2000/svg">
                    <text class="cap" x="0" y="12">Rencana hari ini</text>

                    <g class="task done" style="--d:.2s">
                        <rect class="card" x="0" y="24" width="520" height="52" rx="14" />
                        <rect class="box" x="16" y="39" width="22" height="22" rx="7" />
                        <path class="tick" d="M21 50 l4 4 l8 -9" style="--d:.2s" />
                        <text class="t" x="52" y="46">Olahraga pagi</text>
                        <text class="s" x="52" y="63">06.00 · 30 menit</text>
                    </g>
                    <g class="task done" style="--d:.4s">
                        <rect class="card" x="0" y="86" width="520" height="52" rx="14" />
                        <rect class="box" x="16" y="101" width="22" height="22" rx="7" />
                        <path class="tick" d="M21 112 l4 4 l8 -9" style="--d:.4s" />
                        <text class="t" x="52" y="108">Kerjakan laporan mingguan</text>
                        <text class="s" x="52" y="125">09.00 · Selesai</text>
                    </g>
                    <g class="task now" style="--d:.6s">
                        <rect class="card" x="0" y="148" width="520" height="52" rx="14" />
                        <rect class="ring" x="0" y="148" width="520" height="52" rx="14" />
                        <rect class="box" x="16" y="163" width="22" height="22" rx="7" />
                        <text class="t" x="52" y="170">Belajar 1 jam</text>
                        <text class="s" x="52" y="187">19.30 · Berikutnya</text>
                    </g>

                    <text class="cap" x="0" y="236">Menuju target kamu</text>

                    <g class="goal" style="--d:1s">
                        <text class="l" x="0" y="262">Dana darurat</text>
                        <text class="v" x="520" y="262">68%</text>
                        <rect class="track" x="0" y="270" width="520" height="8" rx="4" />
                        <rect class="fill" x="0" y="270" width="354" height="8" rx="4" style="--d:1.1s" />
                    </g>
                    <g class="goal blue" style="--d:1.2s">
                        <text class="l" x="0" y="306">Sertifikasi profesional</text>
                        <text class="v" x="520" y="306">40%</text>
                        <rect class="track" x="0" y="314" width="520" height="8" rx="4" />
                        <rect class="fill" x="0" y="314" width="208" height="8" rx="4" style="--d:1.3s" />
                    </g>
                </svg>
            </div>

            <div class="hero-footer">&copy; <?= date('Y'); ?> Lifora</div>
        </div>

        <!-- Sisi kanan: form -->
        <div class="login-form-area">
            <div class="form-wrapper">

                <div class="form-header">
                    <span class="logo-tile form-logo"><img src="./assets/images/lifora.ico" alt="Logo Lifora"></span>
                    <h2>Selamat datang</h2>
                    <p>Masuk untuk melanjutkan harimu.</p>
                </div>

                <?php if ($error_message !== ''): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger p-3 mb-4" role="alert"
                        style="border-radius: 12px; font-size: 0.875rem;">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        <?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" id="loginForm">
                    <label for="identity" class="field-label">Email atau username</label>
                    <div class="input-wrapper">
                        <input type="text"
                            class="modern-input"
                            id="identity"
                            name="identity"
                            placeholder="Masukkan email atau username"
                            required
                            autofocus
                            autocomplete="username"
                            value="<?= htmlspecialchars($_POST['identity'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                        <i class="bi bi-person input-icon"></i>
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Password</label>
                        <div class="input-wrapper">
                            <input type="password" class="modern-input" id="password" name="password"
                                placeholder="Masukkan password" required autocomplete="current-password">
                            <i class="bi bi-shield-lock input-icon"></i>
                            <button type="button" class="btn-toggle-pwd" id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan password">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        <div class="caps-hint" id="capsHint"><i class="bi bi-exclamation-triangle-fill me-1"></i>Caps Lock sedang aktif</div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" id="rememberMe" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-submit" id="btnSubmit">
                        <span id="btnText">Masuk</span>
                        <i class="bi bi-arrow-right fs-5" id="btnIcon"></i>
                    </button>
                </form>

                <div class="form-note">Belum punya akun? <a href="register.php">Daftar gratis</a></div>

            </div>
        </div>

    </div>

    <script>
        const password = document.querySelector('#password');
        const toggleIcon = document.querySelector('#toggleIcon');

        document.querySelector('#togglePassword').addEventListener('click', function() {
            password.type = password.type === 'password' ? 'text' : 'password';
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });

        const capsHint = document.querySelector('#capsHint');
        password.addEventListener('keyup', function(e) {
            capsHint.classList.toggle('show', e.getModifierState && e.getModifierState('CapsLock'));
        });
        password.addEventListener('blur', function() {
            capsHint.classList.remove('show');
        });

        document.querySelector('#loginForm').addEventListener('submit', function() {
            document.querySelector('#btnSubmit').classList.add('loading');
            document.querySelector('#btnText').textContent = 'Memeriksa...';
            document.querySelector('#btnIcon').className = 'bi bi-arrow-repeat fs-5';
        });
    </script>
</body>

</html>