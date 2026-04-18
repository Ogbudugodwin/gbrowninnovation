<?php 
include 'layout.php'; 
include '../db.php';
$comments = $pdo->query("SELECT c.*, b.title as blog_title FROM comments c JOIN blogs b ON c.blog_id = b.id ORDER BY c.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'approve') $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
    if ($_GET['action'] == 'delete') $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
    header('Location: comments.php');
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
<h1 class="page-title">Comments</h1>
<table class="table table-striped">
    <thead><tr><th>ID</th><th>Blog</th><th>Content</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach ($comments as $comment): ?>
        <tr>
            <td><?php echo $comment['id']; ?></td>
            <td><?php echo htmlspecialchars($comment['blog_title']); ?></td>
            <td><?php echo substr(htmlspecialchars($comment['content']), 0, 50) . '...'; ?></td>
            <td><?php echo ucfirst($comment['status']); ?></td>
            <td><?php echo date('M d, Y', strtotime($comment['created_at'])); ?></td>
            <td>
                <?php if ($comment['status'] == 'pending'): ?><a href="?action=approve&id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-success">Approve</a><?php endif; ?>
                <a href="?action=delete&id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>