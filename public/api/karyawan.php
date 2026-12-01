<?php
/**
 * Endpoint API terproteksi: daftar karyawan (termasuk no_rekening terenkripsi).
 * Hanya boleh untuk role 'hrd'. Otorisasi memakai klaim di dalam JWT.
 *
 * Baseline lab: karena Jwt::decode() rentan (CWE-347/alg:none & CWE-321/kunci lemah),
 * klaim `role` di token bisa dipalsukan -> eskalasi hak akses.
 * Lihat langkah_pengujian_kerentanan_dan_patching.md §13.
 *
 * Contoh pemakaian (DevTools Console):
 *   const r = await fetch('/api/karyawan.php', {
 *     headers: {'Authorization': 'Bearer ' + token}
 *   });
 *   console.log(r.status, await r.json());
 */
require_once __DIR__ . '/../../config/config.php';

header('Content-Type: application/json');

$authHeader = $_SERVER['HTTP_AUTHORIZATION']
    ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
    ?? '';

if (!preg_match('/Bearer\s+(.+)/i', $authHeader, $m)) {
    http_response_code(401);
    echo json_encode(['error' => 'Header Authorization: Bearer <token> tidak ada.']);
    exit;
}

$claims = Jwt::decode(trim($m[1]));
if ($claims === false) {
    http_response_code(401);
    echo json_encode(['error' => 'Token tidak valid.']);
    exit;
}

// Otorisasi berdasarkan klaim role dari token.
if (($claims['role'] ?? '') !== 'hrd') {
    http_response_code(403);
    echo json_encode(['error' => 'Akses khusus HRD.']);
    exit;
}

$rows = Database::connection()
    ->query('SELECT id, nik, nama, email, no_rekening FROM karyawan')
    ->fetchAll();

echo json_encode(['data' => $rows]);
