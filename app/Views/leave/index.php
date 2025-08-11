<!DOCTYPE html>
<html>
<head>
    <title>Leave Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>Leave Requests</h2>
        <a href="<?= site_url('leave/request') ?>" class="btn btn-primary mb-3">Request Leave</a>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>Dates</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if(!empty($leaves)): ?>
                <?php foreach($leaves as $leave): ?>
                    <tr>
                        <td><?= esc($leave['employee_name']) ?></td>
                        <td><?= esc($leave['leave_type']) ?></td>
                        <td><?= esc($leave['start_date']) ?> to <?= esc($leave['end_date']) ?></td>
                        <td><?= esc($leave['reason']) ?></td>
                        <td><?= esc($leave['status']) ?></td>
                        <td>
                            <?php if($leave['status'] === 'Pending'): ?>
                                <a href="<?= site_url('leave/approve/'.$leave['id']) ?>" class="btn btn-success btn-sm">Approve</a>
                                <a href="<?= site_url('leave/reject/'.$leave['id']) ?>" class="btn btn-danger btn-sm">Reject</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No leave requests found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
