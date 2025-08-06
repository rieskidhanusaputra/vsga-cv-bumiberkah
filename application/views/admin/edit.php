<div class="container mt-5">
    <h4>Edit Artikel</h4>
    <form action="" method="post">
        <div class="form-group mb-3">
            <label>Judul Artikel</label>
            <input type="text" name="judul" class="form-control" value="<?= isset($artikel['judul']) ? $artikel['judul'] : '' ?>">
        </div>
        <div class="form-group mb-3">
            <label>Isi Artikel</label>
            <textarea name="isi" class="form-control" rows="10" required><?= isset($artikel['isi']) ? $artikel['isi'] : '' ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>