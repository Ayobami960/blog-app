
# Creating user_table
CREATE TABLE  user_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(50),
    email VARCHAR(50),
    `password` VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE  category_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    description TEXT,
    created_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES user_table(id) ON DELETE CASCADE
);

CREATE TABLE  blog_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(50),
    content TEXT,
    image_path VARCHAR(100),
    author INT,
    category INT,
    FOREIGN KEY (author) REFERENCES user_table(id) ON DELETE CASCADE,
    FOREIGN KEY (category) REFERENCES category_table(id) ON DELETE CASCADE
);

CREATE TABLE comment_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    post_id INT ,
    comment TEXT,
    parent_id INT ,
    likes INT DEFAULT 0,
    dislikes INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES user_table(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES blog_table(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comment_table(id) ON DELETE CASCADE
);



ALTER TABLE user_table CHANGE email VARCHER(255) UNIQUE;
 SELECT * FROM `category_table` as c
left JOIN user_table as u ON c.created_by = u.id;

ALTER TABLE blog_table ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP

adding admin to the user_table 
ALTER TABLE user_table ADD COLUMN is_admin BOOL DEFAULT false



i want to left john the fullname form the user_table and category from the catogory_table
SELECT b. *, u.fullname, c.name FROM blog_table AS b
LEFT JOIN user_table AS u ON u.id = b.author
LEFT JOIN category_table As c ON c.id = b.author




To at approved to the blog_table column
ALTER TABLE blog_table ADD COLUMN approved BOOL DEFAULT FALSE

remove query from the column
ALTER TABLE user_table DROP COLUMN approved;

left join the user name of the author then left join the category name of the category
SELECT * `blog_table` as b
LEFT JOIN user_table as u ON u.id = b.author
LEFT JOIN category_table as c ON c.id = b.category

SELECT b.*, u.fullname, c.name as category_name FROM `blog_table` as b
LEFT JOIN user_table as u ON u.id = b.author
LEFT JOIN category_table as c ON c.id = b.category



UPDATE blog_table set approved =
CASE
  WHEN approved = 0 THEN 1 ELSE 0
END
WHERE id = 1



counting number of each blog  category 
SELECT b.category , count(*) as total FROM blog_table as blog_table 
GROUP BY b.category;

see all each category count 
SELECT b.category , count(*) as total FROM blog_table as blog_table 
LEFT JOIN category_table as c ON b.category = c.id
GROUP BY b.category;


the name of the author that created the blog
SELECT a.author , count(*) as total FROM blog_table as b 
GROUP BY b.author;


checking the total blog that the user and created
SELECT

(Recommended) Add updated_at column to your comment_table
Run this SQL command in your database:

ALTER TABLE comment_table ADD COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;



Make sure the comment_likes table exists

### Add column token
ALTER TABLE user_table ADD COLUMN token varchar(100) UNIQUE DEFAULT NULL




Make sure the comment_dislikes table exists

CREATE TABLE IF NOT EXISTS comment_dislikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(comment_id, user_id)
);

CREATE TABLE IF NOT EXISTS comment_likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment_id INT NOT NULL,
    user_id INT NOT NULL,
    UNIQUE(comment_id, user_id)
);

CREATE TABLE IF NOT EXISTS comment_dislikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment_id INT NOT NULL,
    user_id INT NOT NULL,
    UNIQUE(comment_id, user_id)
);


email
sms
map
error;

if the person have like the post he should remove or if the person have like the post he should remove.



if the id for user is admin then return message that can disable admin user.




SMTP
TCP
TLS





blog text
1. Title: The Future of AI in Daily Life
Content: Artificial Intelligence is reshaping how we work, learn, and live. From voice assistants to smart home systems, AI is becoming more integrated into our daily routines. In the coming years, expect even more personalized and predictive technology experiences.
Image Path: images/ai-future.jpg
Category: Technology

2. Title: 10 Budget-Friendly Travel Destinations
Content: Travel doesn’t have to be expensive. Explore these ten destinations where your money goes further—from Bali to Budapest. Get tips on cheap accommodations, local eats, and transportation.
Image Path: images/budget-travel.jpg
Category: Travel

3. Title: How to Build a Morning Routine That Sticks
Content: The key to a productive day lies in how you start it. Learn how to build a morning routine that energizes your mind and body. We cover habit stacking, time blocking, and staying consistent.
Image Path: images/morning-routine.jpg
Category: Lifestyle

4. Title: 5 Simple Recipes for Busy Weeknights
Content: Don't stress over dinner. These five quick and healthy recipes can be prepared in under 30 minutes and require minimal ingredients.
Image Path: images/quick-recipes.jpg
Category: Food

5. Title: The Power of Mindfulness in Reducing Stress
Content: Mindfulness is more than meditation. It’s about staying present in your thoughts and actions. Learn how to apply it to reduce anxiety and boost focus.
Image Path: images/mindfulness.jpg
Category: Health

