<!DOCTYPE html>
<html>
<head>
    <title>IT Service</title>

    <!-- ✅ BOOTSTRAP CSS (FIX) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <!-- LOGO + NAMA -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="<?= base_url('assets/logo.png') ?>" width="40" class="me-2">
            <strong>PT. USAHA JAYAMAS BHAKTI</strong>
        </a>

        <!-- ✅ TOGGLE BUTTON (BIAR RESPONSIVE) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('dashboard') ?>">HOME</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('request/history') ?>">
                        HISTORY & PENGAJUAN
                    </a>
                </li>

                <?php if($this->session->userdata('id_section') == 2){ ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('approval') ?>">
                        APPROVAL
                    </a>
                </li>
                <?php } ?>

                <?php if($this->session->userdata('id_section') == 2){ ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('approval/history') ?>">
                        HISTORY PENGERJAAN
                    </a>
                </li>
                <?php } ?>

                <li class="nav-item">
                    <a class="nav-link text-danger" href="<?= base_url('auth/logout') ?>">
                        LOGOUT
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<!-- ✅ BOOTSTRAP JS (WAJIB BIAR STYLE SEMPURNA) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>