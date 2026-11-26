<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" >
    <head>
        <title>Untitled Page</title>
    </head>

    <body>
        <h3>Contact ACME Corporation</h3>
        <form method="get" action="contact.php">
            <table>
                <tr>
                    <td align="right">
                        Name:
                    </td>
                    <td align="left">
                        <input type="text" size="25" name="name" value="<?php echo $_GET['name']; ?>" />
                    </td>
                </tr>
                <tr>
                    <td align="right">
                        Email:
                    </td><td align="left">
                        <input type="text" size="25" name="email" value="<?php echo $_GET['email']; ?>" />
                    </td>
                </tr>
                <tr>
                    <td align="right">
                        Type of Request:
                    </td>
                    <td align="left">
                        <select name="whoami">
                            <option value="" />Please choose...
                            <option value="newcustomer"<?php
if ($_GET['whoami'] == "newcustomer") {
    echo " selected";
}
?> />I am interested in becoming a customer.
                            <option value="customer"<?php
                                    if ($_GET['whoami'] == "customer") {
                                        echo " selected";
                                    }
?> />I am a customer with a general question.
                            <option value="support"<?php
                                    if ($_GET['whoami'] == "support") {echo " selected";}
?> />I need technical help using the website.
                            <option
                                value="billing"<?php if ($_GET['whoami'] == "billing") {echo " selected";}?> />I have a billing question.</select>
                    </td>
                </tr>
                <tr>
                    <td align="right">
                        Subject:
                    </td>
                    <td align="left">
                        <input type="text" size="50" maxlength="50" name="subject" value="<?php echo $_GET['subject']; ?>" />
                    </td>
                </tr>
                <tr>
                    <td align="right" valign="top">Message:</td>
                    <td align="left">
                        <textarea name="message" cols="50" rows="8"><?php echo $_GET['message']; ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="left">
                        How did you hear about us?
                        <ul>
                            <input type="radio" name="found" value="wordofmouth" />Word of Mouth<br/>
                            <input type="radio" name="found" value="search" />Online Search<br/>
                            <input type="radio" name="found" value="article" />Printed publication/article<br/>
                            <input type="radio" name="found" value="website" />Online link/article<br/>
                            <input type="radio" name="found" value="other" />Other
                        </ul>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="update1" checked="checked" />Please email me updates about your products.<br/>
                        <input type="checkbox" name="update2" />Please email me updates about products from third-party partners.
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="SUBMIT" />
                    </td></tr>
            </table>
        </form>
    </body>
</html>
