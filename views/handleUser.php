<?php
    include '../controllers/user.guard.php';
    include '../models/post.php';
    $post = new PostConfig();
    $all_Users = $post->allUser()


?>

<?php include 'header.php' ?>

        <section class="container my-3" style="min-height: 80dvh;">
            <p><?php echo $_GET['message']??'' ?></p>
            <h4>Available posts</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">email</th>
                        <th scope="col">Timestamp</th>                        
                    </tr>
                </thead>
                
                <tbody>
                <?php if($all_Users) {?>
                    <?php foreach($all_Users as $index => $post) {?>
                        <tr>
                            <th scope="row"><?php echo $index + 1 ?></th>
                            <td><?php echo $post['fullname'] ?></td>
    
                            <td><?php echo $post['email'] ?></td>

                            <td>
                                <?php if($post['is_active']==1) { ?>
                                    <a href="../controllers/handleStatusUser.php/?user_id=<?php echo $post['id'] ?>" class="btn btn-sm btn-danger">Disapprove</a>
                                <?php } else { ?>
                                    <a href="../controllers/handleStatusUser.php/?user_id=<?php echo $post['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else {?>
                    <tr>
                        <th class="border-0">No available post</th>
                    </tr>
                <?php } ?>
                
                </tbody>
            </table>
        </section>


<?php include 'footer.php' ?>

