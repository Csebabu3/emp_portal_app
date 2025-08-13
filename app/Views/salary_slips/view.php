<!DOCTYPE html>
<html>
<head>
    <title>Salary Slip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <h2 class="mb-4">Salary Slip - <?= $slip['employee_name'] ?></h2>
    <div class="card p-4">
        <p><strong>Employee Name:</strong> <?= $slip['employee_name'] ?></p>
        <p><strong>Designation:</strong> <?= $slip['designation'] ?></p>
        <p><strong>Month/Year:</strong> <?= $slip['month'] ?> / <?= $slip['year'] ?></p>
        <p><strong>Basic Salary:</strong> <?= $slip['basic_salary'] ?></p>
        <p><strong>HRA:</strong> <?= $slip['hra'] ?></p>
        <p><strong>Allowances:</strong> <?= $slip['allowances'] ?></p>
        <p><strong>Tax Deductions:</strong> <?= $slip['tax_deductions'] ?></p>
        <h4>Net Salary: <?= $slip['net_salary'] ?></h4>
        <a href="<?= site_url('salary-slips/download/'.$slip['id']) ?>" class="btn btn-success mt-3">Download PDF</a>
    </div>
</div>
</body>
</html>
