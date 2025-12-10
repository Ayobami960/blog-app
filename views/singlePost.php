<?php
// post set up 
include '../models/post.php';
include '../controllers/user.guard.php';

// comment set up
include '../models/comment.php';

// user and post id for the post
$user = $_SESSION['user'] ?? null;
$post_id = $_GET['post_id'] ?? null;

$post = new PostConfig();
$data = $post->postById($post_id);

$postComment = new commentConfig();
$comments_result = $postComment->getAllComment($post_id);
$comments = $comments_result['status'] ? $comments_result['data'] : [];

if (!$data) {
    header("location: /nextblog/views/notFound.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($data["title"]); ?> - NextBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        .content-wrapper {
            position: relative;
            z-index: 1;
        }

        .hero-section {
            background: linear-gradient(135deg, #15161e 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .author-info {
            color: white;
        }

        .icon {
            background: linear-gradient(45deg, #f093fb 0%, #f5576c 50%, #4facfe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            text-shadow: none;
        }

        .category-badge {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .post-image {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 3px solid white;
            object-fit: cover;
        }

        .content-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            margin-top: -100px;
            background: white;
        }

        .post-title {
            color: #2c3e50;
            font-weight: 800;
            line-height: 1.2;
            font-size: 32px;
            margin-bottom: 25px;
        }

        .post-content {
            line-height: 1.9;
            font-size: 1.15rem;
            color: #34495e;
            text-align: justify;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 25px;
            border-radius: 15px;
            border-left: 4px solid #667eea;
            margin: 20px 0;
        }

        .post-meta {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
        }

        .date-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .back-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
        }

        .commentPost,
        .comment-result {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
        }

        .submit-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            width: 100%;
        }

        .commit-action {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            border-top: 1px solid #e9ecef;
            padding-top: 10px;
        }

        .icon-btn {
            background: #764ba2;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
        }

        @media (max-width: 767px) {

            .display-4,
            .display-5 {
                font-size: 1.8rem;
            }

            .author-info,
            .post-title {
                text-align: center;
            }

            .comment-title span,
            .comment-result p {
                font-size: 14px;
            }

            .hero-section {
                padding: 50px 10px;
                position: relative;
                overflow: hidden;
            }

            .post-title {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="content-wrapper">
                        <div class="mb-4">
                            <a href="/nextblog/views/index.php" class="back-btn">
                                <i class="bi bi-arrow-left-short "></i><span>Back</span>
                            </a>
                        </div>

                        <div class="display-4 mb-20">
                            <span class="badge category-badge fs-6 px-4 py-2 text-end">
                                <i class="fas fa-robot me-2"></i><?php echo htmlspecialchars($data["category_name"]); ?>
                            </span>
                            <h1 class="fw-bold mb-4">
                                <i class="bi bi-person-circle me-2 icon"></i>Author: <?php echo htmlspecialchars($data["fullname"]); ?>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="image-container text-center">
                        <img src="/nextblog/uploads/images/<?php echo htmlspecialchars($data['image_path']); ?>"
                            class="img-fluid post-image w-100"
                            alt="<?php echo htmlspecialchars($data["title"]); ?>"
                            style="max-height: 500px; object-fit: cover;">
                        <div class="image-overlay">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-image me-2"></i>
                                    Featured Image
                                </span>
                                <span class="small">
                                    <i class="fas fa-eye me-1"></i>
                                    Post ID: <?php echo $data["id"]; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card content-card">
                        <div class="card-body p-4">
                            <h2 class="post-title display-5">
                                <?php echo htmlspecialchars($data["title"]); ?>
                            </h2>
                            <div class="post-content">
                                <p><?php echo nl2br(htmlspecialchars($data["content"])); ?></p>
                            </div>

                            <div class="post-meta">
                                <div class="row">
                                    <div>
                                        <i class="bi bi-calendar-event me-2"></i>
                                        <span class="date-badge">
                                            <?php
                                            $date = date_create($data['created_at']);
                                            echo $date->format('d M, Y \a\t H:i:s A');
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="commentPost">
                                <p><?php echo htmlspecialchars($_GET['message'] ?? '') ?></p>
                                <?php if ($user): ?>
                                    <form method="post" action="/nextblog/controllers/comment.php">
                                        <input type="hidden" name="post_id" value="<?php echo $post_id ?>">
                                        <input type="hidden" name="parent_id" value="">
                                        <textarea name="comment" class="form-control mb-3" placeholder="Leave a comment..." rows="5"></textarea>
                                        <button class="submit-btn">Submit</button>
                                    </form>
                                <?php else: ?>
                                    <p class="text-muted">Please <a href="/nextblog/views/login.php">login</a> to leave a comment.</p>
                                <?php endif; ?>
                            </div>

                            <div class="comments-section mt-4">
                                <?php if (empty($comments)): ?>
                                    <p class="mt-3">No comments yet. Be the first to comment!</p>
                                <?php else: ?>
                                    <?php foreach ($comments as $comment): ?>
                                        <div class="comment-result mt-4">
                                            <div class="comment-title mb-2">
                                                <span>
                                                    <i class="bi bi-person-circle me-2"></i>
                                                    <?php echo htmlspecialchars($comment['fullname']); ?>
                                                </span>
                                                <small class="text-muted ms-3">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?php echo date('d M, Y \a\t H:i:s A', strtotime($comment['created_at'])); ?>
                                                </small>
                                            </div>
                                            <p><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                                            <div class="commit-action">
                                                <?php if ($user && $user['id'] == $comment['user_id']): ?>
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#editCommentModal<?php echo $comment['id']; ?>" class="icon-btn">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <!-- Edit Comment Modal -->
                                                    <div class="modal fade" id="editCommentModal<?php echo $comment['id']; ?>" tabindex="-1" aria-labelledby="editCommentModalLabel<?php echo $comment['id']; ?>" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h1 class="modal-title fs-5" id="editCommentModalLabel<?php echo $comment['id']; ?>">Edit Comment</h1>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <form action="/nextblog/controllers/edit-comment.php" method="post">
                                                                    <div class="modal-body">
                                                                        <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                                                        <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                                                                        <textarea class="form-control mb-2" name="new_comment" rows="10"><?php echo htmlspecialchars($comment['comment']); ?></textarea>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>


                                                <?php endif; ?>
                                                <div>
                                                    <form method="post" action="/nextblog/controllers/likeComment.php" style="display:inline;">
                                                        <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                                                        <button class="icon-btn" type="submit">
                                                            <i class="bi bi-hand-thumbs-up icon"></i> 
                                                        </button>
                                                    </form>
                                                    <form method="post" action="/nextblog/controllers/dislikeComment.php" style="display:inline;">
                                                        <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                                                        <button class="icon-btn" type="submit">
                                                            <i class="bi bi-hand-thumbs-down icon"></i> 
                                                        </button>
                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>