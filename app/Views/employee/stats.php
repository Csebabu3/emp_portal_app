<!DOCTYPE html>
<html>
<head>
    <title>Quick Stats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <style>
        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border-radius: 15px;
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            background: linear-gradient(135deg, #e9f0ff, #ffffff);
        }
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #0d6efd;
        }
        canvas {
            max-height: 120px;
        }
    </style>
</head>
<body class="bg-light p-4">

<div class="container">
    <h2 class="mb-4 fw-bold text-primary" data-aos="fade-down">Quick Stats Dashboard</h2>
    <div class="row g-4">

        <!-- Attendance -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="card shadow-sm stat-card p-3">
                <i class="bi bi-calendar-check stat-icon"></i>
                <h5 class="card-title">Attendance</h5>
                <p class="fw-bold text-success"><?= $attendance['present'] ?>/<?= $attendance['total'] ?> days</p>
                <canvas id="attendanceChart"></canvas>
                <a href="<?= site_url('employee/attendance-report') ?>" class="btn btn-sm btn-outline-primary mt-2">View Report</a>
            </div>
        </div>

        <!-- Leave Balance -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card shadow-sm stat-card p-3">
                <i class="bi bi-person-bounding-box stat-icon"></i>
                <h5 class="card-title">Leave Balance</h5>
                <canvas id="leaveChart"></canvas>
                <small class="d-block mt-2">Next Leave: <?= $nextLeaveDate ?? 'None' ?></small>
                <a href="<?= site_url('employee/apply-leave') ?>" class="btn btn-sm btn-outline-warning mt-2">Apply Leave</a>
            </div>
        </div>

        <!-- Payroll -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="card shadow-sm stat-card p-3">
                <i class="bi bi-cash-stack stat-icon"></i>
                <h5 class="card-title">Payroll Summary</h5>
                <canvas id="payrollChart"></canvas>
                <small class="d-block mt-2">Last Credited: <?= date('d M Y', strtotime($payroll['credited_date'] ?? 'now')) ?></small>
                <a href="<?= site_url('employee/salary-slip') ?>" class="btn btn-sm btn-outline-success mt-2">Download Slip</a>
            </div>
        </div>

        <!-- Projects & Tasks -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="card shadow-sm stat-card p-3">
                <i class="bi bi-briefcase stat-icon"></i>
                <h5 class="card-title">Projects & Tasks</h5>
                <canvas id="taskChart"></canvas>
                <small class="d-block mt-2">Next Deadline: <?= $nextDeadline ?? 'N/A' ?></small>
                <a href="<?= site_url('employee/projects') ?>" class="btn btn-sm btn-outline-info mt-2">View Board</a>
            </div>
        </div>

    </div>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    // Attendance Chart
    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($attendanceDates ?? []) ?>,
            datasets: [{
                label: 'Present',
                data: <?= json_encode($attendancePresentData ?? []) ?>,
                borderColor: '#198754',
                fill: false
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    // Leave Chart
    new Chart(document.getElementById('leaveChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode(array_column($leaveBalance, 'leave_type')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($leaveBalance, 'available_days')) ?>,
                backgroundColor: ['#0d6efd', '#ffc107', '#dc3545']
            }]
        }
    });

    // Payroll Chart
    new Chart(document.getElementById('payrollChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($payrollMonths ?? []) ?>,
            datasets: [{
                label: 'Salary',
                data: <?= json_encode($payrollAmounts ?? []) ?>,
                backgroundColor: '#20c997'
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    // Task Chart
    new Chart(document.getElementById('taskChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'In Progress', 'Completed'],
            datasets: [{
                data: [
                    <?= $projectTask['pending'] ?? 0 ?>, 
                    <?= $projectTask['in_progress'] ?? 0 ?>, 
                    <?= $projectTask['tasks_completed'] ?? 0 ?>
                ],
                backgroundColor: ['#ffc107', '#0d6efd', '#198754']
            }]
        }
    });
</script>

</body>
</html>
