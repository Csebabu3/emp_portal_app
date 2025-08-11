<!DOCTYPE html>
<html>
<head>
    <title>Add Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3 class="mb-4">Add Attendance</h3>
    <form action="/attendance/store" method="post" class="card p-4 shadow">
        <div class="mb-3">
            <label>Employee ID</label>
            <input type="number" name="employee_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Leave">Leave</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Check-In</label>
            <input type="time" name="check_in" class="form-control">
        </div>
        <div class="mb-3">
            <label>Check-Out</label>
            <input type="time" name="check_out" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="/attendance" class="btn btn-secondary mt-2">Back</a>
    </form>
</body>
</html>
