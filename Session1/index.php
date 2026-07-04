<?php
#in browser, http://localhost
// like python, echo or print
#DNS = Domain Name System
//Google.com is a Domain
#http is port 80, https is port 443
echo 'Hello Basel';
print('<br>');
print('Hello Basel');
echo '<br>';
//Variable
/* 
in javascript, let firstName = "Basel"
in php, $firstName = 'Basel';
*/
$firstName = 'Basel';
$lastName = 'Soliman';
$age = 23;
$email = 'basel.weal93@gmail.com';
print($firstName); echo '<br>';
echo $age; echo '<br>';
print($email . '<br>');
#concatination with . instead of +
echo 'Hello '.'<strong>'.$firstName.' '.$lastName.'</strong>'.' your age is'.' '.$age.'. your email is '.$email.'<br>';
#not Best
echo "Hello <strong>$firstName $lastName</strong> your age is $age your email is $email <br>" ;
#"" is really important for it to work
/*<b> (Bold): This is a presentational tag. It tells the browser: "Make this look thick and dark,
" but it doesn't add any special meaning to the words. It’s purely for visual flair.

<strong> (Strong): This is a semantic tag. It tells the browser (and search engines): 
"This text is actually important." */
//var_dump "show datatypes and n"
echo "<pre>";
var_dump($age);
echo "</pre>";
echo var_dump(value: $firstName);
echo '<br><br>';
echo var_dump(value: $age);
echo '<br><br>';
//var_dump() does not support named arguments like value: