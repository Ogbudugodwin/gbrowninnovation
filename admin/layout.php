<?php session_start(); if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - ObejorDev</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="../images/veromax.jpg" type="image/png">
    <style>
        body { background-color: #f0f0f0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        .admin-bar { background: #23282d; color: white; height: 32px; position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; padding: 0 10px; display: flex; align-items: center; justify-content: space-between; }
        .admin-bar a { color: #eee; text-decoration: none; margin: 0 10px; }
        .sidebar { background: #191e23; color: white; width: 160px; position: fixed; top: 32px; bottom: 0; left: 0; padding: 20px 0; overflow-y: auto; }
        .sidebar .nav-link { color: #b4b9be; padding: 10px 20px; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: #0073aa; }
    .main-content { margin-left: 220px; margin-top: 0px !important; padding: 20px 20px 0 20px; background: #fff; min-height: calc(10vh - 32px); transition: margin-left 0.3s; }
        .sidebar { width: 220px; }
        @media (max-width: 900px) {
            .sidebar { width: 140px; }
            .main-content { margin-left: 140px; }
        }
        @media (max-width: 768px) {
            .sidebar { width: 100px; }
            .main-content { margin-left: 100px; }
        }
        .ck-editor__editable_inline {
            min-height: 300px;
        }
        .wrap { max-width: 900px; }
    .page-title { border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-top: 0 !important; padding-top: 0 !important; }
    </style>
</head>
<body>
    <div class="admin-bar">
        <div>Veromax Admin</div>
        <div>
            <a href="#"><i class="bi bi-person"></i> <?php echo $_SESSION['user']['name']; ?></a>
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>
    </div>
    <div class="sidebar">
        <ul class="nav flex-column">
            <li><a href="index.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li>
                <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#postsMenu"><i class="bi bi-journal-text me-2"></i> Posts</a>
                <div id="postsMenu" class="collapse">
                    <a href="posts.php" class="nav-link ps-4">All Posts</a>
                    <a href="post-new.php" class="nav-link ps-4">Add New</a>
                </div>
            </li>
            <li><a href="comments.php" class="nav-link"><i class="bi bi-chat-dots me-2"></i> Comments</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="wrap">
            <!-- Page content -->
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>