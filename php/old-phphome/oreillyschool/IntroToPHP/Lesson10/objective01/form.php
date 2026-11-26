<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif">
        <?php
        ////////////////////////////////////////////////////////////////////////
        // from the book 'learning php 5' by david sklar
        // Copyright � 2004 O�Reilly Media, Inc.
        // page 106 example 6-29
        //
        // these HTML 'form helpers' are functions used throughout the rest of
        // the book.
        //
        // edited for readability by dwight fellman aug 1, 2010
        ////////////////////////////////////////////////////////////////////////
        // generate HTML markup for a text box
        function input_text($element_name, $values) {
            print '<input type="text" name="' . $element_name . '" value="';
            print htmlentities($values[$element_name]) . '"/>';
        }

        // generate HTML markup for a submit button
        function input_submit($element_name, $label) {
            print '<input type="submit" name="' . $element_name . '" value="';
            print htmlentities($label) . '"/>';
        }

        // generate HTML markup for a textarea
        function input_textarea($element_name, $values) {
            print '<textarea name="' . $element_name . '">';
            print htmlentities($values[$element_name]) . '</textarea>';
        }

        // generate HTML markup for a radio button or checkbox
        function input_radiocheck($type, $element_name, $values, $element_value) {
            print '<input type="' . $type . '" name="' . $element_name . '" value="' . $element_value . '" ';
            if ($element_value == $values[$element_name]) {
                print ' checked="checked"';
            }
            print '/>';
        }

        // generate HTML markup for a <select> menu...a single or multiple-
        // selection listbox
        function input_select($element_name, $selected, $options, $multiple = false) {
            // print out the <select> tag
            print '<select name="' . $element_name;

            // if multiple choices are permitted, add the multiple attribute
            // and add a [ ] to the end of the tag name
            if ($multiple) {
                print '[ ]" multiple="multiple';
            }
            print '">';

            // set up the list of things to be selected
            $selected_options = array();
            if ($multiple) {
                foreach ($selected[$element_name] as $val) {
                    $selected_options[$val] = true;
                }
            } else {
                $selected_options[$selected[$element_name]] = true;
            }

            // print out the <option> tags
            foreach ($options as $option => $label) {
                print '<option value="' . htmlentities($option) . '"';
                if ($selected_options[$option]) {
                    print ' selected="selected"';
                }
                print '>' . htmlentities($label) . '</option>';
            }
            print '</select>';
        }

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
