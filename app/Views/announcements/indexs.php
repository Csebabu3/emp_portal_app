<!DOCTYPE html>
<html>
<head>
    <title>All Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
    <style>
        .list-group-item:hover { 
            transform: translateY(-2px); 
            transition: 0.3s; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .pinned { border-left: 5px solid gold; }
        .truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-4 text-primary animate__animated animate__fadeInDown">📢 All Announcements</h2>

    <!-- Search & Filter -->
    <div class="row mb-3 g-2">
        <div class="col-md-6">
            <form method="get" action="<?= site_url('announcements') ?>">
                <input type="text" name="search" class="form-control" placeholder="🔍 Search announcements..." value="<?= isset($_GET['search']) ? esc($_GET['search']) : '' ?>">
            </form>
        </div>
        <div class="col-md-3">
            <form method="get" action="<?= site_url('announcements') ?>">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Filter by category</option>
                    <option value="General" <?= (isset($_GET['category']) && $_GET['category']=='General')?'selected':'' ?>>General</option>
                    <option value="Events" <?= (isset($_GET['category']) && $_GET['category']=='Events')?'selected':'' ?>>Events</option>
                    <option value="Urgent" <?= (isset($_GET['category']) && $_GET['category']=='Urgent')?'selected':'' ?>>Urgent</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Announcements List -->
    <ul class="list-group shadow-lg rounded animate__animated animate__fadeIn">
        <?php 
        // Sort pinned announcements first
        usort($announcements, function($a, $b){
            return $b['pinned'] - $a['pinned'];
        });
        ?>
        <?php foreach ($announcements as $a): ?>
            <li class="list-group-item list-group-item-action p-3 <?= $a['pinned'] ? 'pinned' : '' ?>">
                <h5 class="truncate">
                    <?= esc($a['title']) ?>
                    <?php if ($a['is_urgent']): ?>
                        <span class="badge bg-danger ms-2">Urgent</span>
                    <?php endif; ?>
                    <?php if(time() - strtotime($a['created_at']) < 7*24*60*60): ?>
                        <span class="badge bg-success ms-1">New</span>
                    <?php endif; ?>
                </h5>
                <small class="text-muted">
                    <i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($a['created_at'])) ?>
                    <?php if(!empty($a['category'])): ?>
                        | <i class="bi bi-tags"></i> <?= esc($a['category']) ?>
                    <?php endif; ?>
                </small>
                <div class="mt-2">
                    <a href="<?= site_url('announcements/view/'.$a['id']) ?>" class="btn btn-sm btn-outline-primary">
                        Read more <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Pagination -->
    <?php if(isset($pager)): ?>
    <div class="mt-4">
        <?= $pager->links('default','bootstrap-5') ?>
    </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
