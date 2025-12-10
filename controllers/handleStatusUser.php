
<?php 
include "../models/post.php";
$post = new PostConfig();

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $result = $post->handleStatusUser($user_id); // ✅ fix this line
    $message = $result['message'];
    header("Location: /nextblog/views/handleUser.php?message=" . urlencode($message));
    exit;
}
?>
