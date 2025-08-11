<!DOCTYPE html>
<html>
<head>
    <title>Attendance Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3 class="mb-4">Attendance Reports</h3>
    <a href="/attendance" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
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
                <td><?= esc($a['status']) ?></td>
                <td><?= esc($a['check_in']) ?></td>
                <td><?= esc($a['check_out']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No Data Found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
