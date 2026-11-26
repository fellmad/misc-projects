<?php

if (!($_GET['name'] &&
        $_GET['email'] &&
        $_GET['whoami'] &&
        $_GET['subject'] &&
        $_GET['message'])) {

    #with the header() function, no output can come before it.
    #echo "Please make sure you've filled in all required information.";

    $query_string = $_SERVER['QUERY_STRING'];
    $this_script_name = $_SERVER['SCRIPT_NAME'];
    $path_parts = pathinfo($this_script_name);
    $this_script_path = $path_parts['dirname'];
    $url = "http://" . $_SERVER['HTTP_HOST'] . $this_script_path . "/contact_form.php?" . $query_string;

    header("Location: " . $url);
    exit();
}

extract($_GET, EXTR_PREFIX_SAME, "get");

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



<?php

//if (!($_POST['name'] &&
//        $_POST['email'] &&
//        $_POST['whoami'] &&
//        $_POST['subject'] &&
//        $_POST['message'])) {
//
//    #with the header() function, no output can come before it.
//    #echo "Please make sure you've filled in all required information.";
//
//    // dlf: calculate the calling HTML form: 'contact.html'...with the same
//    // path as this file.
//    $this_script_name = $_SERVER['SCRIPT_NAME'];
//    $path_parts = pathinfo($this_script_name);
//    $this_script_path = $path_parts['dirname'];
//    $url = "http://" . $_SERVER['HTTP_HOST'] . $this_script_path . "/contact.html";
//    header("Location: " . $url);
//    exit();
//}
//
//extract($_POST, EXTR_PREFIX_SAME, "post");
//
//echo "<h3>Thank you!</h3>";
//echo "Here is a copy of your request:<br/><br/>";
//echo "Name: " . $name . "<br/>";
//echo "Email: " . $email . "<br/>";
//echo "Type of Request: " . $whoami . "<br/>";
//echo "Subject: " . $subject . "<br/>";
//echo "Message: " . $message . "<br/>";
//echo "How you heard about us: " . $found . "<br/>";
//echo "Update you about our products: " . $update1 . "<br/>";
//echo "Update you about partners' products: " . $update2 . "<br/>";
//
//// 'nested variable names' example:
//print("<br />");
//for ($i = 1; $i <= 2; $i++) {
//    $element_name = "update" . $i;
//    echo $element_name . ": ";
//    echo $$element_name;
//    echo "<br/>";
//}
//
//echo "<br/>";
//echo "You are currently working on " . $_SERVER['HTTP_USER_AGENT'];
//echo "<br/>The IP address of the computer you're working on is " . $_SERVER['REMOTE_ADDR'];
?>
