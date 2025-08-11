<!DOCTYPE html>
<html>
<head>
    <title>Documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2 class="mb-3">Documents</h2>
<a href="<?= site_url('documents/upload') ?>" class="btn btn-primary mb-3">Upload Document</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Employee ID</th>
                <th>Title</th>
                <th>File</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($documents)): ?>
                <?php foreach ($documents as $doc): ?>
                    <tr>
                        <td><?= $doc['id'] ?></td>
                        <td><?= $doc['employee_id'] ?></td>
                        <td><?= $doc['title'] ?></td>
                        <td><a href="<?= base_url($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-info">View</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center">No documents uploaded.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
