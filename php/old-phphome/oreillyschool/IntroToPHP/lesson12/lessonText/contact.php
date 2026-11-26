<?php
function send_mailmessage_from_file($data_array, $template_filename, $deadline_str) {
    #get template contents, and replace variables with data
    $email_message = file_get_contents($template_filename);
    $email_message = str_replace("#DEADLINE#", $deadline_str, $email_message);
    $email_message = str_replace("#WHOAMI#", $data_array['whoami'], $email_message);
    $email_message = str_replace("#DATE#", date("F d, Y h:i a"), $email_message);
    $email_message = str_replace("#NAME#", $data_array['name'], $email_message);
    $email_message = str_replace("#EMAIL#", $data_array['email'], $email_message);
    $email_message = str_replace("#IP#", $_SERVER['REMOTE_ADDR'], $email_message);
    $email_message = str_replace("#AGENT#", $_SERVER['HTTP_USER_AGENT'], $email_message);
    $email_message = str_replace("#SUBJECT#", $data_array['subject'], $email_message);
    $email_message = str_replace("#MESSAGE#", $data_array['message'], $email_message);
    $email_message = str_replace("#FOUND#", $data_array['found'], $email_message);

    #include whether or not to contact the customer with offers in the future
    $contact = "";
    if (isset($data_array['update1'])) {
        $contact = $contact . " Please email updates about your products.<br/>";
    }
    if (isset($data_array['update2'])) {
        $contact = $contact . " Please email updates about products from third-party partners.<br/>";
    }
    $email_message = str_replace("#CONTACT#", $contact, $email_message);
    $to = "support@acmeinc.com"; //for testing purposes, this should be YOUR email address.
    $from = $data_array['email'];
    $email_subject = "CONTACT #" . time() . ": " . $data_array['subject'];
    mail($to, $email_subject, $email_message, "From: " . $from);
}

#Remember, if you place any output before a header() call, you'll get an error.
#We used the superglobal $_GET here instead of the register globals, for safety
if (!($_GET['name'] && $_GET['email'] && $_GET['whoami'] && $_GET['subject'] && $_GET['message'])) {
    // with the header() function, no output can come before it.

    // add a flag called "error" to tell contact_form.php that something needs fixed
    $query_string = $_SERVER['QUERY_STRING'];
    $url = "http://" . $_SERVER['HTTP_HOST'] . "/contact_form.php?" . $query_string . "&error=1";

    // dlf fix:
    $url = dirname($_SERVER['HTTP_REFERER']) . "/contact_form.php?" . $query_string . "&error=1";

    header("Location: " . $url);
    exit(); //stop the rest of the program from happening
}

extract($_GET, EXTR_PREFIX_SAME, "get");
// construct email message. we want a deadline 2 days after the message date.
$deadline_array = getdate();
$deadline_day = $deadline_array['mday'] + 2;

$deadline_stamp = mktime($deadline_array['hours'],
    $deadline_array['minutes'],
    $deadline_array['seconds'],
    $deadline_array['mon'],
    $deadline_day,
    $deadline_array['year']);
$deadline_str = date("F d, Y", $deadline_stamp);

$email_message = "Message Date: " . date("F d, Y h:i a") . "
	Please reply by: " . $deadline_str . "
	Name: " . $name . "
	Email: " . $email . "
	Type of Request: " . $whoami . "
	Subject: " . $subject . "
	Message: " . $message . "
	How you heard about us: " . $found . "
	User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "
	IP Address: " . $_SERVER['REMOTE_ADDR'];

// construct the email headers
$to = "support@acmeinc.com"; //for testing purposes, this should be YOUR email address.
$from = $_GET['email'];
$email_subject = "CONTACT #" . time() . ": " . $_GET['subject'];

// dlf:
$message_filename = dirname($_SERVER['HTTP_REFERER']) . "/email_template.txt";
send_mailmessage_from_file($_GET, $message_filename, $deadline_str); //dlf

include("./template_top.inc");

echo "<h3>Thank you!</h3>";
echo "We'll get back to you by " . $deadline_str . ".<br>";
echo "Here is a copy of your request:<br><br>";
echo "CONTACT #" . time() . ":<br>";
echo "Message Date: " . date("F d, Y h:i a") . "<br>";
echo "Name: " . $name . "<br>";
echo "Email: " . $email . "<br>";
echo "Type of Request: " . $whoami . "<br>";
echo "Subject: " . $subject . "<br />";
echo "Message: " . $message . "<br />";
echo "How you heard about us: " . $found . "<br />";

for ($i = 1; $i <= 2; $i++) {
    $element_name = "update" . $i;
    echo $element_name . ": ";
    echo $$element_name;
    echo "<br>";
}

echo "You are currently working on " . $_SERVER['HTTP_USER_AGENT'];
echo "<br>The IP address of the computer you're working on is " . $_SERVER['REMOTE_ADDR'];

include("./template_bottom.inc");

?>
