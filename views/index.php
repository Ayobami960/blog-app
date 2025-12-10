<?php
session_abort();
session_start();
// include '../controllers/user.guard.php';
include '../models/post.php';

// $user = $_SESSION['user'] ?? null;
$post = new PostConfig();
$all_posts = $post->PostByLimit(3);
$categories = $post->fetchCategory();
?>

<?php include 'header.php' ?>

<style>
  /* Professional Base Styles */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.6;
    color: #333;
    background: #ffffff;
  }

  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  /* Enhanced Card Styles */
  .post-card {
    background: #ffffff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(0, 0, 0, 0.05);
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  .post-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
  }

  .card-img-container {
    overflow: hidden;
    height: 250px;
    position: relative;
  }

  .card-img-top {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .post-card:hover .card-img-top {
    transform: scale(1.05);
  }

  .card-body {
    padding: 30px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .card-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 12px;
    line-height: 1.3;
    display: -webkit-box;
    /* -webkit-line-clamp: 2; */
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .card-text {
    color: #6b7280;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: auto;
    display: -webkit-box;
    /* -webkit-line-clamp: 3; */
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

 .date-badge {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    width: fit-content;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 500;
    display: inline-block;
    margin-bottom: 15px;
  }
  .card-footer-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #f3f4f6;
    margin-top: 20px;
  }

  .read-more-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 12px 24px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
  }

  .read-more-btn:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
  }

  .reading-time {
    color: #9ca3af;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  /* Hero Section */
  .hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    position: relative;
    overflow: hidden;
    padding: 120px 0 80px;
    text-align: center;
  }

  .hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><radialGradient id="a" cx="50%" cy="40%"><stop offset="0%" stop-color="%23fff" stop-opacity=".1"/><stop offset="100%" stop-color="%23fff" stop-opacity="0"/></radialGradient></defs><circle cx="50" cy="10" r="10" fill="url(%23a)"/></svg>') repeat;
    opacity: 0.1;
  }

  .hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
  }

  .hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    letter-spacing: -1px;
  }

  .hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 40px;
    opacity: 0.9;
    font-weight: 400;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }

  .hero-btn {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 16px 32px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .hero-btn:hover {
    background: white;
    color: #667eea;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
  }

  /* Featured Post Section */
  .featured-post {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 25px;
    padding: 50px;
    margin: 60px 0;
    position: relative;
    overflow: hidden;
  }

  .featured-post::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: rotate 10s linear infinite;
  }

  @keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  .featured-badge {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 10px 20px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 25px;
    display: inline-block;
    backdrop-filter: blur(10px);
  }

  .featured-post h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.3;
  }

  .featured-post p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 25px;
    line-height: 1.6;
  }

  .featured-post .hero-btn {
    margin-top: 10px;
  }

  /* Statistics Section */
  .stats-section {
    background: #1f2937;
    color: white;
    padding: 80px 0;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
    text-align: center;
  }

  .stat-item {
    padding: 20px;
  }

  .stat-number {
    font-size: 3rem;
    font-weight: 800;
    color: #667eea;
    display: block;
    margin-bottom: 10px;
  }

  .stat-label {
    font-size: 1.1rem;
    opacity: 0.8;
    font-weight: 500;
  }

  /* Posts Section */
  .posts-section {
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 50%, #f8fafc 100%);
    padding: 100px 0;
  }

  .section-header {
    text-align: center;
    margin-bottom: 60px;
  }

  .section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 20px;
    position: relative;
  }

  .section-title::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 2px;
  }

  .section-subtitle {
    font-size: 1.1rem;
    color: #6b7280;
    max-width: 600px;
    margin: 0 auto;
  }

  .posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
  }

  .view-more-container {
    text-align: end;
    margin-top: 40px;
  }

  /* Newsletter Section */
  .newsletter-section {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 100px 0;
    text-align: center;
  }

  .newsletter-section h3 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
  }

  .newsletter-section .lead {
    font-size: 1.2rem;
    margin-bottom: 40px;
    opacity: 0.9;
  }

  .newsletter-form {
    max-width: 500px;
    margin: 0 auto;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
  }

  .newsletter-input {
    flex: 1;
    min-width: 250px;
    padding: 16px 20px;
    border: none;
    border-radius: 25px;
    font-size: 1rem;
    outline: none;
  }

  .newsletter-btn {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 16px 30px;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .newsletter-btn:hover {
    background: white;
    color: #f5576c;
    transform: translateY(-2px);
  }

  .newsletter-disclaimer {
    margin-top: 20px;
    font-size: 0.9rem;
    opacity: 0.8;
  }

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: 100px 20px;
    color: #9ca3af;
  }

  .empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #d1d5db;
  }

  .empty-state h4 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #6b7280;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .hero-title {
      font-size: 2.5rem;
    }
    
    .hero-subtitle {
      font-size: 1.1rem;
    }
    
    .newsletter-form {
      flex-direction: column;
      gap: 15px;
    }
    
    .newsletter-input {
      min-width: 100%;
    }
    
    .posts-grid {
      grid-template-columns: 1fr;
      gap: 25px;
    }
    
    .featured-post {
      padding: 30px;
      margin: 40px 0;
    }
    
    .featured-post h3 {
      font-size: 1.5rem;
    }
    
    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
    }
    
    .stat-number {
      font-size: 2.5rem;
    }
  }

  @media (max-width: 480px) {
    .hero-section {
      padding: 80px 0 60px;
    }
    
    .section-title {
      font-size: 2rem;
    }
    
    .stats-grid {
      grid-template-columns: 1fr;
    }
  }

  /* Loading Animation */
  .fade-in-up {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.8s ease forwards;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Scroll animations */
  .animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
  }

  .animate-on-scroll.visible {
    opacity: 1;
    transform: translateY(0);
  }
