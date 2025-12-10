<?php
session_start();
require_once '../models/comment.php';

$commentModel = new commentConfig();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = isset($_POST['comment_id']) ? (int)$_POST['comment_id'] : 0;
    $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    $user_id = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;

    if ($comment_id <= 0 || $post_id <= 0 || $user_id <= 0) {
        header("Location: ../views/singlePost.php?post_id=$post_id&message=Invalid input");
        exit;
    }

    $result = $commentModel->dislikeComment($comment_id, $user_id);
    $msg = $result['status'] ? "Comment disliked successfully" : $result['message'];
    header("Location: ../views/singlePost.php?post_id=$post_id&message=" . urlencode($msg));
    exit;
}