<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Employee Dashboard</title>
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
  <a href="#"><i class="fas fa-home"></i> <span>Dashboard</span></a>

<a href="<?= site_url('employee/stats') ?>">
    <i class="fas fa-user"></i> <span>quick Stats</span>
</a>

<a href="<?= site_url('announcements') ?>">
    <i class="fas fa-user"></i> <span>Announcement</span>
</a>
  
  <a href="<?= site_url('employee/attendance') ?>"><i class="fas fa-calendar-check"></i> <span>Attendance</span></a>
  <a href="<?= site_url('employee/leave') ?>"><i class="fas fa-calendar-check"></i> <span>Leave</span></a>

<a class="nav-link" href="<?= site_url('employee/tasks') ?>">
  <i class="fas fa-plane-departure"></i> Task Management
</a>

  <a href="<?= site_url('salary-slips') ?>"><i class="fas fa-file-alt"></i> <span>Salary Slip</span></a>
  <a href="<?= site_url('announcements') ?>"><i class="fas fa-bullhorn"></i> <span>Announcements</span></a>
  <a href="<?= site_url('settings') ?>"><i class="fas fa-cog"></i> <span>Settings</span></a>
  <a href="/logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
</div>

<!-- Topbar -->
<div class="topbar">
  <h5>Welcome, John Doe</h5>
  <div>
    <span class="me-3"><i class="fas fa-user-circle fa-2x"></i></span>
  </div>
</div>

<!-- Main Content -->
<div class="main-content">

  <!-- Stats Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="stat-card bg-primary card-hover">
        <i class="fas fa-calendar-check"></i>
        <div>
          <h6>Attendance This Month</h6>
          <h3>18 Days</h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card bg-success card-hover">
        <i class="fas fa-plane-departure"></i>
        <div>
          <h6>Leave Balance</h6>
          <h3>10 Days</h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card bg-warning card-hover">
        <i class="fas fa-tasks"></i>
        <div>
          <h6>Pending Requests</h6>
          <h3>2</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts and Activities -->
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>My Attendance Trend</h5>
        <canvas id="attendanceChart" height="150"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>Leave Taken This Year</h5>
        <canvas id="leaveChart" height="150"></canvas>
      </div>
    </div>
  </div>

  <!-- Activities & Birthdays -->
  <div class="row g-4 mt-2">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>My Recent Activities</h5>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Applied for leave - Aug 8</li>
          <li class="list-group-item">Uploaded ID proof</li>
          <li class="list-group-item">Marked attendance - Aug 10</li>
        </ul>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h5>Upcoming Birthdays</h5>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Alex Johnson - Aug 15</li>
          <li class="list-group-item">Maria Lopez - Aug 18</li>
        </ul>
      </div>
    </div>
  </div>

</div>

<script>
// Attendance Chart
new Chart(document.getElementById('attendanceChart'), {
  type: 'line',
  data: {
    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
    datasets: [{
      label: 'Days Present',
      data: [5, 4, 5, 4],
      borderColor: '#4e73df',
      backgroundColor: 'rgba(78, 115, 223, 0.2)',
      fill: true,
      tension: 0.3
    }]
  }
});

// Leave Chart
new Chart(document.getElementById('leaveChart'), {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
    datasets: [{
      label: 'Leave Days',
      data: [1, 0, 2, 0, 1, 0, 2, 1],
      backgroundColor: '#f6c23e'
    }]
  }
});
</script>

</body>
</html>
