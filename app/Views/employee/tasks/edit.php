<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
    <h2>Edit Task</h2>
    <form method="post" action="<?= site_url('employee/tasks/update/'.$task['id']) ?>" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="<?= esc($task['title']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= esc($task['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="in_progress" <?= $task['status']=='in_progress'?'selected':'' ?>>In Progress</option>
                <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Completed</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" value="<?= $task['due_date'] ?>" class="form-control" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="<?= site_url('employee/tasks') ?>" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
