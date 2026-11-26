<?php

////////////////////////////////////////////////////////////////////////////////
// function validate_form()
// 
// contains all the busness logic for the user submission form.
// examine each input field. populate an array with error messages.
// if there are not errors, the $errors array will be empty.
////////////////////////////////////////////////////////////////////////////////
function validate_form() {
    $errors = array();

    // first name:
    $first_name = trim($_POST['first_name']);
    if (!strlen($first_name)) {
        $errors[] = 'first name is required';
    }

    // last name:
    $last_name = trim($_POST['last_name']);
    if (!strlen($last_name)) {
        $errors[] = 'last name is required';
    }

    // email address:
    $email_address = trim($_POST['email_address']);
    if (!strlen($email_address)) {
        $errors[] = 'your email address is required';
    } else {
        // filter_var is a built-in PHP function:
        if (!filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'your email address is invalid. please re-enter.';
        }
    }

    return $errors;
}

?>
