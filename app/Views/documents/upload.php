<!DOCTYPE html>
<html>
<head>
    <title>Upload Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-3">Upload Document</h2>

<form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Employee ID</label>
        <input type="number" name="employee_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Document Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Upload File</label>
        <input type="file" name="document" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Upload</button>
</form>

</body>
</html>
