<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs</title>
    
    <link rel="icon" href="images/veromax.jpg" type="image/png">
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>
<link rel="stylesheet" href="CSS/blog.css">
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
      <img src="images/veromax.jpg" alt="Company Logo" />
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
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="services.html">Services</a></li>
      <li class="active"><a href="#">Blog</a></li>
      <li><a href="contact.html">Contact Us</a></li>
    </ul>
  </nav>
</header>
<?php include 'db.php'; $posts = fetchBlogs('published', $pdo); ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"> <!-- Theme-inspired font -->
<style>
    body { font-family: 'Poppins', sans-serif; }
    .blog-section { padding: 80px 0; background: linear-gradient(to bottom, #f8f9fa, #ffffff); }
    .section-title { text-align: center; font-weight: 700; color: #0073aa; margin-bottom: 50px; font-size: 2.5rem; }
  .blog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-left: 32px;
    margin-right: 32px;
  }
  @media (max-width: 1200px) {
    .blog-grid {
      grid-template-columns: repeat(2, 1fr);
      margin-left: 16px;
      margin-right: 16px;
    }
  }
  @media (max-width: 700px) {
    .blog-grid {
      grid-template-columns: 1fr;
      margin-left: 8px;
      margin-right: 8px;
    }
  }
  .blog-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,115,170,0.1);
    transition: all 0.3s ease;
    border-top: 4px solid #fd7e14;
    min-width: 0;
  }
    .blog-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,115,170,0.2); }
    .blog-card img { width: 100%; height: 250px; object-fit: cover; }
    .blog-card .card-body { padding: 25px; }
    .blog-card h5 { color: #0073aa; font-weight: 600; margin-bottom: 15px; }
    .blog-meta { color: #6c757d; font-size: 0.9rem; margin-bottom: 10px; }
    .blog-excerpt { color: #495057; line-height: 1.6; }
    .btn-readmore { background: linear-gradient(135deg, #fd7e14, #0073aa); color: white; border: none; padding: 12px 25px; border-radius: 30px; font-weight: 600; transition: opacity 0.3s; }
    .btn-readmore:hover { opacity: 0.9; }
    .promo-banner { background: #fd7e14; color: white; text-align: center; padding: 15px; border-radius: 10px; margin-top: 40px; font-weight: 600; } /* Theme promo style */
</style>

<section class="blog-section">
    <div class="container">
     <!-- <section class="about-section">
  <div class="about-overlay">
    <h1>Contact Us</h1>
  </div>
</section> -->
        <h2 class="section-title">Latest News & Insights</h2> <!-- Theme-inspired title -->
        <div class="blog-grid">
            <?php if (empty($posts)): ?>
                <div class="col-span-full text-center text-muted">No posts yet—stay tuned for digital marketing tips!</div>
            <?php else: ?>
                <?php foreach ($posts as $post): 
                    $excerpt = substr(strip_tags($post['content']), 0, 150) . '...';
                    $date = date('M d, Y', strtotime($post['created_at']));
                ?>
                <div class="blog-card">
                    <?php
                        $imgPath = $post['featured_image'];
                        if (!$imgPath) {
                            $imgPath = 'https://via.placeholder.com/350x250?text=Digital+Design';
                        } elseif (!preg_match('/^https?:\/\//', $imgPath) && strpos($imgPath, 'uploads/') !== 0) {
                            $imgPath = 'uploads/' . ltrim($imgPath, '/');
                        }
                    ?>
                    <img src="<?php echo htmlspecialchars($imgPath); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($post['title']); ?></h5>
                        <p class="blog-excerpt"><?php echo $excerpt; ?></p>
                        <div class="blog-meta">Posted on <?php echo $date; ?> | Website Design & Marketing</div> <!-- Agency focus -->
                        <!-- <a href="blog-single.php?slug=<?php echo $post['slug']; ?>" class="btn-readmore">Read More</a> -->
                         <a href="blog/<?php echo $post['slug']; ?>" class="btn-readmore">Read More</a>

                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
    </div>
</section>

<!-- FOOTER SECTION -->
<footer class="footer-section">
  <div class="newsletter">
    <h2>Sign Up To Our Newsletter</h2>
    <p>Stay up to date with the latest car trends, technologies, and news by signing up to our newsletter</p>
    <form id="newsletterForm" class="newsletter-form">
      <input type="email" name="email" placeholder="Enter Your Email Address" required>
      <button type="submit">Submit</button>
    </form>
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
  <div id="messageModal" class="modal">
    <div class="modal-content">
      <p id="modalText"></p>
      <button id="closeModal">OK</button>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
  <script>
    (function(){
      emailjs.init("moIaYgCggrZyhl5B2");
    })();
  </script>
  <script src="newsletter.js"></script>
  <script src="Script/blog.js"></script>
</footer>