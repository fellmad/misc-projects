<?php
/*
for each pair (firstname, email address) we receive from the form...
    create a list of invalid email addresses;
    for each valid pair...create message body based on a template;
    email each message to each valid email address.

    print each pair...end whether it was sent successfully.
*/

// placeholder and messages for validation:
define("EMPTY_ENTRY", "EMPTY_ENTRY");
define("NO_FIRST_NAME", "no first name");
define("NO_EMAIL", "no email address");
define("INVALID_EMAIL", "invalid email address");

// load the msg template 1-time:
$message_template = file_get_contents('birthday_invitation_template.txt');

function create_message_from_template($firstname) {
    global $message_template;
    $message = str_ireplace('##FIRSTNAME##', $firstname, $message_template);
    return $message;
}

// return an error string if any error. if all validations pass, return null.
function validate_invitee($firstname, $email) {
    global $error_count;
    $firstname = trim($firstname);
    $email = trim($email);
    if (!$firstname && !$email) {
        return EMPTY_ENTRY;
    }
    if ($firstname && !$email) {
        $error_count++;
        return NO_EMAIL;
    }
    if (!$firstname && $email) {
        $error_count++;
        return NO_FIRST_NAME;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_count++;
        return INVALID_EMAIL;
    }
}

$firstnames = $_REQUEST['firstname'];
$emails = $_REQUEST['emailaddress'];
$errormessages = array(); // one for each invitee
$sent_count = 0;
$error_count = 0;

// iterate through all the invitees. validate and send messages.
foreach ($firstnames as $index => $firstname) {
    global $errormessages;
    global $sent_count;
    $errormessages[$index] = validate_invitee($firstname, $emails[$index]);
    if (!$errormessages[$index]) {
        $message_body = create_message_from_template($firstname);
        $to = $emails[$index];
        $from = "fellmad@gmail.com";
        $subject = "Birthday party for Dwight!";
        mail($to, $subject, $message_body, "From: $from");
        $sent_count++;
    }
}

if ($error_count) {
    global $errormessages;
    global $emails;
    echo 'we had some trouble with these...: ' . '<br /><br />';
    foreach ($firstnames as $index => $firstname) {
        // confirm 'problem invitations':
        if ($errormessages[$index]) {
            switch ($errormessages[$index]) {
                case EMPTY_ENTRY:
                    break; // ok...skip
                case NO_FIRST_NAME:
                    echo '&nbsp;&nbsp;' . NO_FIRST_NAME . ': ' . $emails[$index] . '<br />';
                    break;
                case NO_EMAIL:
                    echo '&nbsp;&nbsp;' . NO_EMAIL . ': ' . $firstname . '<br />';
                    break;
                case INVALID_EMAIL:
                    echo '&nbsp;&nbsp;' . INVALID_EMAIL . ': ' . $emails[$index] . '<br />';
                    break;
            }
        }
    }
}

if ($sent_count) {
    // confirm 'sent':
    global $errormessages;
    global $emails;
    echo '<br /><br />';
    echo 'we sent invitations to: ' . '<br /><br />';
    foreach ($firstnames as $index => $firstname) {
        if (!$errormessages[$index]) {
            echo '&nbsp;&nbsp;' . $firstname . '&nbsp;&nbsp;' . $emails[$index] . '<br />';
        }
    }
}
?>
