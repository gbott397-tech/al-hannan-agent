<?php
header('Content-Type: application/json; charset=UTF-8');
require_once '../koneksi.php';
require_once 'auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') balas_auth(false, 'Metode tidak diizinkan.', 405);
$data = json_decode(file_get_contents('php://input'), true);
$username = trim((string)($data['username'] ?? ''));
$password = (string)($data['password'] ?? '');
if ($username === '' || $password === '') balas_auth(false, 'Username dan password wajib diisi.', 400);
$stmt = $conn->prepare('SELECT id, nama, username, password, role, status FROM users WHERE username = ? LIMIT 1');
if (!$stmt) balas_auth(false, 'Gagal memproses login.', 500);
$stmt->bind_param('s', $username); $stmt->execute();
$stmt->bind_result($id, $nama, $user, $hash, $role, $status);
if (!$stmt->fetch()) { $stmt->close(); balas_auth(false, 'Username atau password salah.', 401); }
$stmt->close();
if ($status !== 'aktif' || !in_array($role, ['admin','operator'], true) || !password_verify($password, $hash)) balas_auth(false, 'Username atau password salah, atau akun tidak aktif.', 401);
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$id; $_SESSION['nama'] = $nama; $_SESSION['username'] = $user; $_SESSION['role'] = $role;
echo json_encode(['status'=>true,'pesan'=>'Login berhasil.','pengguna'=>['id'=>(int)$id,'nama'=>$nama,'username'=>$user,'role'=>$role]], JSON_UNESCAPED_UNICODE);
