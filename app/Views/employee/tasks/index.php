<!DOCTYPE html>
<html>
<head>
    <title>Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
    <h2 class="mb-4">My Tasks</h2>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <a href="<?= site_url('employee/tasks/create') ?>" class="btn btn-primary mb-3">Add Task</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($tasks)): foreach($tasks as $task): ?>
            <tr>
                <td><?= $task['id'] ?></td>
                <td><?= esc($task['title']) ?></td>
                <td><span class="badge bg-<?= $task['status'] == 'completed' ? 'success' : ($task['status'] == 'in_progress' ? 'warning' : 'secondary') ?>">
                    <?= ucfirst($task['status']) ?>
                </span></td>
                <td><?= $task['due_date'] ?></td>
                <td>
                    <a href="<?= site_url('employee/tasks/edit/'.$task['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= site_url('employee/tasks/delete/'.$task['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this task?')">Delete</a>
                    <?php if($task['status'] != 'completed'): ?>
                        <a href="<?= site_url('employee/tasks/mark-complete/'.$task['id']) ?>" class="btn btn-sm btn-success">Mark Complete</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center">No tasks found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
