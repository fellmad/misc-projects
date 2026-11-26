<?php
readfile("./BirthdayInvitations_head.txt"); // html header

function show_form() {
    $formStart = <<<EOT
    Enter up to 10 people to invite to Dwight&#39;s birthday party: <br/>
    <br/>
    <br/>
    <form action="BirthdayInvitationHandler.php" method="post">
    <table class="auto-style1" style="width: 679px">
    <tr>
      <td style="height: 23px; width: 100px;">&nbsp;</td>
      <td style="height: 23px; width: 335px;">First name:</td>
      <td style="height: 23px">email address:</td>
    </tr>
EOT;

    echo $formStart;
    for ($row = 1; $row <= 10; $row++) {
        echo '<tr>';
        echo '<td class=".td" style="width: 100px">' . $row . '</td>';
        echo '<td class=".td" style="width: 335px">';
        echo '<input name="firstname[]" style="width: 310px" type="text"/></td>';
        echo '<td class=".td">';
        echo '<input name="emailaddress[]" style="width: 310px" type="text"/></td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '<br/><br/>';
    echo '<input name="submit" type="submit" value="Press here to send the invitations..."/>';
    echo '</form>';
}

show_form();

readfile("./BirthdayInvitations_foot.txt"); // html footer
?>
