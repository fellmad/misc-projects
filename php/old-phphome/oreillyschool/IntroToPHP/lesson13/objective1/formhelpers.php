<?php

////////////////////////////////////////////////////////////////////////////////
// from the book 'learning php 5' by david sklar
// Copyright � 2004 O�Reilly Media, Inc.
// page 106 example 6-29
//
// these HTML 'form helpers' are functions used throughout the rest of the book.
//
// edited for readability by dwight fellman aug 1, 2010
////////////////////////////////////////////////////////////////////////////////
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

// generate HTML markup for a <select> menu...a single or multiple-selection
// listbox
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

?>