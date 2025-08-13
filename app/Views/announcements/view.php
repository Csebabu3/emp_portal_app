<!DOCTYPE html>
<html>
<head>
    <title><?= esc($announcement['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">

<div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card shadow-lg border-0">
        <div class="card-body">
            <h2 class="card-title text-primary"><?= esc($announcement['title']) ?></h2>
            <p class="text-muted">
                <i class="bi bi-calendar-event"></i> <?= esc($announcement['created_at']) ?>
            </p>
            <p class="card-text"><?= esc($announcement['content']) ?></p>
            <a href="<?= site_url('announcements') ?>" class="btn btn-secondary">
                ← Back to All Announcements
            </a>
        </div>
    </div>
</div>

</body>
</html>
