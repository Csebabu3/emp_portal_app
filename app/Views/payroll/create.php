<!DOCTYPE html>
<html>
<head>
    <title>Add Salary Slip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-3">Add Salary Slip</h2>

<form method="post" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Employee ID</label>
        <input type="number" name="employee_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Month / Year</label>
        <input type="text" name="month_year" class="form-control" placeholder="e.g. August 2025" required>
    </div>
    <div class="mb-3">
        <label>Basic Salary</label>
        <input type="number" step="0.01" name="basic_salary" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Allowances</label>
        <input type="number" step="0.01" name="allowances" class="form-control" value="0">
    </div>
    <div class="mb-3">
        <label>Deductions</label>
        <input type="number" step="0.01" name="deductions" class="form-control" value="0">
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>

</body>
</html>
