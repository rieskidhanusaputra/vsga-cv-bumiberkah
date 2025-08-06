<div class="container mt-5">
    <h2 class="mb-4 text-center">Artikel Terbaru</h2>
    <div class="row">
        <?php foreach ($artikel as $a): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if ($a['gambar']): ?>
                        <img src="<?= base_url('uploads/artikel/' . $a['gambar']) ?>" class="card-img-top" alt="<?= $a['judul'] ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= $a['judul'] ?></h5>
                        <p class="card-text"><?= character_limiter(strip_tags($a['konten']), 100) ?></p>
                        <a href="<?= base_url('menu/detail/' . $a['id']) ?>" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>