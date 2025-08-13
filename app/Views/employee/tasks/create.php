<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
    <h2>Create Task</h2>
    <form method="post" action="<?= site_url('employee/tasks/store') ?>" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="<?= site_url('employee/tasks') ?>" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
