<?php
  include '../models/comment.php';
  session_start();

  $user_id = $_SESSION['user']['id'];
  $commentPost = new commentConfig();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = htmlspecialchars(($_POST['comment']));
    $post_id = $_POST['post_id'];

    if ($comment === '') {
        header("location: ../views/singlePost.php?message=Please fill in all fields&post_id=$post_id");
        exit;
    }

  
    $result = $commentPost->addComment($comment, $user_id, $post_id);
    $message = $result['message'];
    header("location: ../views/singlePost.php?message=$message&post_id=$post_id");
    exit;
}



?>







