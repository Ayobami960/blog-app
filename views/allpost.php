<?php
include '../models/post.php';
$post = new PostConfig();
$all_posts = $post->PostByLimit();
?>

<?php include 'header.php'; ?>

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

    /* Header Section */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 80px 0 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><radialGradient id="a" cx="50%" cy="40%"><stop offset="0%" stop-color="%23fff" stop-opacity=".1"/><stop offset="100%" stop-color="%23fff" stop-opacity="0"/></radialGradient></defs><circle cx="50" cy="10" r="10" fill="url(%23a)"/></svg>') repeat;
        opacity: 0.1;
    }

    .page-header-content {
        position: relative;
        z-index: 2;
    }

    .page-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        letter-spacing: -1px;
    }

    .page-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        font-weight: 400;
        max-width: 600px;
        margin: 0 auto;
    }

    .breadcrumb-nav {
        margin-top: 30px;
    }

    .breadcrumb {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 20px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .breadcrumb a {
        color: white;
        text-decoration: none;
        opacity: 0.8;
        transition: opacity 0.3s ease;
    }

    .breadcrumb a:hover {
        opacity: 1;
    }

    .breadcrumb-separator {
        opacity: 0.6;
    }

    /* Main Content Section */
    .posts-section {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 50%, #f8fafc 100%);
        padding: 80px 0;
        min-height: 100vh;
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

    .posts-count {
        font-size: 1.1rem;
        color: #6b7280;
        margin-top: 25px;
    }

    /* Enhanced Post Cards */
    .posts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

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
        position: relative;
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
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-text {
        color: #6b7280;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: auto;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .date-badge {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        width: fit-content;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 16px;
        letter-spacing: 0.5px;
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

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 100px 20px;
        color: #9ca3af;
        grid-column: 1 / -1;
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

    .empty-state p {
        font-size: 1rem;
        color: #9ca3af;
    }

    /* Filter/Search Section */
    .filter-section {
        background: white;
        padding: 30px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .filter-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        flex: 1;
        max-width: 400px;
    }

    .search-input {
        width: 100%;
        padding: 12px 20px 12px 45px;
        border: 2px solid #e5e7eb;
        border-radius: 25px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
        outline: none;
    }

    .search-input:focus {
        border-color: #667eea;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    .filter-tags {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-tag {
        background: #f3f4f6;
        color: #6b7280;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .filter-tag:hover,
    .filter-tag.active {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    /* Pagination */
    .pagination-section {
        text-align: center;
        margin-top: 40px;
    }

    .pagination-btn {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 15px 30px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .pagination-btn:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-title {
            font-size: 2.5rem;
        }
        
        .posts-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        
        .filter-container {
            flex-direction: column;
            gap: 15px;
        }
        
        .search-box {
            max-width: 100%;
        }
        
        .posts-section {
            padding: 60px 0;
        }
    }

    @media (max-width: 480px) {
        .page-header {
            padding: 60px 0 40px;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .filter-tags {
            justify-content: center;
        }
    }

   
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

    
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }

    .animate-on-scroll.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .post-card:nth-child(1) { animation-delay: 0.1s; }
    .post-card:nth-child(2) { animation-delay: 0.2s; }
    .post-card:nth-child(3) { animation-delay: 0.3s; }
    .post-card:nth-child(4) { animation-delay: 0.4s; }
    .post-card:nth-child(5) { animation-delay: 0.5s; }
    .post-card:nth-child(6) { animation-delay: 0.6s; }
</style>

<!-- Page Header -->
<header class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">All Posts</h1>
            <p class="page-subtitle">Explore and learn more in Knowledge</p>
            <nav class="breadcrumb-nav">
                <div class="breadcrumb">
                    <a href="index.php">
                        <i class="fas fa-home"></i>
                        Home
                    </a>
                    <span class="breadcrumb-separator">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                    <span>All Posts</span>
                </div>
            </nav>
        </div>
    </div>
</header>



<!-- Posts Section -->
<section class="posts-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest Articles</h2>
            <?php if ($all_posts) { ?>
                <p class="posts-count">
                    <i class="fas fa-newspaper"></i>
                    Showing <?php echo count($all_posts); ?> articles
                </p>
            <?php } ?>
        </div>

        <div class="posts-grid">
            <?php if ($all_posts && count($all_posts) > 0) { ?>
                <?php foreach ($all_posts as $index => $post) { ?>
                    <article class="post-card animate-on-scroll fade-in-up">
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
                            
                            <h3 class="card-title"><?php echo htmlspecialchars($post['title']) ?></h3>
                            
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
            <?php } else { ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h4>No Posts Available</h4>
                    <p>Check back later for new content, or try adjusting your search criteria.</p>
                </div>
            <?php } ?>
        </div>

        <!-- Pagination -->
        <?php if ($all_posts && count($all_posts) > 12) { ?>
            <div class="pagination-section">
                <button class="pagination-btn" onclick="loadMorePosts()">
                    <i class="fas fa-plus"></i>
                    Load More Articles
                </button>
            </div>
        <?php } ?>
    </div>
</section>


<?php include 'footer.php'; ?>