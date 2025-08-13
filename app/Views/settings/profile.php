<!DOCTYPE html>
<html>
<head>
    <title>Profile Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profile Settings</h4>
                </div>
                <div class="card-body">

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data" class="row g-3">

                        <!-- Profile Picture -->
                        <div class="col-12 text-center mb-3">
                           <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                 alt="Profile Picture" 
                                 class="rounded-circle border" width="120" height="120" id="profilePreview">
                            <div class="mt-2">
                                <input type="file" name="profile_picture" class="form-control w-50 mx-auto" accept="image/*" onchange="previewImage(event)">
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= $user['name'] ?? '' ?>">
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $user['email'] ?? '' ?>">
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?? '' ?>">
                        </div>

                        <!-- Address -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" name="address" class="form-control" value="<?= $user['address'] ?? '' ?>">
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="<?= $user['dob'] ?? '' ?>">
                        </div>

                        <!-- Gender -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Male" <?= isset($user['gender']) && $user['gender']=='Male'?'selected':'' ?>>Male</option>
                                <option value="Female" <?= isset($user['gender']) && $user['gender']=='Female'?'selected':'' ?>>Female</option>
                                <option value="Other" <?= isset($user['gender']) && $user['gender']=='Other'?'selected':'' ?>>Other</option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="col-12 text-end mt-3">
                            <a href="<?= site_url('settings') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Back
                            </a>
                            <button class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        document.getElementById('profilePreview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
