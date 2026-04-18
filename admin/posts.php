<?php 
include 'layout.php'; 
include '../db.php';  // Fixed path
$posts = $pdo->query("SELECT * FROM blogs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM comments WHERE blog_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM blogs WHERE id = ?")->execute([$id]);
    header('Location: posts.php');
}
?>
<style>
    .main-content {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    h1.page-title {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
</style>
<div class="main-content">
<h1 class="page-title">All Posts <a href="post-new.php" class="btn btn-primary btn-sm">Add New</a></h1>
<table class="table table-striped">
    <thead><tr><th>ID</th></th><th>Title</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
        <?php $num = 1; foreach ($posts as $post): ?>
        <tr>
            <td><?php echo $num++; ?></td>
            <!-- <td><?php echo $post['id']; ?></td> -->
            <td><?php echo htmlspecialchars($post['title']); ?></td>
            <td><?php echo ucfirst($post['status']); ?></td>
            <td><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
            <td>
                <a href="post-new.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                <a href="?delete=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                <a href="../blog/<?php echo urlencode($post['slug']); ?>" class="btn btn-sm btn-info" target="_blank">View</a>

            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>