<?php

extract($_POST, EXTR_PREFIX_SAME, "post");

echo "<h3>Thank you!</h3>";
echo "Here is a copy of your request:<br/><br/>";

echo "Name: " . $name . "<br/>";
echo "Email: " . $email . "<br/>";
echo "Type of Request: " . $whoami . "<br/>";
echo "Subject: " . $subject . "<br/>";
echo "Message: " . $message . "<br/>";
echo "How you heard about us: " . $found . "<br/>";
echo "Update you about our products: " . $update1 . "<br/>";
echo "Update you about partners' products: " . $update2 . "<br/>";

// 'nested variable names' example:
print("<br />");
for ($i = 1; $i <= 2; $i++) {
    $element_name = "update" . $i;
    echo $element_name . ": ";
    echo $$element_name;
    echo "<br/>";
}

echo "You are currently working on " . $_SERVER['HTTP_USER_AGENT'];
echo "<br/>The IP address of the computer you're working on is " . $_SERVER['REMOTE_ADDR'];

?>
