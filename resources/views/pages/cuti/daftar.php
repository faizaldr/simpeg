<?php
/** View daftar cuti. Variabel dari CutiController::daftar(): $rows, $isAdmin. */
?>
<h3>Daftar Pengajuan Cuti</h3>
<a href="/cuti/ajukan.php" class="btn btn-primary mb-3"><i class="bi bi-plus-lg me-1"></i>Ajukan Cuti Baru</a>
<table class="table table-bordered bg-white">
    <thead><tr><th>Pegawai</th><th>Tanggal</th><th>Status</th><th>Catatan</th><?php if ($isAdmin): ?><th></th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_mulai']) ?> s/d <?= htmlspecialchars($row['tanggal_selesai']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <!-- CWE-79: TIDAK di-escape, langsung dicetak sebagai HTML -->
            <td><?= $row['catatan'] ?></td>
            <?php if ($isAdmin): ?>
            <td><a href="/cuti/setujui.php?id=<?= (int) $row['id'] ?>">Setujui</a></td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($rows)): ?>
        <tr><td colspan="<?= $isAdmin ? 5 : 4 ?>" class="text-center text-muted">Belum ada pengajuan cuti.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
