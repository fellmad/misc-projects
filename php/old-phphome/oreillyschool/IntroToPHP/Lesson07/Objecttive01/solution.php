<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>dwight fellman: intro to php lesson 07 objective 01</title>
    </head>
    <body>
        <?php
        // home url: http://localhost/IntroToPHP/Lesson07/Objecttive01/solution.php

        /*
          from http://en.wikipedia.org/wiki/Pig_Latin:

          The usual rules for changing standard English into Pig Latin are as
          follows:

          1. In words that begin with consonant sounds, the initial consonant or
          consonant cluster is moved to the end of the word, and "ay" is added,
          as in the following examples:
          beast → east-bay
          dough → ough-day
          happy → appy-hay
          question → estion-quay

          2. In words that begin with vowel sounds or silent consonants, the
          syllable "way" is simply added to the end of the word. In some variants,
          the syllable "ay" is added, without the "w" in front.
          another→ another-way or another-ay
          if→ if-way or if-ay

          3. In compound words or words with two distinct syllables, each
          component word or syllable is sometimes transcribed separately. For
          example: birdhouse would be ird-bay-ouse-hay.

          Transcription varies. A hyphen or apostrophe is sometimes used to
          facilitate translation back into English. Ayspray, for instance, is
          ambiguous, but ay-spray means "spray" whereas ays-pray means "prays."
         */

        // constant string regular expressions:
        define(REGEX_BEGINS_VOWEL, "/^[aeiouAEIOU]/");

        // return TRUE if the given word begins with a vowel.
        function word_begins_vowel($word) {
            return preg_match(REGEX_BEGINS_VOWEL, $word);
        }

        function word_begins_silent_consonant($word) {
            // dlftodo todo:
            // web search of 'silent consonant'
            //
            // we could either of these:
            // use a 'soft consonant' algorithm for the beginning of the word;
            // do a table lookup of all words conforming to 'soft consonant' at
            // the beginning of the word.
            //
            // for now, return false. this means that the caller will treat ALL
            // words beginning with ANY consonant the same: They are NOT a VOWEL.
            return $false;
        }

        // for the given word, trim all leading and trailing whitespace.
        // then turn the word into pig-latin. return the pig-latinized word.
        function pig_latinize_word($word) {
            $latinized_word = trim($word);
            if (word_begins_vowel($latinized_word)) {
                $latinized_word .= "-way";
                return $latinized_word;
            }

            if (word_begins_silent_consonant($word)) {
                $latinized_word .= "-way";
                return $latinized_word;
            }

            // everything else must be a 'hard consonant'.
            // todo: deal with multi-syllable words.
            $first_char = $latinized_word[0];
            $latinized_word = substr($latinized_word, 1, strlen($latinized_word) - 1);
            $latinized_word = $latinized_word . "-" . $first_char . "ay";
            return $latinized_word;
        }

        if ($_POST['_submit_check']) {
            process_form();
        } else {
            show_form();
        }

        function process_form() {
            $original_word = $_POST['pig_latin_candidate'];
            $pig_latinized_word = pig_latinize_word($original_word);
            print "'" . $original_word . "'"  . " pig-latinized: " . $pig_latinized_word;
        }

        function show_form() {
            print<<<_HTML_
<form method="POST" action="$_SERVER[PHP_SELF]">
word to be pig-latinized: <input type="text" size="50" name="pig_latin_candidate">
<br/>
<input type="submit" value="pig-latinize">
<input type="hidden" name="_submit_check" value="1">
</form>
_HTML_;
        }
        ?>

    </body>
</html>

<!--
test data from wikipedia article:
print(pig_latinize_word("beast") . "<br />");
print(pig_latinize_word("dough") . "<br />");
print(pig_latinize_word("happy") . "<br />");
print(pig_latinize_word("question") . "<br />");
print(pig_latinize_word("if") . "<br />");
print(pig_latinize_word("birdhouse") . "<br />");
print(pig_latinize_word("spray") . "<br />");
-->
