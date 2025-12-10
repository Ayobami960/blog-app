<?php
require_once '../models/comment.php';
require_once 'user.guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_id'])) {
    $comment_id = intval($_POST['comment_id']);
    $user_id = $_SESSION['user']['id'];

    $comment = new commentConfig();
    $response = $comment->likeComment($comment_id, $user_id);

    header("Location: ../views/singlePost.php?post_id=" . $_GET['post_id'] . "&message=" . urlencode($response['message']));
    exit;
}
