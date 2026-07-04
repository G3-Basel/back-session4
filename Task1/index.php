<?php
$price = 100; $country = 'Egypt';
if ($country === 'Egypt' || $country === 'Syria'){
    $price -= 20;
}elseif($country === 'KSA' || $country === 'Qatar'){
    $price -= 15;
}elseif($country === 'USA' || $country === 'Canada'){
    $price -=10;
}else{
    $price -=5;
}
echo "Congrats, the price after discount is $price";
echo '<br> Congrats, the price after discount is'. ' ' . $price;
?>