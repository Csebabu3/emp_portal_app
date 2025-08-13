<!DOCTYPE html>
<html>
<head>
    <title>Employee Attendance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table thead { background-color: #0d6efd; color: white; }
        .form-select, .form-control { border-radius: 8px; }
        .btn { border-radius: 8px; }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4 text-center fw-bold">Employee Attendance</h2>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <h5 class="mb-3">Mark Attendance</h5>
        <form method="post" action="<?= site_url('employee/attendance/save') ?>">
            <?= csrf_field() ?>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="">Select Status</option>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Late">Late</option>
                        <option value="Half Day">Half Day</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Remarks</label>
                    <input type="text" name="remarks" placeholder="Remarks" class="form-control">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100" type="submit">Save</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <h5 class="mb-3">Attendance Records</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($attendance)): ?>
                        <?php foreach($attendance as $row): ?>
                        <tr>
                            <td><?= esc($row['date']) ?></td>
                            <td>
                                <?php if($row['status'] == 'Present'): ?>
                                    <span class="badge bg-success"><?= esc($row['status']) ?></span>
                                <?php elseif($row['status'] == 'Absent'): ?>
                                    <span class="badge bg-danger"><?= esc($row['status']) ?></span>
                                <?php elseif($row['status'] == 'Late'): ?>
                                    <span class="badge bg-warning text-dark"><?= esc($row['status']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-info"><?= esc($row['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($row['remarks']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No attendance records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
