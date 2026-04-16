<!DOCTYPE html>
<html>
<head>
    <title>Login - Ticketing Service</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            height: 100vh;
        }

        .login-card {
            border-radius: 15px;
        }

        .btn-primary:hover {
            transform: scale(1.03);
            transition: 0.2s;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card login-card shadow-lg p-4" style="width: 380px;">
        
        <div class="text-center mb-3">
            <img src="<?= base_url('assets/logo.png') ?>" width="60">
            <h4 class="mt-2">Ticketing Service</h4>
            <small class="text-muted">PT. USAHA JAYAMAS BHAKTI</small>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('login_action'); ?>" method="post">
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>