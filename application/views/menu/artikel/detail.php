<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow">
                <div class="card-body">
                    <h2 class="mb-3"><?= $artikel['judul'] ?></h2>
                    <p class="text-muted small">Dipublikasikan pada: <?= date('d M Y, H:i', strtotime($artikel['created_at'])) ?></p>
                    <hr>

                    <div class="artikel-isi" style="line-height: 1.8; font-size: 1.1em;">
                        <?= nl2br($artikel['isi']) ?>
                    </div>

                    <a href="<?= base_url('home') ?>" class="btn btn-secondary mt-4">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>