<!DOCTYPE html>
<html>
<head>
    <title>Salary Slip</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Salary Slip - <?= $slip['employee_name'] ?></h2>
    <p><strong>Designation:</strong> <?= $slip['designation'] ?></p>
    <p><strong>Month/Year:</strong> <?= $slip['month'] ?> / <?= $slip['year'] ?></p>
    <table>
        <tr>
            <th>Earnings</th>
            <th>Amount</th>
        </tr>
        <tr>
            <td>Basic Salary</td>
            <td><?= $slip['basic_salary'] ?></td>
        </tr>
        <tr>
            <td>HRA</td>
            <td><?= $slip['hra'] ?></td>
        </tr>
        <tr>
            <td>Allowances</td>
            <td><?= $slip['allowances'] ?></td>
        </tr>
        <tr>
            <th>Deductions</th>
            <th>Amount</th>
        </tr>
        <tr>
            <td>Tax Deductions</td>
            <td><?= $slip['tax_deductions'] ?></td>
        </tr>
        <tr>
            <th>Net Salary</th>
            <th><?= $slip['net_salary'] ?></th>
        </tr>
    </table>
</div>
</body>
</html>
