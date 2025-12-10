<?php
require_once 'config.php';

class commentConfig extends DBconfig
{

    private $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = $this->getConn();
    }


    // Add a comment as user
    public function addComment($comment, $user_id, $post_id)
    {
        try {
            $sql = "INSERT INTO comment_table (comment, user_id, post_id) VALUES(?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('sii', $comment, $user_id, $post_id);
            $stmt->execute();
            $stmt->close();

            return [
                "status" => true,
                "message" => "Comment created successfully"
            ];
        } catch (Exception $e) {
            return [
                "status" => false,
                "message" => $e->getMessage()
            ];
        }
    }

  



    // Get all comments for a post funtion 
  public function getAllComment($post_id)
    {
        try {
            $sql = "SELECT c.*, u.fullname 
                    FROM comment_table c 
                    INNER JOIN user_table u ON c.user_id = u.id 
                    WHERE c.post_id = ? 
                    ORDER BY c.created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $post_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $comments = [];
            
            while ($row = $result->fetch_assoc()) {
                $comments[] = $row;
            }
            
            $stmt->close();
            
            return [
                "status" => true,
                "data" => $comments,
                "message" => "Comments retrieved successfully"
            ];
        } catch (Exception $e) {
            return [
                "status" => false,
                "message" => $e->getMessage()
            ];
        }

    }


    // editpost function
     // Edit a comment
    public function editComment($comment_id, $user_id, $comment)
    {
        try {
            // Verify user owns the comment
            $sql = "SELECT user_id FROM comment_table WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $comment_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $comment_data = $result->fetch_assoc();
            
            if (!$comment_data || $comment_data['user_id'] != $user_id) {
                return [
                    "status" => false,
                    "message" => "Unauthorized to edit this comment"
                ];
            }

            $sql = "UPDATE comment_table SET comment = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('si', $comment, $comment_id);
            $stmt->execute();
            $stmt->close();

            return [
                "status" => true,
                "message" => "Comment updated successfully"
            ];
        } catch (Exception $e) {
            return [
                "status" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    // Like a comment
    public function likeComment($comment_id, $user_id)
    {
        try {
            // Check if user already liked the comment
            $sql = "SELECT * FROM comment_likes WHERE comment_id = ? AND user_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ii', $comment_id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                return [
                    "status" => false,
                    "message" => "You have already liked this comment"
                ];
            }

            // Add like
            $sql = "INSERT INTO comment_likes (comment_id, user_id) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ii', $comment_id, $user_id);
            $stmt->execute();
            $stmt->close();

            // Update like count
            $sql = "UPDATE comment_table SET likes = likes + 1 WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $comment_id);
            $stmt->execute();
            $stmt->close();

            return [
                "status" => true,
                "message" => "Comment liked successfully"
            ];
        } catch (Exception $e) {
            return [
                "status" => false,
                "message" => $e->getMessage()
            ];
        }
    }



    // like comment

    // dislike comment
    // Dislike a comment
    public function dislikeComment($comment_id, $user_id)
    {
        try {
            // Check if user already disliked the comment
            $sql = "SELECT * FROM comment_dislikes WHERE comment_id = ? AND user_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ii', $comment_id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                return [
                    "status" => false,
                    "message" => "You have already disliked this comment"
                ];
            }

            // Add dislike
            $sql = "INSERT INTO comment_dislikes (comment_id, user_id) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ii', $comment_id, $user_id);
            $stmt->execute();
            $stmt->close();

            // Update dislike count
            $sql = "UPDATE comment_table SET dislikes = dislikes + 1 WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $comment_id);
            $stmt->execute();
            $stmt->close();

            return [
                "status" => true,
                "message" => "Comment disliked successfully"
            ];
        } catch (Exception $e) {
            return [
                "status" => false,
                "message" => $e->getMessage()
            ];
        }
    }



  

  
  


    
}
?>