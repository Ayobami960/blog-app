<?php
session_start();
require_once '../models/comment.php';

$user_id = $_SESSION['user']['id'] ?? 0;
$commentModel = new commentConfig();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = (int)($_POST['comment_id'] ?? 0);
    $post_id = (int)($_POST['post_id'] ?? 0);
    $new_comment = trim(htmlspecialchars($_POST['new_comment'] ?? ''));

    if ($comment_id == 0 || $post_id == 0 || $user_id == 0 || $new_comment == '') {
        header("location: ../views/singlePost.php?post_id=$post_id&message=Please fill in all fields");
        exit;
    }

    $result = $commentModel->editComment($comment_id, $user_id, $new_comment);
    $message = $result['message'];

    if ($result['status']) {
        header("location: ../views/singlePost.php?post_id=$post_id&message=$message");
    } else {
        header("location: ../views/singlePost.php?post_id=$post_id&message=$message");
    }
    exit;
}
?>