</style>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="hero-content">
      <h1 class="hero-title">Welcome to Nextblog</h1>
      <p class="hero-subtitle">See all latest information in our website and post your ideas </p>
      <a href="#posts" class="hero-btn">
        <i class="fas fa-arrow-down"></i>
        Explore Latest Posts
      </a>
    </div>
  </div>
</section>

<!-- Featured Post Section -->
<?php if ($all_posts && count($all_posts) > 0) { ?>
  <section class="py-5">
    <div class="container">
      <div class="featured-post animate-on-scroll">
        <span class="featured-badge">
          <i class="fas fa-star"></i>
          Featured Post
        </span>
        <div class="row align-items-center">
          <div class="col-md-8">
            <h3><?php echo htmlspecialchars($all_posts[0]['title']); ?></h3>
            <p><?php echo htmlspecialchars(substr($all_posts[0]['content'], 0, 150)) ?>...</p>
            <a href="singlePost.php/?post_id=<?php echo $all_posts[0]['id']?>" class="hero-btn">
              <i class="fas fa-arrow-right"></i>
              Read Featured Post
            </a>
          </div>
          <div class="col-md-4">
            <img src="../uploads/images/<?php echo $all_posts[0]['image_path'] ?>" 
                 class="img-fluid rounded-3" 
                 alt="Featured Post" 
                 style="max-height: 250px; width: 100%; object-fit: cover;">
          </div>
        </div>
      </div>
    </div>
  </section>
<?php } ?>

<!-- Statistics Section -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item animate-on-scroll">
        <span class="stat-number"><?php echo count($all_posts); ?>k+</span>
        <div class="stat-label">Total Posts</div>
      </div>
      <div class="stat-item animate-on-scroll">
        <span class="stat-number">12K+</span>
        <div class="stat-label">Readers</div>
      </div>
      <div class="stat-item animate-on-scroll">
        <span class="stat-number"><?php echo count($categories) ?>k+</span>
        <div class="stat-label">Categories</div>
      </div>
      <div class="stat-item animate-on-scroll">
        <span class="stat-number">2.5K+</span>
        <div class="stat-label">Comments</div>
      </div>
    </div>
  </div>
</section>

<!-- Recent Posts Section -->
<section class="posts-section" id="posts">
  <div class="container">
    <div class="section-header">
      <h3 class="section-title">Recent Posts</h3>
      <p class="section-subtitle">Stay updated with our latest articles and insights</p>
    </div>
    
    <?php if ($all_posts && count($all_posts) > 0) { ?>
      <div class="posts-grid">
        <?php foreach ($all_posts as $index => $post) { ?>
          <article class="post-card animate-on-scroll">
            <div class="card-img-container">
              <img src="../uploads/images/<?php echo $post['image_path'] ?>" 
                   class="card-img-top" 
                   alt="<?php echo htmlspecialchars($post['title']) ?>">
            </div>
            <div class="card-body">
              <span class="date-badge">
                <i class="fas fa-calendar-alt"></i>
                <?php
                $date = date_create($post['created_at']);
                echo $date->format('M d, Y');
                ?>
              </span>
              
              <h5 class="card-title"><?php echo htmlspecialchars($post['title']) ?></h5>
              
              <p class="card-text">
                <?php echo htmlspecialchars(substr($post['content'], 0, 120)) ?>...
              </p>
              
              <div class="card-footer-meta">
                <a href="singlePost.php/?post_id=<?php echo $post['id'] ?>" class="read-more-btn">
                  <i class="fas fa-arrow-right"></i>
                  Read More
                </a>
                <div class="reading-time">
                  <i class="fas fa-clock"></i>
                  <?php
                  $word_count = str_word_count($post['content']);
                  $reading_time = ceil($word_count / 200);
                  echo $reading_time . " min read";
                  ?>
                </div>
              </div>
            </div>
          </article>
        <?php } ?>
      </div>
      
      <div class="view-more-container">
        <a href="allpost.php" class="read-more-btn">
          <i class="fas fa-plus"></i>
          View All Posts
        </a>
      </div>
    <?php } else { ?>
      <div class="empty-state">
        <i class="fas fa-newspaper"></i>
        <h4>No Posts Available</h4>
        <p>Check back later for new content!</p>
      </div>
    <?php } ?>
  </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
  <div class="container">
    <h3>Stay Updated</h3>
    <p class="lead">Subscribe to our newsletter and never miss a post!</p>
    
    <form class="newsletter-form" onsubmit="handleNewsletterSubmit(event)">
      <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
      <button type="submit" class="newsletter-btn">
        <i class="fas fa-paper-plane"></i>
        Subscribe
      </button>
    </form>
    
    <p class="newsletter-disclaimer">
      <i class="fas fa-lock"></i>
      We respect your privacy. Unsubscribe at any time.
    </p>
  </div>
</section>

<script>
// Newsletter form handling
function handleNewsletterSubmit(event) {
  event.preventDefault();
  const email = event.target.querySelector('input[type="email"]').value;
  
  if (email) {
    alert('Thank you for subscribing! We\'ll keep you updated.');
    event.target.reset();
  }
}

// Smooth scrolling for anchor links
document.addEventListener('DOMContentLoaded', function() {
  // Smooth scroll
  const links = document.querySelectorAll('a[href^="#"]');
  links.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
  
  // Scroll animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, observerOptions);
  
  document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
  });
});
</script>

<?php include 'footer.php' ?>