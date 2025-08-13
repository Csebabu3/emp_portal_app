<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leave Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Leave Applications</h2>
        <a href="<?= site_url('employee/dashboard') ?>" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
    </div>

    <!-- Success Alert -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <!-- Leave Form Card -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-primary text-white fw-bold">
            Apply for Leave
        </div>
        <div class="card-body">
            <form method="post" action="<?= site_url('employee/leave/apply') ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Leave Type</label>
                        <input type="text" name="leave_type" class="form-control" placeholder="e.g. Sick Leave" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="Enter reason" required></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success px-4">Submit Application</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Leave Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-secondary text-white fw-bold">
            Leave History
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Type</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($leaves)): ?>
                            <?php foreach ($leaves as $leave): ?>
                                <tr>
                                    <td><?= esc($leave['leave_type']) ?></td>
                                    <td><?= esc($leave['start_date']) ?></td>
                                    <td><?= esc($leave['end_date']) ?></td>
                                    <td><?= esc($leave['reason']) ?></td>
                                    <td>
                                        <?php if ($leave['status'] === 'Approved'): ?>
                                            <span class="badge bg-success"><?= esc($leave['status']) ?></span>
                                        <?php elseif ($leave['status'] === 'Rejected'): ?>
                                            <span class="badge bg-danger"><?= esc($leave['status']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><?= esc($leave['status']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No leave records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

</body>
</html>
