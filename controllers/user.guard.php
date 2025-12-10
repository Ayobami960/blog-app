<?php
session_start();

if(!$_SESSION['user']){
   session_destroy();
   header("location: /nextblog/views/login.php");
   exit;
}


if (!$_SESSION['user']['is_active']) {
   session_destroy();
   header("location: /nextblog/views/login.php?message=Account as been suspended. kindly contact support@myblog.com");
   exit;
} else {
   return;
}
