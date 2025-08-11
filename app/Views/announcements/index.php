<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .card { border-radius: 12px; box-shadow: 0px 3px 6px rgba(0,0,0,0.1); }
        .announcement-date { font-size: 0.85rem; color: gray; }
        .badge-category { font-size: 0.75rem; }
        .pinned { border-left: 5px solid gold; }
        .truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📢 Announcements</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">
            ➕ Add Announcement
        </button>
    </div>

    <!-- Search & Filter -->
    <div class="row mb-4 g-2">
        <div class="col-md-5">
            <input type="text" class="form-control" placeholder="🔍 Search announcements...">
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">Filter by category</option>
                <option value="General">General</option>
                <option value="Events">Events</option>
                <option value="Urgent">Urgent</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" class="form-control" title="From date">
        </div>
        <div class="col-md-2">
            <button class="btn btn-secondary w-100">Filter</button>
        </div>
    </div>

    <!-- Announcements List -->
    <div class="row g-4">
        <!-- Example Announcement Card -->
        <div class="col-md-4">
            <div class="card p-3 ">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold truncate">System Maintenance</h5>
                    <span class="badge bg-danger badge-category">Urgent</span>
                </div>
                <p class="truncate">Scheduled maintenance will occur on 15th August. Please save your work.</p>
                <!-- <a href="#" class="small text-decoration-none">📎 Attachment.pdf</a> -->
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="announcement-date">10 Aug 2025</span>
                    <span class="badge bg-success">New</span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-warning">✏ Edit</button>
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </div>
            </div>
        </div>

        <!-- Another Announcement -->
        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold truncate">Team Outing</h5>
                    <span class="badge bg-info badge-category">Events</span>
                </div>
                <p class="truncate">Join us for the team outing on 20th August. It’s going to be fun!</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="announcement-date">08 Aug 2025</span>
                    <span class="badge bg-secondary">Read</span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-warning">✏ Edit</button>
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </div>
            </div>
        </div>

        <!-- Another Announcement -->
        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold truncate">New Policy Update</h5>
                    <span class="badge bg-success badge-category">General</span>
                </div>
                <p class="truncate">Please review the updated company policies in the shared folder.</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="announcement-date">07 Aug 2025</span>
                    <span class="badge bg-success">New</span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-warning">✏ Edit</button>
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </div>
            </div>
        </div>
    </div>

       <div class="row g-4 mt-3">
        <!-- Example Announcement Card -->
        <div class="col-md-4">
            <div class="card p-3 pinned">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold truncate">System Maintenance</h5>
                    <span class="badge bg-danger badge-category">Urgent</span>
                </div>
                <p class="truncate">Scheduled maintenance will occur on 15th August. Please save your work.</p>
                <!-- <a href="#" class="small text-decoration-none">📎 Attachment.pdf</a> -->
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="announcement-date">10 Aug 2025</span>
                    <span class="badge bg-success">New</span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-warning">✏ Edit</button>
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </div>
            </div>
        </div>

        <!-- Another Announcement -->
        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold truncate">Team Outing</h5>
                    <span class="badge bg-info badge-category">Events</span>
                </div>
                <p class="truncate">Join us for the team outing on 20th August. It’s going to be fun!</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="announcement-date">08 Aug 2025</span>
                    <span class="badge bg-secondary">Read</span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-warning">✏ Edit</button>
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </div>
            </div>
        </div>

        <!-- Another Announcement -->
        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold truncate">New Policy Update</h5>
                    <span class="badge bg-success badge-category">General</span>
                </div>
                <p class="truncate">Please review the updated company policies in the shared folder.</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="announcement-date">07 Aug 2025</span>
                    <span class="badge bg-success">New</span>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-sm btn-warning">✏ Edit</button>
                    <button class="btn btn-sm btn-danger">🗑 Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item disabled"><a class="page-link" href="#">Prev</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
        </ul>
    </nav>
</div>

<!-- Add/Edit Announcement Modal -->
<div class="modal fade" id="addAnnouncementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control mb-3" placeholder="Title" required>
                <textarea class="form-control mb-3" rows="3" placeholder="Content" required></textarea>
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" required>
                            <option value="">Select category</option>
                            <option value="General">General</option>
                            <option value="Events">Events</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="file" class="form-control">
                    </div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="pinToTop">
                    <label class="form-check-label" for="pinToTop">Pin to Top</label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
