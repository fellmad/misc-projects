<?php

if (!($_GET['name'] && $_GET['email'] && $_GET['whoami'] && $_GET['subject'] && $_GET['message'])) {
    #with the header() function, no output can come before it.
    $query_string = $_SERVER['QUERY_STRING'];
    #add a flag called "error" to tell contact_form.php that something needs fixed

    $this_script_name = $_SERVER['SCRIPT_NAME'];
    $path_parts = pathinfo($this_script_name);
    $this_script_path = $path_parts['dirname'];
    $url = "http://" . $_SERVER['HTTP_HOST'] . $this_script_path . "/contact_form.php?" . $query_string . "&error=1";

    header("Location: " . $url);
    exit();  //stop the rest of the program from happening
}

extract($_GET, EXTR_PREFIX_SAME, "get");

$email_message = "Name: " . $name . "
	Email: " . $email . "
	Type of Request: " . $whoami . "
	Subject: " . $subject . "
	Message: " . $message . "
	How you heard about us: " . $found . "
	User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "
	IP Address: " . $_SERVER['REMOTE_ADDR'];

$to = "support@acmeinc.com";  //for testing purposes, this should be YOUR email address.
$from = $_GET['email'];
$email_subject = $_GET['subject'];

mail($to, $email_subject, $email_message, "From: " . $from);

echo "<h3>Thank you!</h3>";
echo "Here is a copy of your request:<br/><br/>";
echo "Name: " . $name . "<br/>";
echo "Email: " . $email . "<br/>";
echo "Type of Request: " . $whoami . "<br/>";
echo "Subject: " . $subject . "<br/>";
echo "Message: " . $message . "<br/>";
echo "How you heard about us: " . $found . "<br/>";

for ($i = 1; $i <= 2; $i++) {
    $element_name = "update" . $i;
    echo $element_name . ": ";
    echo $$element_name;
    echo "<br/>";
}

echo "You are currently working on " . $_SERVER['HTTP_USER_AGENT'];
echo "<br/>The IP address of the computer you're working on is " . $_SERVER['REMOTE_ADDR'];
?>
