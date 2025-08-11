<!DOCTYPE html>
<html>
<head>
    <title>Attendance List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3 class="mb-4">Attendance List</h3>
    <a href="/attendance/add" class="btn btn-success mb-3">Add Attendance</a>
    <a href="/attendance/report" class="btn btn-primary mb-3">View Reports</a>

    <table class="table table-bordered table-hover">
        <thead class="table-success">
            <tr>
                <th>Employee ID</th>
                <th>Date</th>
                <th>Status</th>
                <th>Check-In</th>
                <th>Check-Out</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($attendance)): ?>
            <?php foreach ($attendance as $a): ?>
            <tr>
                <td><?= esc($a['employee_id']) ?></td>
                <td><?= esc($a['date']) ?></td>
                <td>
                    <span class="badge bg-<?= $a['status'] == 'Present' ? 'success' : ($a['status'] == 'Leave' ? 'warning' : 'danger') ?>">
                        <?= esc($a['status']) ?>
                    </span>
                </td>
                <td><?= esc($a['check_in']) ?></td>
                <td><?= esc($a['check_out']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No Attendance Records Found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
