<div class="container mt-5 text-center">
    <h2 class="text-center fw-bold mb-3">
                REQUEST SERVICE
            </h2>
    <p>Pilih Salah Satu Kategori</p>
    <hr style="width:100px; border:2px solid #00bcd4; margin:auto;">

    <div class="row mt-4 justify-content-center">

        <div class="col-md-3 mb-3">
            <a href="<?= base_url('request_service/create/Hardware'); ?>" style="text-decoration: none;">
                <div class="card p-4 shadow h-100">
                    <h5 class="mb-0">Service Hardware</h5>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="<?= base_url('request_service/create/Software'); ?>" style="text-decoration: none;">
                <div class="card p-4 shadow h-100">
                    <h5 class="mb-0">Service Software</h5>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="<?= base_url('request_service/create/Jaringan'); ?>" style="text-decoration: none;">
                <div class="card p-4 shadow h-100">
                    <h5 class="mb-0">Service Jaringan</h5>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-3">
            <a href="<?= base_url('request_service/create/Lain-Lain'); ?>" style="text-decoration: none;">
                <div class="card p-4 shadow h-100">
                    <h5 class="mb-0">Lain-Lain</h5>
                </div>
            </a>
        </div>

    </div>
</div>