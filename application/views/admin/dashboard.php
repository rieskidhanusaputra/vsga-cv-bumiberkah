<div class="container mt-5">
    <h3 class=" text-center">Selamat Datang di <?= $title; ?></h3>
    <a href="<?= base_url('admin/tambah') ?>" class="btn btn-primary mb-3">Tambah Artikel</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Isi</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($artikel)): ?>
                <?php foreach ($artikel as $a): ?>
                    <tr>
                        <td><?= $a['judul'] ?></td>
                        <td><?= strlen($a['isi']) > 30 ? substr(strip_tags($a['isi']), 0, 30) . '...' : strip_tags($a['isi']) ?>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($a['created_at'])) ?></td>
                        <td>
                            <a href="<?= base_url('admin/edit/' . $a['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?= base_url('admin/delete/' . $a['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">Belum ada artikel</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</div>