<?php
// Database configuration (update if needed)
$host = 'localhost';
$dbname = 'veromax';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection error. Check XAMPP MySQL is running and credentials match.");
}

// Helper functions for blogs and comments
function fetchBlogs($status, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blogs WHERE status = ? ORDER BY created_at DESC");
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Fetch blogs error: " . $e->getMessage());
        return [];
    }
}

function fetchBlogById($id, $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Fetch blog by ID error: " . $e->getMessage());
        return null;
    }
}

function fetchComments($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT c.*, b.title as blog_title FROM comments c LEFT JOIN blogs b ON c.blog_id = b.id ORDER BY c.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Fetch comments error: " . $e->getMessage());
        return [];
    }
}

function saveBlog($title, $slug, $content, $featured_image, $status, $pdo, $id = null) {
    try {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE blogs SET title = ?, slug = ?, content = ?, featured_image = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $slug, $content, $featured_image, $status, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO blogs (title, slug, content, featured_image, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $content, $featured_image, $status]);
        }
    } catch (PDOException $e) {
        error_log("Save blog error: " . $e->getMessage());
    }
}

function approveComment($id, $pdo) {
    try {
        $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?")->execute([$id]);
    } catch (PDOException $e) {
        error_log("Approve comment error: " . $e->getMessage());
    }
}

function deleteComment($id, $pdo) {
    try {
        $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete comment error: " . $e->getMessage());
    }
}

function uploadImage($file, $path) {
    if (!file_exists($path)) {
        mkdir($path, 0777, true);
    }
    $target = $path . uniqid() . '_' . basename($file['name']);
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $target;
    }
    return '';
}
?>