<?php
session_start();
require_once __DIR__ . '/helper/guard.php';

if (isAuthenticated()) {
  // Jika sudah login, redirect ke halaman utama
  header('Location: main/dashboard/');
  exit(); // Jangan lupa keluar setelah header untuk menghentikan eksekusi lebih lanjut
} else {
  // Jika belum login, redirect ke halaman login
  header('Location: login.php');
  exit(); // Keluar setelah header
}
