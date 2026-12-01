<?php
/**
 * Modul Pengajuan & Persetujuan Cuti.
 * CWE-362 Race Condition (lihat app/Services/CutiService.php),
 * CWE-79 Stored XSS (catatan cuti), CWE-1021 Clickjacking (halaman setujui).
 */

class CutiController
{
    public function ajukan(): void
    {
        AuthMiddleware::handle();

        $message = null;

        // Jatah cuti terikat ke karyawan milik akun yang login (dari sesi
        // server), bukan default id 1 dan bukan input dari klien.
        $karyawan = Karyawan::findByUserId((int) ($_SESSION['user_id'] ?? 0));
        $idKaryawan = $karyawan ? (int) $karyawan['id'] : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($idKaryawan === null) {
                $message = 'Akun ini tidak terhubung ke data karyawan, tidak dapat mengajukan cuti.';
            } else {
                $jumlahHari = (int) ($_POST['jumlah_hari'] ?? 0);
                $catatan = $_POST['catatan'] ?? '';

                // CWE-362 (lab): lepaskan kunci file sesi lebih awal supaya
                // permintaan serentak dari SATU browser (banyak tab, sesi sama)
                // TIDAK ikut diserialkan oleh penguncian sesi PHP. Tanpa ini,
                // race condition tampak "mengantri" padahal hanya terkunci di
                // level sesi, bukan benar-benar aman. Lihat §6 CWE-362.
                session_write_close();

                $message = CutiService::ajukan($idKaryawan, $jumlahHari, $catatan);
            }
        }

        $sisaSaldo = $idKaryawan !== null ? CutiService::sisaSaldo($idKaryawan) : null;

        $pageTitle = 'Ajukan Cuti';
        require __DIR__ . '/../../resources/views/layouts/header.php';
        require __DIR__ . '/../../resources/views/pages/cuti/ajukan.php';
        require __DIR__ . '/../../resources/views/layouts/footer.php';
    }

    /**
     * CWE-79 Stored Cross-Site Scripting (XSS): kolom `catatan` yang ditulis
     * pegawai (lihat ajukan()) ditampilkan ulang ke SEMUA pengguna (termasuk
     * HRD) TANPA di-escape — lihat resources/views/pages/cuti/daftar.php.
     */
    public function daftar(): void
    {
        AuthMiddleware::handle();

        // Admin (role HRD) melihat semua pengajuan; pegawai lain hanya miliknya
        // sendiri. Role diambil dari sesi server, BUKAN Auth::currentRole()
        // yang mempercayai cookie klien.
        $isAdmin = ($_SESSION['role'] ?? null) === 'hrd';

        $rows = $isAdmin
            ? Cuti::all()
            : Cuti::allByUser((int) ($_SESSION['user_id'] ?? 0));

        $pageTitle = 'Daftar Pengajuan Cuti';
        require __DIR__ . '/../../resources/views/layouts/header.php';
        require __DIR__ . '/../../resources/views/pages/cuti/daftar.php';
        require __DIR__ . '/../../resources/views/layouts/footer.php';
    }

    /**
     * CWE-1021 Improper Restriction of Rendered UI Layers (Clickjacking):
     * halaman aksi kritis ini TIDAK mengirim header X-Frame-Options maupun
     * Content-Security-Policy: frame-ancestors — bisa dibingkai transparan
     * lewat <iframe> di situs lain dan diklik tanpa sadar oleh korban.
     */
    public function setujui(): void
    {
        AuthMiddleware::handle();

        // --- CWE-1021: TIDAK ADA header('X-Frame-Options: DENY') di sini ---

        $id = (int) ($_GET['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Cuti::approve($id);
            header('Location: ' . APP_URL . '/cuti/daftar.php');
            exit;
        }

        $pageTitle = 'Setujui Pengajuan Cuti';
        require __DIR__ . '/../../resources/views/layouts/header.php';
        require __DIR__ . '/../../resources/views/pages/cuti/setujui.php';
        require __DIR__ . '/../../resources/views/layouts/footer.php';
    }
}
