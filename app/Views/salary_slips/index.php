<!DOCTYPE html>
<html>
<head>
    <title>Salary Slips</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="mb-4">Salary Slips</h2>
    <table class="table table-bordered table-striped bg-white">
        <thead>
            <tr>
                <th>#</th>
                <th>Employee Name</th>
                <th>Month/Year</th>
                <th>Net Salary</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($slips)): ?>
                <?php foreach($slips as $slip): ?>
                    <tr>
                        <td><?= $slip['id'] ?></td>
                        <td><?= $slip['employee_name'] ?></td>
                        <td><?= $slip['month'] ?> / <?= $slip['year'] ?></td>
                        <td><?= $slip['net_salary'] ?></td>
                        <td>
                            <a href="<?= site_url('salary-slips/view/'.$slip['id']) ?>" class="btn btn-sm btn-primary">View</a>
                            <a href="<?= site_url('salary-slips/download/'.$slip['id']) ?>" class="btn btn-sm btn-success">Download PDF</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No salary slips found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
