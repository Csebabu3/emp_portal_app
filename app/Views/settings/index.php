<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold"><i class="bi bi-gear-fill me-2"></i>Settings</h1>
        <p class="text-muted">Manage your profile, preferences, and system details</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="<?= site_url('settings/profile') ?>" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-person-circle display-4 text-primary"></i>
                        <h5 class="mt-3">Update Profile</h5>
                        <p class="text-muted">Edit your name, email, and profile picture</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= site_url('settings/change-password') ?>" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-lock display-4 text-warning"></i>
                        <h5 class="mt-3">Change Password</h5>
                        <p class="text-muted">Secure your account with a new password</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= site_url('settings/system') ?>" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-building display-4 text-success"></i>
                        <h5 class="mt-3">System Settings</h5>
                        <p class="text-muted">Manage company details and preferences</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
</body>
</html>
