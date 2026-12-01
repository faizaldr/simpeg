<?php
/**
 * Endpoint API login (akses mobile) — mengembalikan JWT.
 * Baseline lab: token diterbitkan oleh Jwt::issue() yang sengaja rentan.
 * Lihat langkah_pengujian_kerentanan_dan_patching.md §13.
 *
 * Contoh pemakaian (DevTools Console browser, F12):
 *   const r = await fetch('/api/login.php', {
 *     method: 'POST',
 *     headers: {'Content-Type': 'application/json'},
 *     body: JSON.stringify({username: 'pegawai1', password: 'pegawai1'})
 *   });
 *   console.log(await r.json());
 */
require_once __DIR__ . '/../../config/config.php';

header('Content-Type: application/json');

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

$stmt = Database::connection()->prepare('SELECT * FROM user WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !Auth::verifyPassword($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Username atau kata sandi salah.']);
    exit;
}

$token = Jwt::issue([
    'sub' => (int) $user['id'],
    'username' => $user['username'],
    'role' => $user['role'],
]);

echo json_encode(['token' => $token]);
