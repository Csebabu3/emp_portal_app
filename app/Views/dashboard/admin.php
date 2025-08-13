<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; }
.sidebar {
  height: 100vh;
  background: #1e293b;
  color: white;
  padding-top: 20px;
  position: fixed;
  width: 250px;
  transition: width 0.3s;
}
.sidebar.collapsed { width: 80px; }
.sidebar a {
  color: white;
  display: flex;
  align-items: center;
  padding: 12px 20px;
  text-decoration: none;
  font-size: 15px;
}
.sidebar a i { margin-right: 10px; }
.sidebar a:hover { background: rgba(255,255,255,0.1); border-radius: 5px; }
.topbar {
  margin-left: 250px;
  background: white;
  padding: 10px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.main-content { margin-left: 250px; padding: 20px; transition: margin-left 0.3s; }
.collapsed + .topbar { margin-left: 80px; }
.collapsed ~ .main-content { margin-left: 80px; }
.stat-card { display: flex; align-items: center; gap: 15px; padding: 20px; border-radius: 10px; color: white; }
.stat-card i { font-size: 30px; }
.card-hover:hover { transform: translateY(-5px); transition: 0.3s; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <!-- <a href="javascript:void(0)"><i class="fas fa-bars"></i> <span>Menu</span></a> -->
  <a href="#"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
  <a href="<?= site_url('employees') ?>"><i class="fas fa-users"></i> <span>Employees</span></a>
  <a href="<?= site_url('attendance') ?>"><i class="fas fa-calendar-check"></i> <span>Attendance</span></a>
  <a href="<?= site_url('leave') ?>"><i class="fas fa-plane-departure"></i> <span>Leave</span></a>
  <a href="<?= site_url('payroll') ?>"><i class="fas fa-money-check-alt"></i> <span>Payroll</span></a>
  <a href="<?= site_url('documents') ?>"><i class="fas fa-file-alt"></i> <span>Documents</span></a>
  <a href="<?= site_url('announcements') ?>"><i class="fas fa-file-alt"></i> <span>Announcements</span></a>
  <a href="<?= site_url('settings') ?>"><i class="fas fa-file-alt"></i> <span>Settings</span></a>
  
  <a href="/logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
</div>

<!-- Topbar -->
<div class="topbar">
  <h5>Admin Dashboard</h5>
  <div>
    <button class="btn btn-outline-primary btn-sm mb-2 me-2"><i class="fas fa-plus"></i> New Employee</button>
    <button class="btn btn-outline-success btn-sm mb-2"><i class="fas fa-file-upload"></i> Upload Document</button>
    <span class="ms-3"><i class="fas fa-user-circle fa-2x"></i></span>
  </div>
</div>

<!-- Main Content -->
<div class="main-content">

  <!-- Stats Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card bg-primary card-hover">
        <i class="fas fa-users"></i>
        <div>
          <h6>Total Employees</h6>
          <h3>120</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg-success card-hover">
        <i class="fas fa-building"></i>
        <div>
          <h6>Departments</h6>
          <h3>8</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg-warning card-hover">
        <i class="fas fa-calendar-times"></i>
        <div>
          <h6>On Leave Today</h6>
          <h3>5</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card bg-danger card-hover">
        <i class="fas fa-hourglass-half"></i>
        <div>
          <h6>Pending Requests</h6>
          <h3>3</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts and Recent Activities -->
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>Attendance Trend</h5>
        <canvas id="attendanceChart" height="150"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>Department Distribution</h5>
        <canvas id="deptChart" height="150"></canvas>
      </div>
    </div>
  </div>

  <!-- Extra Widgets -->
  <div class="row g-4 mt-2">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>Recent Activities</h5>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">John Doe uploaded a new policy document</li>
          <li class="list-group-item">Jane Smith requested leave</li>
          <li class="list-group-item">Payroll for March generated</li>
        </ul>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>Upcoming Birthdays</h5>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Alex Johnson - April 10</li>
          <li class="list-group-item">Maria Lopez - April 12</li>
        </ul>
      </div>
    </div>
  </div>

</div>

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('collapsed');
}

// Attendance Chart
new Chart(document.getElementById('attendanceChart'), {
  type: 'line',
  data: {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
    datasets: [{
      label: 'Attendance',
      data: [110, 115, 108, 112, 109],
      borderColor: '#4e73df',
      backgroundColor: 'rgba(78, 115, 223, 0.2)',
      fill: true,
      tension: 0.3
    }]
  }
});

// Department Chart
new Chart(document.getElementById('deptChart'), {
  type: 'pie',
  data: {
    labels: ['HR', 'IT', 'Sales', 'Finance', 'Support'],
    datasets: [{
      data: [20, 40, 25, 15, 20],
      backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e', '#e74a3b', '#36b9cc']
    }]
  }
});
</script>

</body>
</html>
