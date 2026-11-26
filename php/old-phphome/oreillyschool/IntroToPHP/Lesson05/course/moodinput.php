<?php

print<<<_HTML_
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>ost's mantra 'generator'...</title>
</head>
<body>
    <h3>OST's Mantra generator</h3>
    <form method="GET" action="mantra.php">
        My current mood:
        <select name="my_mood">
            <option value="">Please choose...</option>
            <option value="happy">I'm happy.</option>
            <option value="sad">I'm sad.</option>
            <option value="angry">I'm angry.</option>
            <option value="indifferent">I'm indifferent.</option>
        </select>
        <br />
        Pick a number:
        <select name="my_number">
            <option value="2">Please choose...</option>
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="30">30</option>
            <option value="40">40</option>
      </select>
      <input type="submit" value="SUBMIT" />
    </form>
</body>
</html>
_HTML_;
?>
