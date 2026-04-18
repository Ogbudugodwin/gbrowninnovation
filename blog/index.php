


    

<?php
// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../db.php'; // Ensure this is in Veromax/ root
$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    http_response_code(404);
    die("<h1>404 - No Post Specified</h1><p>Please select a post from the <a href='../blog.php'>blog page</a>.</p>");
}

try {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = ? AND status = 'published'");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
    if (!$post) {
        http_response_code(404);
        die("<h1>404 - Post Not Found</h1><p>The requested post doesn’t exist or isn’t published. Visit our <a href='../blog.php'>blog</a>.");
    }
} catch (PDOException $e) {
    error_log("Database error in blog-single.php: " . $e->getMessage());
    die("A database error occurred. Check logs or contact support.");
}

// Handle comment submission
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_name'], $_POST['comment_email'], $_POST['comment_text'])) {
//     $name = trim($_POST['comment_name']);
//     $email = trim($_POST['comment_email']);
//     $content = trim($_POST['comment_text']);
//     if ($name && $email && $content) {
//         $stmt = $pdo->prepare("INSERT INTO comments (blog_id, name, email, content, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
//         $stmt->execute([$post['id'], $name, $email, $content]);
//         $comment_success = true;
//     }
// }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax']) && $_POST['ajax'] === '1') {
    header('Content-Type: application/json');
    $name = trim($_POST['comment_name']);
    $email = trim($_POST['comment_email']);
    $content = trim($_POST['comment_text']);
    
    if ($name && $email && $content) {
        try {
            $stmt = $pdo->prepare("INSERT INTO comments (blog_id, name, email, content, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$post['id'], $name, $email, $content]);
            echo json_encode(['success' => true, 'message' => 'Comment submitted successfully. Pending approval.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['seo_title'] ?? $post['title']); ?> | Veromax Digital Agency</title>
    <?php if (!empty($post['meta_description'])): ?>
    <meta name="description" content="<?php echo htmlspecialchars($post['meta_description']); ?>">
    <?php endif; ?>
    <?php if (!empty($post['focus_keyphrase']) || !empty($post['keyphrase_synonym'])): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($post['focus_keyphrase']); ?><?php if (!empty($post['keyphrase_synonym'])) echo ', ' . htmlspecialchars($post['keyphrase_synonym']); ?>">
    <?php endif; ?>

    <link rel="icon" href="../images/veromax.jpg" type="image/png">
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../CSS/blog-single.css">
    <style>
    /* Responsive navbar: hide links on mobile until hamburger is clicked */
    
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; color: #333; }
        .single-post-hero { background: linear-gradient(135deg, #6e380bff, #0073aa); color: white; padding: 80px 0; text-align: center; border-bottom-left-radius: 50px; border-bottom-right-radius: 50px; position: relative; overflow: hidden;}
        .single-post-hero::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%); }
        .single-post-hero { padding: 40px 0; }
        .post-content { max-width: 900px; margin: 40px auto; line-height: 1.8; }
        .post-content img { width: 100%; max-width: 1000px; height: 180px; object-fit: cover; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin: 20px auto; display: block; }
        .post-meta { font-size: 0.9rem; color: #6c757d; margin-bottom: 20px; }
        .btn-back { background: linear-gradient(135deg, #0073aa, #fd7e14); color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; transition: transform 0.3s; text-decoration: none; display: inline-block; }
        .btn-back:hover { transform: scale(1.05); }
        .agency-promo { background: #fd7e14; color: white; padding: 20px; border-radius: 10px; text-align: center; margin-top: 40px; font-weight: 600; }
    </style>
</head>
<body>

<!-- Top Offer Banner -->
  <div class="top-banner">
    <p>
      Create boldly, innovate endlessly, and embrace the power of digital transformation — your future begins with just one click.
    </p>
    
  </div>

  <div class="marketing-line">
  Finding the best marketing solution for your business.
</div>

  <!-- Main Header -->
<header class="main-header">
  <div class="top-row">
    <div class="logo">
      <img src="../images/veromax.jpg" alt="Company Logo" />
    </div>

    <div class="header-buttons">
      <div class="call-us">
        <span>CALL US</span>
        <strong>+234 803 346 0031</strong>
      </div>
    </div>

    <!-- Hamburger Icon Button -->
    <button id="hamburger" class="hamburger" aria-label="Menu">&#9776;</button>
  </div>

  <!-- Navigation Links -->
  <nav id="navbar" class="navbar">
    <ul class="nav-links">
      <li><a href="../index.html">Home</a></li>
      <li><a href="../about.html">About</a></li>
      <li><a href="../services.html">Services</a></li>
      <li ><a href="../blog.php">Blog</a></li>
      <li><a href="../contact.html">Contact Us</a></li>
    </ul>
  </nav>
</header>
    <!-- Insert your custom header HTML/CSS/JS here -->
    
    <section class="single-post-hero">
        <div class="container">
            <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        </div>
    </section>
    
    <section class="post-content container">
        <?php if (!empty($post['featured_image'])): ?>
            <?php
$imgPath = $post['featured_image'];
// Check if the image is not an absolute URL
if (!preg_match('/^https?:\/\//', $imgPath)) {
    // Adjust the relative path (from /blog/ to /uploads/)
    $imgPath = '../uploads/' . ltrim($imgPath, '/');
}
?>
<img 
    src="<?php echo htmlspecialchars($imgPath); ?>" 
    alt="<?php echo htmlspecialchars($post['title']); ?>" 
    style="width:100%;max-width:700px;height:auto;display:block;margin:0 auto 30px auto;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,0.12);"
>

        <?php endif; ?>
        <?php echo $post['content']; ?>
        <hr>
        <h3>Comments</h3>
        <?php
        // Fetch approved comments for this post
        $comments = [];
        $stmt = $pdo->prepare("SELECT name, content, created_at FROM comments WHERE blog_id = ? AND status = 'approved' ORDER BY created_at DESC");
        $stmt->execute([$post['id']]);
        $comments = $stmt->fetchAll();
        ?>
        <div class="mb-4">
            <?php if (empty($comments)): ?>
                <p class="text-muted">No comments yet.</p>
            <?php else: ?>
                <?php foreach ($comments as $c): ?>
                    <div style="background:#f8f9fa;border-radius:8px;padding:12px 18px;margin-bottom:12px;">
                        <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                        <span class="text-muted" style="font-size:0.9em;">on <?php echo date('M d, Y', strtotime($c['created_at'])); ?></span>
                        <div><?php echo nl2br(htmlspecialchars($c['content'])); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <h3>Leave a Comment</h3>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
            <div class="mb-3">
                <label for="comment_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="comment_name" name="comment_name" required>
            </div>
            <div class="mb-3">
                <label for="comment_email" class="form-label">Email</label>
                <input type="email" class="form-control" id="comment_email" name="comment_email" required>
            </div>
            <div class="mb-3">
                <label for="comment_text" class="form-label">Comment</label>
                <textarea class="form-control" id="comment_text" name="comment_text" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Comment</button>
        </form>
        
    </section>
    <!-- FOOTER SECTION -->
<footer class="footer-section">
  <div class="newsletter">
    <h2>Sign Up To Our Newsletter</h2>
    <p>Stay up to date with the latest car trends, technologies, and news by signing up to our newsletter</p>
    <div class="newsletter-form">
      <input type="email" placeholder="Enter Your Email Address">
      <button type="submit">Submit</button>
    </div>
  </div>

  <div class="footer-content">
    <div class="footer-column">
      <h3>Digital Services</h3>
      <h4>Our Solutions</h4>
      <p>Search Engine Optimization, video editing, social media management, app development, and graphic design — tailored to elevate your brand and drive results.</p>
    </div>
    <div class="footer-column">
      <h3>Services</h3>
      <ul>
        <li><a href="#">Website Development</a></li>
        <li><a href="#">Search Engine Optimization</a></li>
        <li><a href="#">Brand Development</a></li>
        <li><a href="#">Social Media Management</a></li>
        <li><a href="#">Graphic Design</a></li>
        <li><a href="#">UI/UX Design</a></li>
      
      </ul>
    </div>
    <div class="footer-column">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About Us</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="contact.html">Contact Us</a></li>
        <li><a href="services.html">Services</a></li>
        
      </ul>
    </div>
    <div class="footer-column">
      <h3>Support</h3>
      <ul>
        <li><a href="contact.html">Contact Us</a></li>
        <li><a href="faq.html">FAQ</a></li>
        <li><a href="#">Blog</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© Veromax Technology 2025</p>
  </div>
</footer>
    <!-- Insert your custom footer HTML/CSS/JS here -->
    <script src="../Script/blog-single.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>




    <script>
document.querySelector('form').addEventListener('submit', function (e) {
    e.preventDefault(); // Stop page reload

    const form = e.target;
    const formData = new FormData(form);
    formData.append('ajax', '1');

    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const messageDiv = document.createElement('div');
        messageDiv.className = data.success ? 'alert alert-success mt-3' : 'alert alert-danger mt-3';
        messageDiv.textContent = data.message;
        form.parentElement.insertBefore(messageDiv, form);

        if (data.success) {
            form.reset();
        }
    })
    .catch(() => {
        alert('An error occurred while submitting the comment.');
    });
});
</script>

</body>
</html>