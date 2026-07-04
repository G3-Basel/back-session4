<?php
/*
1. Codeforces
Problem: 4A - Watermelon
Statement:
One hot summer day Pete and his friend Billy decided to buy a watermelon.
They chose the biggest and the ripest one, in their opinion. After that the watermelon
was weighed, and the scales showed w kilos. They rushed home, dying of thirst, 
and decided to divide the watermelon into two parts, but they faced a hard problem.
Pete and Billy are great fans of even numbers, that's why they want to divide the watermelon
in such a way that each of the two parts weighs even number of kilos, "not necessarily equal".
The boys are extremely tired and want to start their meal as soon as possible,
that's why they need to divide the watermelon in the way they want as soon as possible. 
Help them!
Input:
The first (and the only) input line contains integer number w (1 ≤ w ≤ 100) — 
the weight of the watermelon bought by the boys.
Output:
Print YES, if the boys can divide the watermelon into two parts, 
each of them weighing even number of kilos; and NO in the opposite case.
*/

$w = (int) readline();
// using terminal ==>cd task2 ==>index.php ==>C:\xampp\php\php.exe index.php
// نقرأ الرقم من المستخدم ونحوله إلى Integer
// $w = isset($_GET['w']) ? (int)$_GET['w'] : 0;
if ($w >2 && $w % 2 == 0){
    echo 'YES';
}else {
    echo 'NO';
}
/*
2. HackerRank
Problem: Solve Me First
Statement:
Complete the function solveMeFirst to compute the sum of two integers.
Function Description:
Complete the solveMeFirst function in the editor below.
solveMeFirst has the following parameters:

int a: the first value
int b: the second value

Returns:

int: the sum of a and b

Constraints:
1 ≤ a,b ≤ 1000
Sample Input:
text2
3
Sample Output:
text5
*/
function solveMeFirst($a,$b){
    return $a + $b ;
}
$handle = fopen ("php://stdin","r");
//start Input Stream ,, File Handling in PHP
$a = fgets($handle);
$b = fgets($handle);
fclose($handle);
echo solveMeFirst((int)$a,(int)$b);
/*
3. LeetCode
Problem: 1. Two Sum
Statement:
Given an array of integers nums and an integer target, 
return indices of the two numbers such that they add up to target.
You may assume that each input would have exactly one solution, 
and you may not use the same element twice.
You can return the answer in any order.
Example 1:
textInput: nums = [2,7,11,15], target = 9
Output: [0,1]
Explanation: Because nums[0] + nums[1] == 9, we return [0, 1].
Example 2:
textInput: nums = [3,2,4], target = 6
Output: [1,2]
Constraints:

2 ≤ nums.length ≤ 10^4
-10^9 ≤ nums[i] ≤ 10^9
-10^9 ≤ target ≤ 10^9
*/
/*
4. AtCoder
Problem: ABC 086 A - Product (Beginner Contest)
Statement:
You are given two integers a and b.
Print Even if the product a × b is even, and Odd otherwise.
Constraints:
1 ≤ a,b ≤ 10000
Input:
The input is given from Standard Input in the following format:
texta b
Output:
Print Even or Odd.
Sample Input 1:
text3 4
Sample Output 1:
textEven
*/
/*
5. TopCoder (Div 2 - 250 Point)
Problem: SRM 144 Div 2 - FriendlyInteger (Simplified version)
Problem Statement:
Create a class FriendlyInteger with a method getCount that takes an integer n 
and returns how many integers from 1 to n (inclusive) are "friendly".
A number is friendly if the sum of its digits is divisible by 3.
Method Signature:
PHPclass FriendlyInteger {
    public function getCount(int $n): int;
}
Example:
If n = 10, the friendly numbers are 3,6,9 → return 3.
*/
?>