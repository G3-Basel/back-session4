<?php
$counter = 5;
echo $counter++; //5 "post increment"
echo '<br>'; echo $counter; //6
echo '<br>'.++$counter; //7 "pre increment"
$counter + 5;
echo $counter; //7
$counter += 5;
echo $counter; //12
echo 10 == '10'; //true "equal"
echo 10 === '10'; //false "identical"
echo 10 !== '10'; //True

// Logical operators (! - && - ||)

//Control flow  ((if-switch))

//male and age >=18
$age = 13;  $gender = 'male';
if($gender === 'male' && $age >=18){
    echo 'Welcome';
} else{
    echo 'Access denied';
}

//Egypt = 20 , syria = 15
//KSA = 10
$price = 100; $country = 'Egypt';

if($country ==='Egypt'){
    $price = $price - 20;
}elseif ($country === 'Syria') {
    $price -= 15;
}elseif($country === 'KSA'){
    $price -= 10;
}else {
    $price -= 30;
}
echo '<br>'.'The price of the product is $price';
//WRONG WRONG WRONG WRONG WRONG WRONG WRONG WRONG WRONG WRONG WRONG
echo "<br>The price of the product is $price";
//OR
echo '<br>'.'The price of the product is' .' '. $price;

switch ($country) {
    case 'Egypt':
        $price -= 20;
        break;
    case 'Syria':
        $price -=15;
        break;
    case 'KSA':
        $price -=10;
    default:
        $price -=30;
        break;
}
echo "<br> Using switch, the price is $price" //60 not 80


?>