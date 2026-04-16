<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Form Request Service</h3>

        <form action="<?= base_url('request_service/store'); ?>" method="post">

            <!-- id kategori hidden -->
            <input type="hidden" name="id_kategori" value="<?= $id_kategori; ?>">

            <!-- nama kategori hidden -->
            <input type="hidden" name="kategori" value="<?= $kategori_nama; ?>">

            <!-- kategori tampil -->
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" class="form-control" value="<?= $kategori_nama; ?>" readonly>
            </div>

            <!-- keterangan -->
            <div class="mb-3">
                <label class="form-label">Keterangan Request</label>
                <textarea name="keterangan_request" class="form-control" rows="5" placeholder="Masukkan keluhan / request service..." required></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Kirim Request</button>
                <a href="<?= base_url('dashboard'); ?>" class="btn btn-secondary">Kembali</a>
            </div>

        </form>
    </div>
</div>