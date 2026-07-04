<?php
//loops (for - while - dowhile)
//array
//built in function
//function
//print all even numbers between 1 and 100 using while loop

/*$i = 1;
while ($i % 2 == 0 && $i <= 100){
//WRONG BECAUSE 1 % 2 not equal zero, end loop and print nothing
echo 'Basel <br>';
$i++;
}*/
$bad = 2;
while($bad <= 100){
    echo $bad . "<br>";
    $bad += 2;
}

$i = 1;
while ($i <= 100){
    if($i % 2 === 0){
        //?? why === not ==
echo 'Basel <br>';
}
$i++;
}
// no echo $i++

for($z = 1;$z <= 100;$z++){
    if($z % 2 === 0){
        echo $z . '<br>';
    }
}

//using for loop, 1->100, %3=>fizz, %5=>buzz, %3 && %5=> fizz buzz
for($a = 1;$a <= 100;$a++){
    switch ($a) {
        case $a % 3 === 0 && $a % 5 === 0:
///////////// if it was the last case it won't work
            echo 'fizz buzz <br>';
            break;
        case $a % 3 === 0:
            echo 'fizz <br>';
            break;
        case $a % 5 === 0:
            echo 'buzz <br>';
            break;
    }
}
//?? why

$c = 101;
do{
echo $c . '<br>';
$c++;
}while($c<=100);
//output "101" unlike for or while that will print nothing

//Array :-- 1-count 2-sizeof
$employees = ['Osama','Ali','Omar','Mohamed','Basel'];
for($b=0;$b<count($employees);$b++){
//Dynamic
echo $employees[$b] . '<br>';
}
foreach($employees as $test){
    echo $test.'<br><br>';
}
//foreach متشغلش دماغك ببداية ولا نهاية

// shift, unshift من الاول
// ==================== Array Operations ====================
echo "<h3>After Modifications:</h3>";

// push Add at the end 1 or more
array_push($employees, 'Basel2', 'Khaled');

// Remove from the end
array_pop($employees);           // removes 'Khaled'

// Remove from the beginning
array_shift($employees);         // removes 'Osama'

// Add at the beginning
array_unshift($employees, 'Basel3');


// Print final result using foreach (Recommended)
foreach ($employees as $emp) {
    echo $emp . '<br>';
}

// Optional: Show the final array with indices
echo "<h3>Final Array with Indices:</h3>";
for ($d = 0; $d < count($employees); $d++) {
    echo "Index $d = " . $employees[$d] . '<br>';
}

//=================== Sorting && Shufling ==========================
echo "<h3>Sorting (Ascending):</h3>";
sort($employees);
foreach ($employees as $emp){
    echo $emp . '<br>';
}
echo "<h3> Reverse Sort (Descending):</h3>";
rsort($employees);
foreach ($employees as $emp){
echo $emp . '<br>';
}
echo "<h3> Reversing Order:</h3>";
$employees = array_reverse($employees);
foreach ($employees as $emp){
    echo $emp .'<br><br>';
}
echo "<h3> Shuffle (Random Order):</h3>";
shuffle($employees);
foreach($employees as $emp){
echo $emp . '<br>';
}
// Final Array with Indices
echo "<h3>Final Array with Indices:</h3>";
for ($e = 0; $e < count($employees); $e++){
    echo "Index $e = $employees[$e] <br><br>";
}

//user defined function
//Hello{Basel}
function printHello($name = 'guest') //$name is parameter, input from coder
//the default parameter "guest" will avoid, printHello('') will be error
{
    echo "Hello $name <br><br>";
}
//if we didn't call function, function print nothing
printHello();
printHello('Basel');
//basel is argument"value", $name is parameter متغير

function test($num1,$num2){
    echo $num1 + $num2;
}
test(10,20);

//return is the last fetched line in the code
// In PHP, you cannot declare two functions with the exact same name (test)
function test2($num1,$num2){
    return $num1 + $num2;
    echo'after return not appear because return is the last fetched line in the code';
}
echo test2(20,50);
//echo here is important

//"..." spread operator if you dont know parameter count in function
// مفهوم Variadic Parameter (...):
// يسمح للدالة باستقبال عدد غير محدد من الباراميترات.
// كل القيم التي تمررها تتحول إلى مصفوفة داخل الدالة اسمها $nums
// function == دالة
function test3(...$nums){
$result = 0;
//Accumulator
//لو ماعطيناهوش قيمة ابتدائية،
//  PHP هيحذر (في الإصدارات الحديثة)
//  أو يعاملها كـ null، وهيحصل خطأ في الجمع
foreach ($nums as $num){
    $result += $num;
}
return $result;
}
$value = test3(30,40,50);
/*استدعاء (Calling) الدالة.
بنمرر 3 أرقام، فالدالة تحولهم لمصفوفة $nums = [30, 40, 50].
النتيجة بتتخزن في متغير $value. */
echo '<br>'.$value;
/*Task
Codeforces
Hacker rank
leetcode
at coder
top coder
*/
?>