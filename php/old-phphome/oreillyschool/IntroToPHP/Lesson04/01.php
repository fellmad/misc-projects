<?php

//    * What happens when you nest comparison operators?
//    * Would (null == 0) be TRUE or FALSE?
//    * How about (null === 0)?
//    * In an If statement, do you have to have parentheses (()) around the condition?
//    * What about brackets ({})? Hint: Try this with one action statement AND with two.
//    * Can you put the whole if control structure in one line?
//    * Do you always need to have an else statement?
//    * When nesting logical operators, do you need parentheses?
//    * What happens when you remove break; statements? 

if (null == 0) {
    print('null == 0');
} else {
    print ('null not == 0');
}

print("<br />");

if (null === 0) {
    print ('null === 0');
} else {
    print ('null not === 0');
}
?>