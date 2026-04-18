<?php 
include 'layout.php'; 
include '../db.php';
$id = isset($_GET['id']) ? $_GET['id'] : null;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $post = [];
}
if ($_POST) {
    $title = $_POST['title'];
    // Always generate slug from title, removing special characters and extra hyphens
    $slug = strtolower(trim($_POST['title']));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug); // Replace non-alphanumeric with hyphen
    $slug = preg_replace('/-+/', '-', $slug); // Replace multiple hyphens with one
    $slug = trim($slug, '-'); // Remove leading/trailing hyphens
    $content = $_POST['content'];
    $status = $_POST['status'];
    $focus_keyphrase = $_POST['focus_keyphrase'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
    $seo_title = $_POST['seo_title'] ?? '';
    $keyphrase_synonym = $_POST['keyphrase_synonym'] ?? '';
    $featured = $_FILES['featured']['name'] ? uploadImage($_FILES['featured'], '../uploads/') : ($post['featured_image'] ?? '');
    if ($id) {
        $pdo->prepare("UPDATE blogs SET title=?, slug=?, content=?, featured_image=?, status=?, focus_keyphrase=?, meta_description=?, seo_title=?, keyphrase_synonym=? WHERE id=?")
            ->execute([$title, $slug, $content, $featured, $status, $focus_keyphrase, $meta_description, $seo_title, $keyphrase_synonym, $id]);
    } else {
        $pdo->prepare("INSERT INTO blogs (title, slug, content, featured_image, status, focus_keyphrase, meta_description, seo_title, keyphrase_synonym) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$title, $slug, $content, $featured, $status, $focus_keyphrase, $meta_description, $seo_title, $keyphrase_synonym]);
    }
    header('Location: posts.php');
}
// uploadImage function as before
?>
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.css" />
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>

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
<h1 class="page-title"><?php echo $id ? 'Edit Post' : 'Add New Post'; ?></h1>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>" required></div>
    <div class="mb-3"><label>Slug</label><input type="text" name="slug" class="form-control" value="<?php echo $post['slug'] ?? ''; ?>"></div>
    <div class="mb-3"><label>Featured Image</label><input type="file" name="featured" class="form-control"></div>
    <!-- Meta fields as before -->
    <div class="mb-3"><label>Content</label><textarea id="content" name="content"><?php echo $post['content'] ?? ''; ?></textarea></div>
    <div class="mb-3"><label>Focus Keyphrase</label><input type="text" name="focus_keyphrase" class="form-control" value="<?php echo htmlspecialchars($post['focus_keyphrase'] ?? ''); ?>"></div>
    <div class="mb-3"><label>Meta Description</label><input type="text" name="meta_description" class="form-control" value="<?php echo htmlspecialchars($post['meta_description'] ?? ''); ?>"></div>
    <div class="mb-3"><label>SEO Title</label><input type="text" name="seo_title" class="form-control" value="<?php echo htmlspecialchars($post['seo_title'] ?? ''); ?>"></div>
    <div class="mb-3"><label>Keyphrase Synonym</label><input type="text" name="keyphrase_synonym" class="form-control" value="<?php echo htmlspecialchars($post['keyphrase_synonym'] ?? ''); ?>"></div>
    <button type="submit" name="status" value="draft" class="btn btn-secondary">Save Draft</button>
    <button type="submit" name="status" value="published" class="btn btn-primary">Publish</button>
</form>
</div>
<script>
    ClassicEditor.create(document.querySelector('#content'), { ckfinder: { uploadUrl: '../upload.php' } });
</script>