6. Title: What is Web 3.0 and Why It Matters
Content: Web 3.0 is the next phase of the internet, where decentralization and user ownership are the norms. Understand blockchain, dApps, and how it all ties together.
Image Path: images/web3.jpg
Category: Technology

7. Title: Top 7 Tools for Remote Workers
Content: Whether you're freelancing or working from home, these tools will help you stay productive and organized—Trello, Zoom, Slack, and more.
Image Path: images/remote-tools.jpg
Category: Business

8. Title: Exploring the History of African Art
Content: African art has deep roots in storytelling and tradition. Discover how different cultures have used masks, sculptures, and fabrics to express history and identity.
Image Path: images/african-art.jpg
Category: Culture

9. Title: How to Save for Your First Home
Content: Saving for a home is challenging but doable. Learn how to budget, cut expenses, and choose the right savings plan or investment account.
Image Path: images/home-savings.jpg
Category: Finance

10. Title: The Best Exercises for Beginners
Content: If you're just starting out, keep it simple. Walking, bodyweight workouts, and light resistance training can set the foundation for fitness success.
Image Path: images/beginner-fitness.jpg
Category: Health








Few weeks on this project:  My PHP Blog Platform – NextBlog 🧑‍💻

Over the past few weeks, I’ve been working on a blog system using pure PHP and MySQL — no frameworks, just core logic.



🛠️ What I Built:

1, A responsive blog with user authentication

2, Users can comment on posts

3, Like/Dislike system for comments (one vote per user)

4, Edit your own comments

5, Admin can post blog articles with images

6, Built using PHP OOP, MySQLi, and Bootstrap



What I Learned:-

1, Structuring PHP code using OOP

2, Managing likes/dislikes with relational DB logic

3, Handling session-based user roles securely

4, Designing responsive UI with Bootstrap

5, Building a clean MVC-style folder structure manually

<details>


<?php
class DBconfig
{
  private $host = 'localhost';
  private $user = 'rootdatabase';
  private $password = 'Kenny@da.&123';
  private $database = 'telecom_db';

  protected $conn;


  function __construct()
  {
    $this->conn = new mysqli($this->host, $this->user, $this->password, $this->database);
    if ($this->conn->connect_error) {
      die('Conntection falied' . $this->conn->connect_error);
    }
  }

  function getConn()
  {
    return $this->conn;
  }
}

<?php
//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../vendor/autoload.php';
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;


$dotenv = Dotenv\Dotenv::createImmutable("../");
$dotenv->load();


$mail = new PHPMailer(true);

try {
   // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
   $mail->isSMTP();
   $mail->Host = 'smtp.gmail.com'; 
   $mail->SMTPAuth = true;
   $mail->Username = $_ENV['EMAIL_USER'];
   $mail->Password = $_ENV['EMAIL_PASS'];
   $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
   $mail->Port     = 465;


   // sender and Recipient
   $mail->setFrom('adetoyedaniel2020@gmail.com', 'PHP Blog');
   $mail->addAddress('adetoyedaniel2023@gmail.com');


   //content
   $mail->isHTML(true);
   $mail->Subject = 'Welcome to PHP Blog';
   $mail->Body    = 'This is the HTML message body <b>in bold!</b>';


   // send mail
   $mail->send();
   echo 'Email sent';


} catch (Exception $e) {
   echo 'Message could not be sent. Mailer Error', $mail->ErrorInfo;
}

</details>


<details>
<?php
//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../vendor/autoload.php';
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;


$dotenv = Dotenv\Dotenv::createImmutable("../");
$dotenv->load();


$mail = new PHPMailer(true);


class MailConfig{
   private $mail;

   function __construct(){
   $this->mail->isSMTP();
   $this->mail->Host = 'smtp.gmail.com'; 
   $this->mail->SMTPAuth = true;
   $this->mail->Username = $_ENV['EMAIL_USER'];
   $this->mail->Password = $_ENV['EMAIL_PASS'];
   $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
   $this->mail->Port     = 465;
   $this->mail->setFrom('adetoyedaniel2020@gmail.com', 'PHP Blog');
   $this->mail->isHTML(true);
   }

   public function sendmail($content){
      $subject = $content['subject'];
      $body = $content['body'];
      $to_email = $content['to_email'];

      try{
         $this->mail->addAddress($to_email);
         $this->mail->Subject($subject);
         $this->mail->Body($body);

         $this->mail->send();
         return true;


      } catch (Exception $e){
         return false;
      }
   }
}


$obj = new MailConfig();

$subject = "Welcome to PHP Blog";
$body = "This is the  message body <b>in Blod</b>";
$to_email = "adetoyedaniel2023@gmial.com";

$obj->sendmail($subject, $body, $to_email);
</details>