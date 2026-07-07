<?php //OOP
class Car { //"pascal case" start capital character
public $color;
public function accelerate(){ //public access modifier
// accelerate is a method == function
echo 'the car is accelerating<br><br>';
}
}
$carOne = new Car();
//carOne = object = user defined datatype
//object is actual product from the class
$carOne->color = 'red';
echo $carOne->color .'<br>';
$carOne->accelerate();

//make person class -- 3 properties -- 2 methods -- make 2 objects from person
class Person {
    public $weight;
    public $height;
    public $gender;

    public function eating(){
        echo 'The person is eating <br>';
    }
    public function sleeping(){
        echo 'the person is sleeping <br><br>';
    }
}
/*public function __construct($weight, $height, $gender) {
 $this->weight = $weight;
 $this->height = $height;
 $this->gender = $gender;  }
 Much cleaner creation:
 $personOne = new Person(75, 180, 'male');
 $personTwo = new Person(62, 165, 'female');  */
$personOne = new Person();
$personOne->gender = 'male';
$personOne->height = 178;
$personOne->weight = 90;
$personOne->eating();

$personTwo = new Person();
$personTwo->gender = 'female';
$personTwo->height = 168;
$personTwo->weight = 70;
$personTwo->sleeping();

echo "<br>Person One: $personOne->gender, $personOne->height cm, $personOne->weight kg.";
echo '<br>Person Two: '. $personTwo->gender. ', '.$personTwo->height. ' cm, '.$personTwo->weight. ' kg.<br>';

//in OOP 1-inheritance 2-encapsulation 3-polymorphism 4-Abstraction
// 1- inheritance
class Animal {
//Animal= Superclass - Parent Class - Base Class
    public $name;
    public $age;
    public $weight;

    public function eat(){
echo 'the animal is eating<br>';
    }
    public function sleep(){
echo 'the animal is sleeping<br>';
    }
    public function play(){
echo 'the animal is playing<br>';
    }
}
class Dog extends Animal{
    public function bark(){
echo 'the dog is barking<br>';
    }
}
class Cat extends Animal{
    public function meow(){
echo 'the cat meow <br>';
    }  
}
//Dog or Cat= Child Class - Subclass - Derived Class
$dogOne = new Dog();
$dogOne-> bark();
$dogOne-> eat();
$dogOne->name = 'Spike';
echo "<h3>Dog: {$dogOne->name}</h3><br>";

// 2-encapsulation = تغليف - more secure
// protected access modifier can be accessed from class and subclass
// private access modifier only accessed from the same class
//setter and getter
/*
    Concepts:
    - Constructor (__construct): Special method that runs automatically when you create
         a new object with `new`.
    - $this: A special variable that refers to the current object.
    - We call setters here instead of assigning directly to ensure validation 
    even during creation.
    */
class SecuredPerson {
//private properties
    private $weight;
    private $height;
    private $gender;
    private $name;
// Constructor - Secure way to set initial values
public function __construct($weight, $height, $gender, $name){
    $this->setWeight($weight);
    $this->setHeight($height);
    $this->setGender($gender);
    $this->name = $name; //direct assignment (no setters)
    //In setName(), we only check !empty($name)
}
// Getters: Methods used to safely read private properties.
public function getWeight(){
    return $this->weight;
}
public function getHeight(){
    return $this->height;
}
public function getGender(){
    return $this->gender;
}
public function getName(){
    return $this->name;
}

/*
    Concept: Setters
    - Methods used to safely modify private properties.
    - They contain validation logic (data validation).
    - This prevents invalid data (e.g., negative weight, invalid gender).
    */
public function setWeight($weight){
    if ($weight > 0 && $weight <= 500){
        $this->weight = $weight;
//// Take 75 from outside → store in object's weight
//$weight ==> temporary variable (called a parameter) 
// that comes from outside the class when you call the constructor
//weight ==> This is the class property — the actual variable that belongs to the object
    }
}
public function setHeight($height){
    if($height >130 && $height <= 220){
        $this->height = $height;
    }
}
public function setGender($gender){
    $gender = strtolower($gender);
    if($gender === 'male' || $gender === 'female'){
        $this->gender = $gender;
    }
}
public function setName($name){
    if(!empty($name)){
        $this->name = $name;
    }
}

//methods
public function eating(){
    echo $this->name .' is eating<br>';
}
public function sleeping() {
        echo $this->name . ' is sleeping<br><br>';
    }

// Display all info
public function getInfo(){
    echo "Weight: {$this->weight}kg<br>";
    echo "Height: {$this->height}cm<br>";
    echo "Gender: {$this->gender}<br>";
    echo "Name: {$this->name}<br><br>";

}

}
// =============================================
// USAGE CODE - This must be OUTSIDE the class
// =============================================

// Create two secured persons
$personOne = new SecuredPerson(75, 180, "male", "Ahmed");
$personTwo = new SecuredPerson(62, 165 , "female", "Sara");

// Reading data safely using getters
echo $personOne->getName().'<br>';        // Ahmed
echo $personOne->getWeight().'<br><br>';      // 75

// Modifying data safely
$personOne->setWeight(78).'<br>';
$personOne->setGender("Male").'<br><br>';     // will be converted to lowercase

// Display full info
$personOne->getInfo().'<br>';
$personOne->eating().'<br><br>';

/*…or create a new repository on the command line
echo "# back-session4" >> README.md
1-git init        ==>C:/xampp/htdocs/.git/
2-git status
3-git add .  // add all file or git add index.php
4-git status
5-git commit -m "adding new features in index.php"
//git config --global user.email "basel.weal93@gmail.com"
//git config --global user.name "G3-Basel"
6-git branch -M main   // for once to change from master branch to main
6-git push -u origin main  //upload on github
git add README.md
git commit -m "first commit"
git branch -M main  //switch from master to main
git remote add origin https://github.com/G3-Basel/back-session4.git
git push -u origin main //github

…or push an existing repository from the command line
git remote add origin https://github.com/G3-Basel/back-session4.git
git branch -M main
git push -u origin main 

git pull     //other employee's modifications
*/
?>