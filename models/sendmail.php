<?php
//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;


$dotenv = Dotenv\Dotenv::createImmutable("../");
$dotenv->load();





class MailConfig
{
   private $mail;

   function __construct()
   {
      $this->mail = new PHPMailer(true);  // ✅ Assign to the class property

      // Now $this->mail is usable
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

   public function sendmail($subject, $body, $to_email)
   {
      try {
         $this->mail->addAddress($to_email);
         $this->mail->Subject = $subject;
         $this->mail->Body = $body;


         $this->mail->send();
         return true;
      } catch (Exception $e) {
         return false;
      }
   }
}


// $obj = new MailConfig();

// $subject = "Welcome to PHP Blog";
// $body = "This is the  message body <b>in Blod</b>";
// $to_email = "adetoyedaniel2023@gmail.com";

// $obj->sendmail($subject, $body, $to_email);
