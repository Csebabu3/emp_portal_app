<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
  .sidebar { height: 100vh; background: #6e8efb; color: white; padding-top: 20px; }
  .sidebar a { color: white; display: block; padding: 12px 20px; text-decoration: none; }
  .sidebar a:hover { background: rgba(255,255,255,0.2); }
</style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 sidebar">
      <h4 class="text-center">Admin Panel</h4>
      <a href="#">Overview / Analytics</a>
      <a href="<?= site_url('employees') ?>">Emp Management</a>
      <a href="<?= site_url('attendance') ?>">Attendance</a>
      <a href="<?= site_url('leave') ?>">Leave</a>
      <a href="#">Payroll & Documents</a>
      <a href="#">Announcements</a>
      <a href="#">Settings</a>
      <a href="/logout">Logout</a>
    </nav>

    <!-- Main Content -->
    <main class="col-md-10 p-4">
      <h3 class="mb-4">Welcome, Admin</h3>

      <!-- Overview Cards -->
      <div class="row mb-4">
        <div class="col-md-3">
          <div class="card text-white bg-primary">
            <div class="card-body">
              <h5>Total Employees</h5>
              <h3>120</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-success">
            <div class="card-body">
              <h5>Departments</h5>
              <h3>8</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-warning">
            <div class="card-body">
              <h5>On Leave Today</h5>
              <h3>5</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-danger">
            <div class="card-body">
              <h5>Pending Requests</h5>
              <h3>3</h3>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="row">
        <div class="col-md-6">
          <div class="card p-3">
            <h5>Attendance Trend</h5>
            <canvas id="attendanceChart" height="150"></canvas>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card p-3">
            <h5>Department Distribution</h5>
            <canvas id="deptChart" height="100"></canvas>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<script>
  // Attendance Chart (Line)
  new Chart(document.getElementById('attendanceChart'), {
    type: 'line',
    data: {
      labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
      datasets: [{
        label: 'Attendance',
        data: [110, 115, 108, 112, 109],
        borderColor: '#6e8efb',
        fill: false,
        tension: 0.3
      }]
    }
  });

  // Department Chart (Pie)
  new Chart(document.getElementById('deptChart'), {
    type: 'pie',
    data: {
      labels: ['HR', 'IT', 'Sales', 'Finance', 'Support'],
      datasets: [{
        data: [20, 40, 25, 15, 20],
        backgroundColor: ['#6e8efb', '#28a745', '#ffc107', '#dc3545', '#17a2b8']
      }]
    }
  });
</script>
</body>
</html>
