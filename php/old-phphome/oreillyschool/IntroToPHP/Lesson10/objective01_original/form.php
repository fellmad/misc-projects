<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif">
        <?php
        // Load the form element helper functions. See page 106 of our text,
        // 'learning php 5'
        require 'formhelpers.php';

        // keep all the validation rules in this file:
        require 'validation.php';

        if ($_POST['_submit_check']) {
            $form_errors = validate_form();
            if ($form_errors) {
                show_form($form_errors);
            } else {
                // The submitted data is valid, so process it
                process_form();
            }
        } else {
            // The form wasn't submitted, so display
            show_form();
        }

        function show_form($errors = '') {
            if ($errors) {
                print 'You need to correct the following errors: <ul><li>';
                print implode('</li><li>', $errors);
                print '</li></ul>';
            }

            print '<form method="post" action="' . $_SERVER['PHP_SELF'] . '">';

            print('first name:&nbsp;');
            input_text('first_name', $_POST);
            print '<br/>';

            print('last name:&nbsp;');
            input_text('last_name', $_POST);
            print '<br/>';

            print('email address:&nbsp;');
            input_text('email_address', $_POST);
            print '<br/>';

            // the submit button
            input_submit('submit', 'submit this form');

            // the hidden _submit_check variable
            print '<input type="hidden" name="_submit_check" value="1"/>';

            print '</form>';
        }

        function generate_random_password() {
            $password = str_shuffle("AEUBCX2345");
            return $password;
        }

        function create_message_body() {

            $message = "We received a request from this IP address: ";
            $message .= $_SERVER['REMOTE_ADDR'];
            $message .= "." . "\n\n";

            $message .= "With this web browser: ";
            $message .= $_SERVER['HTTP_USER_AGENT'];
            $message .= "." . "\n\n";

            $message .= "Use this randomly generated password. You can change it later: ";
            $message .= generate_random_password();
            $message .= "." . "\n\n";

            return $message;
        }

        ////////////////////////////////////////////////////////////////////////
        // form has been submitted and passed ALL VALIDATION RULES.
        //
        // construct an email message and send the email message to the email
        // address supplied in the form.
        ////////////////////////////////////////////////////////////////////////
        function process_form() {
            $email_address = $_POST['email_address'];
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];

            $subject = "Logon instructions for " . $first_name . " " . $last_name;
            $message = create_message_body();

            print("Thank you. We have sent an email message to: ");
            print($email_address . '.');
            print("<br />");
            print("Please read your email for further instructions.");

            mail($email_address, $subject, $message);
        }
        ?>

    </body>
</html>
