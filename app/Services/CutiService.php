<?php
/**
 * CWE-362 Race Condition: saldo cuti dibaca, diperiksa, lalu ditulis sebagai
 * TIGA langkah terpisah tanpa transaksi/penguncian baris. Banyak permintaan
 * yang datang nyaris bersamaan bisa sama-sama lolos pemeriksaan sebelum
 * saldo sempat diperbarui.
 */

class CutiService
{
    private const JATAH_TAHUNAN = 12;

    /**
     * CWE-362 (lab): jeda buatan untuk MELEBARKAN jendela balapan antara
     * langkah BACA (1) dan langkah TULIS (3). Jeda ini TIDAK menciptakan bug
     * baru — race condition sudah ada tanpanya; jeda hanya membuatnya mudah
     * diamati tanpa harus menekan tombol pada mikrodetik yang sama persis.
     * Set ke 0 untuk menonaktifkan (jendela kembali sempit seperti aslinya).
     */
    private const LAB_RACE_DELAY_MICRO = 1_500_000; // 1,5 detik

    /** Sisa jatah cuti tahunan milik satu karyawan. */
    public static function sisaSaldo(int $idKaryawan): int
    {
        return self::JATAH_TAHUNAN - Cuti::sumSaldoTerpakai($idKaryawan);
    }

    public static function ajukan(int $idKaryawan, int $jumlahHari, string $catatan): string
    {
        // Langkah 1: BACA saldo
        $terpakai = Cuti::sumSaldoTerpakai($idKaryawan);
        $sisaSaldo = self::JATAH_TAHUNAN - $terpakai;

        // Jeda sengaja (TANPA penguncian apa pun): memperlebar jendela balapan.
        // Beberapa permintaan serentak sama-sama berhenti di sini sambil memegang
        // nilai $sisaSaldo yang SAMA (lama), sebelum satu pun sempat menulis.
        if (self::LAB_RACE_DELAY_MICRO > 0) {
            usleep(self::LAB_RACE_DELAY_MICRO);
        }

        // Langkah 2: PERIKSA kecukupan
        if ($jumlahHari > 0 && $jumlahHari <= $sisaSaldo) {
            // Langkah 3: TULIS pengajuan baru — tanpa transaksi/SELECT ... FOR UPDATE
            Cuti::insert($idKaryawan, $jumlahHari, $catatan);

            return "Pengajuan $jumlahHari hari berhasil disetujui otomatis (sisa saldo saat cek: $sisaSaldo).";
        }

        return "Pengajuan ditolak, saldo tidak cukup (sisa: $sisaSaldo).";
    }
}
