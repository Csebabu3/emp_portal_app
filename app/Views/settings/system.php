<!DOCTYPE html>
<html>
<head>
    <title>System Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-gear me-2"></i> System Settings</h4>
                </div>
                <div class="card-body">

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <form method="post" class="row g-4">

                        <!-- Site Name -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?= $settings['site_name'] ?? '' ?>">
                        </div>

                        <!-- Email Notifications -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email Notifications</label>
                            <select name="email_notifications" class="form-select">
                                <option value="enabled" <?= (isset($settings['email_notifications']) && $settings['email_notifications']=='enabled')?'selected':'' ?>>Enabled</option>
                                <option value="disabled" <?= (isset($settings['email_notifications']) && $settings['email_notifications']=='disabled')?'selected':'' ?>>Disabled</option>
                            </select>
                        </div>

                        <!-- Theme Selection -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Theme</label>
                            <select name="theme" class="form-select">
                                <option value="light" <?= (isset($settings['theme']) && $settings['theme']=='light')?'selected':'' ?>>Light</option>
                                <option value="dark" <?= (isset($settings['theme']) && $settings['theme']=='dark')?'selected':'' ?>>Dark</option>
                            </select>
                        </div>

                        <!-- Timezone -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Timezone</label>
                            <select name="timezone" class="form-select">
                                <option value="Asia/Kolkata" <?= (isset($settings['timezone']) && $settings['timezone']=='Asia/Kolkata')?'selected':'' ?>>Asia/Kolkata</option>
                                <option value="UTC" <?= (isset($settings['timezone']) && $settings['timezone']=='UTC')?'selected':'' ?>>UTC</option>
                                <option value="America/New_York" <?= (isset($settings['timezone']) && $settings['timezone']=='America/New_York')?'selected':'' ?>>America/New_York</option>
                            </select>
                        </div>

                        <!-- Change Password Section -->
                        <div class="col-12">
                            <h5 class="mt-4 mb-3 text-primary"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Old Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="old_password" class="form-control" id="old_password">
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('old_password')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                        <input type="password" name="new_password" class="form-control" id="new_password">
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="col-12 text-end mt-3">
                            <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Back
                            </a>
                            <button class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Save Settings
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    let field = document.getElementById(fieldId);
    field.type = (field.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
