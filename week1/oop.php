<?php
// ============================================
// OOP Examples in PHP
// ============================================

// 1. Class declaration & Object Instantiation
class PersonBasic {}
$personBasic = new PersonBasic();

// 2. Class with properties and constructor
class PersonA {
    protected $firstName;
    protected $lastName;

    public function __construct($firstName, $lastName) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }
}
$personA = new PersonA("Stella", "Chandra");

// 3. Constructor Property Promotion (PHP 8)
class PersonB {
    public function __construct(protected $firstName, protected $lastName) {}
}
$personB = new PersonB("Aurel", "Putri");

// 4. Getter and Setter
class PersonC {
    private $name;

    public function setName($name){
        if(!is_string($name)){
            throw new Exception('$name must be a string!');
        }
        $this->name = $name;
    }

    public function getName(){
        return $this->name;
    }
}
$personC = new PersonC();
$personC->setName("Gerrard");

// 5. Readonly properties (PHP 8.1)
class PersonD {
    public function __construct(
        public readonly string $firstName, 
        public readonly string $lastName
    ) {}
}
$personD = new PersonD("Vallerio", "Rayford");

// 6. Static constructor
class PersonE {
    public function __construct(protected $firstName, protected $lastName) {}

    public static function create(...$params) {
        return new self(...$params);
    }
}
$personE = PersonE::create("Yonathan", "Iman");

// 7. Static Method
class Greeting {
    public static function welcome() {
        return "Hello World!";
    }
}
$staticCall = Greeting::welcome();

// 8. Static method call from constructor
class Greeting2 {
    public static function welcome() {
        return "Hello from constructor!";
    }

    public function __construct() {
        $this->msg = static::welcome();
    }
}
$g2 = new Greeting2();

// 9. Static constant
class Connection {
    const MAX_USER = 100;
}
$maxUsers = Connection::MAX_USER;

// 10. Inheritance
class PersonF {
    public function name() {
        return "Base Person Name";
    }
}
class Customer extends PersonF {
    public function name() {
        return parent::name() . " + Override method";
    }
}
$customer = new Customer();

// 11. self keyword
class SelfDemo {
    public static function welcome() {
        return "Welcome (self)";
    }
    public function callSelf() {
        return self::welcome();
    }
}
$selfDemo = new SelfDemo();

// 12. Interface
interface Animal {
    public function makeSound();
}
class Cat implements Animal {
    public function makeSound() {
        return "Meow";
    }
}
$cat = new Cat();

// 13. Trait
trait HelloWorld {
    public function sayHello() {
        return "Hello World!";
    }
}
class Greetings {
    use HelloWorld;
}
$greet = new Greetings();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PHP OOP Examples</title>
<style>
    body {
        background: #fdf8f8;
        font-family: 'Segoe UI', sans-serif;
    }
    h2 {
        text-align:center;
        color:#8e5d76;
        margin: 20px;
    }
    table {
        width: 85%;
        margin: 20px auto;
        border-collapse: collapse;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th {
        background: #f7d6e0;
        padding: 12px;
        text-align:center;
    }
    td {
        padding: 10px;
        border-bottom: 1px solid #f1e3e7;
        text-align: center;
    }
    tr:nth-child(even) td { background: #fef1f4; }
    tr:nth-child(odd) td { background: #fff; }
    code {
        color: #a64d79;
        background: #fff0f6;
        padding: 2px 5px;
        border-radius: 5px;
    }
</style>
</head>
<body>
<h2>🌸 PHP OOP Showcase</h2>
<table>
<tr><th>Feature</th><th>Result</th></tr>
<tr><td><code>new PersonA("Stella","J. Chandra")</code></td><td><?= $personA ? "Object created ✅" : "❌" ?></td></tr>
<tr><td><code>$personB (promotion)</code></td><td><?= $personB ? "Aurel Putri" : "❌" ?></td></tr>
<tr><td><code>$personC->getName()</code></td><td><?= $personC->getName() ?></td></tr>
<tr><td><code>$personD (readonly)</code></td><td><?= $personD->firstName . " " . $personD->lastName ?></td></tr>
<tr><td><code>PersonE::create("Yonathan","Iman")</code></td><td><?= $personE ? "" : "❌" ?></td></tr>
<tr><td><code>Greeting::welcome()</code></td><td><?= $staticCall ?></td></tr>
<tr><td><code>Greeting2</code></td><td><?= $g2->msg ?></td></tr>
<tr><td><code>Connection::MAX_USER</code></td><td><?= $maxUsers ?></td></tr>
<tr><td><code>$customer->name()</code></td><td><?= $customer->name() ?></td></tr>
<tr><td><code>$selfDemo->callSelf()</code></td><td><?= $selfDemo->callSelf() ?></td></tr>
<tr><td><code>$cat->makeSound()</code></td><td><?= $cat->makeSound() ?></td></tr>
<tr><td><code>$greet->sayHello()</code></td><td><?= $greet->sayHello() ?></td></tr>
</table>
</body>
</html>
