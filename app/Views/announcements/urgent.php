<!DOCTYPE html>
<html>
<head>
    <title>Urgent Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card mb-4 border-danger shadow-sm animate__animated animate__slideInDown">
        <div class="card-header bg-danger text-white fw-bold">🚨 Urgent Announcements</div>
        <div class="card-body">
            <?php if (!empty($announcements)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($announcements as $a): ?>
                        <li class="list-group-item">
                            <strong><?= esc($a['title']) ?></strong>
                            <br>
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> <?= esc($a['created_at']) ?>
                            </small>
                            <div class="mt-2">
                                <a href="<?= site_url('announcements/view/'.$a['id']) ?>" class="btn btn-sm btn-outline-dark">
                                    Read more
                                </a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= site_url('announcements') ?>" class="btn btn-sm btn-primary mt-3">
                    View All Announcements
                </a>
            <?php else: ?>
                <p class="text-muted">No urgent announcements right now.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
