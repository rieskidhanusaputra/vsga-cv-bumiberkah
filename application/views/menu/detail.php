<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg">
            <?php if ($this->session->userdata('user_id')): ?>
                <div class="mt-4">
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-primary">
                        Kembali ke Dashboard
                    </a>
                </div>
            <?php endif; ?>
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body p-4">
                    <h4 class="card-title mb-3 text-dark"><?= $artikel['judul'] ?></h4>
                    <div class="mb-4 text-muted">
                        <i class="fas fa-calendar-alt me-1"></i>
                        <?= date('d M Y, H:i', strtotime($artikel['created_at'])) ?>
                    </div>
                    <hr>
                    <div class="card-text" style="text-align: justify; line-height: 1.7;">
                        <?= nl2br($artikel['isi']) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


</div>