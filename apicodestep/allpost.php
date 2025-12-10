<?php
include '../models/post.php';

$post = new PostConfig();
$data = $post->PostByLimit();


if ($_SERVER['REQUEST_METHOD'] == 'GET'){
    http_response_code(200);

    
    echo json_encode($data);
}else {
    http_response_code( 405);
    echo json_encode([
        "message" => "Method not Allowed"
    ]);
}
?>
