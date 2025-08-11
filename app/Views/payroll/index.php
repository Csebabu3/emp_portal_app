<!DOCTYPE html>
<html>
<head>
    <title>Payroll List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-3">Payroll List</h2>
<a href="<?= site_url('payroll/create') ?>" class="btn btn-primary mb-3">Add Salary Slip</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employee ID</th>
                <th>Month / Year</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($payrolls)): ?>
                <?php foreach ($payrolls as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['employee_id'] ?></td>
                        <td><?= $row['month_year'] ?></td>
                        <td><?= number_format($row['basic_salary'], 2) ?></td>
                        <td><?= number_format($row['allowances'], 2) ?></td>
                        <td><?= number_format($row['deductions'], 2) ?></td>
                        <td><strong><?= number_format($row['net_salary'], 2) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No payroll records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
