<?php
if(isset($_POST['email'])) {
 
    // EDIT THE 2 LINES BELOW AS REQUIRED
    $email_to = "saurabhej919@gmail.com";
//$email_to = "ashishsonip25@gmail.com";
    $email_subject = "Enquiry from website";
 
    function died($error) {
        // your error code can go here
        echo "We are very sorry, but there were error(s) found with the form you submitted. ";
        echo "These errors appear below.<br /><br />";
        echo $error."<br /><br />";
        echo "Please go back and fix these errors.<br /><br />";
        die();
    }
 
 
    // validation expected data exists
    if(!isset($_POST['first_name']) ||
        !isset($_POST['last_name']) ||
        !isset($_POST['email']) ||
        !isset($_POST['telephone']) ||
        !isset($_POST['sdate']) ||
        !isset($_POST['edate']) ||
        !isset($_POST['comments'])) {
        died('We are sorry, but there appears to be a problem with the form you submitted.');       
    }
 
     
 
    $first_name = $_POST['first_name']; // required
    $last_name = $_POST['last_name']; // required
    $email_from = $_POST['email']; // required
    $telephone = $_POST['telephone']; // not required
    $sdate = $_POST['sdate']; // required
    $edate = $_POST['edate']; // required
    $comments = $_POST['comments']; // required
 
    $error_message = "";
    $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';
 
  if(!preg_match($email_exp,$email_from)) {
    $error_message .= 'The Email Address you entered does not appear to be valid.<br />';
  }
 
    $string_exp = "/^[A-Za-z .'-]+$/";
 
  if(!preg_match($string_exp,$first_name)) {
    $error_message .= 'The First Name you entered does not appear to be valid.<br />';
  }
 
  if(!preg_match($string_exp,$last_name)) {
    $error_message .= 'The Last Name you entered does not appear to be valid.<br />';
  }
 
  if(strlen($comments) < 2) {
    $error_message .= 'The Comments you entered do not appear to be valid.<br />';
  }
 
  if(strlen($error_message) > 0) {
    died($error_message);
  }
 
    $email_message = "Form details below.\n\n";
 
     
    function clean_string($string) {
      $bad = array("content-type","bcc:","to:","cc:","href");
      return str_replace($bad,"",$string);
    }
 
     
 
    $email_message .= "First Name: ".clean_string($first_name)."\n";
    $email_message .= "Last Name: ".clean_string($last_name)."\n";
    $email_message .= "Email: ".clean_string($email_from)."\n";
    $email_message .= "Telephone: ".clean_string($telephone)."\n";
    $email_message .= "Start Date: ".clean_string($sdate)."\n";
    $email_message .= "End Date: ".clean_string($edate)."\n";
    $email_message .= "Comments: ".clean_string($comments)."\n";
 
// create email headers
/*$headers = 'From: '.$email_from."\r\n".
'Reply-To: '.$email_from."\r\n" .
'X-Mailer: PHP/' . phpversion();
*/

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: '.$email_from.'' . "\r\n";

mail($email_to, $email_subject, $email_message, $headers)

?>
<?php include_once 'include/header.php'; ?>
 
<div id="smail">
	<div>
        <h1>Thank You For Contacting Us!</h1>
        <p>We have received your query & will be contacting you shortly to follow-up.<br />
           If you would like to speak to us immediately feel free to call us.</p>
        <div id="tel">
            <p><a href="tel:+91-808-031-0000">+91 808-031-0000</a></p>
        </div>
        <h2 style="display: none;">FOLLOW US!</h2>
        <ul style="display: none;">
            <li style="float:left;">
                <a href="#" target="_blank"><span id="so1"></span></a>
            </li>
            <li style="float:right;">
                <a href="#" target="_blank"><span id="so2"></span></a>
            </li>
        </ul>
	</div>        
</div>
<?php include_once 'include/footer.php'; ?> 
<?php
 
}
?>