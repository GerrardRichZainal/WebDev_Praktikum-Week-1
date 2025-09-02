<?php
declare(strict_types=1);

echo "<!DOCTYPE html><html><head><title>PHP OOP Examples</title>";
echo "<style>
        table { border-collapse: collapse; width: 95%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP OOP Examples Output</h2>";
echo "<table>";
echo "<tr><th>OOP Concept</th><th>Output</th></tr>";

// 1. Class Declaration & Object Instantiation
class PersonBasic {}
$person = new PersonBasic();
echo "<tr><td>Class Declaration & Object Instantiation</td><td>Object of PersonBasic created</td></tr>";

// 2. Class with properties & constructor + getter
class Person
{
    protected $firstName;
    protected $lastName;

    public function __construct($firstName, $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getFirstName() { return $this->firstName; }
    public function getLastName() { return $this->lastName; }
}
$person2 = new Person("Mike", "Taylor");
echo "<tr><td>Class with properties & constructor (protected + getter)</td><td>" . $person2->getFirstName() . " " . $person2->getLastName() . "</td></tr>";

// 3. Constructor Property Promotion (PHP 8+)
class PersonPHP8
{
    public function __construct(
        public string $firstName,
        public string $lastName
    ) {}
}
$person3 = new PersonPHP8("Anna", "Smith");
echo "<tr><td>Constructor Property Promotion</td><td>{$person3->firstName} {$person3->lastName}</td></tr>";

// 4. Getter and Setter
class PersonWithGetterSetter
{
    private $name;

    public function setName($name)
    {
        if(!is_string($name)){
            throw new Exception('$name must be a string!');
        }
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
}
$person4 = new PersonWithGetterSetter();
$person4->setName("Gerrard");
echo "<tr><td>Getter & Setter</td><td>{$person4->getName()}</td></tr>";

// 5. Readonly properties (PHP 8.1+)
class PersonReadonly
{
    public function __construct(
        public readonly string $firstName,
        public readonly string $lastName
    ) {}
}
$person5 = new PersonReadonly("Liam", "Jones");
echo "<tr><td>Readonly properties</td><td>{$person5->firstName} {$person5->lastName}</td></tr>";

// 6. Static constructor
class PersonStatic
{
    protected $firstName;
    protected $lastName;

    public function __construct(...$params)
    {
        $this->firstName = $params[0] ?? '';
        $this->lastName = $params[1] ?? '';
    }

    public static function create(...$params)
    {
        return new self(...$params);
    }

    public function getFullName()
    {
        return $this->firstName . " " . $this->lastName;
    }
}
$personStatic = PersonStatic::create("Sophia", "Brown");
echo "<tr><td>Static constructor</td><td>" . $personStatic->getFullName() . "</td></tr>";

// 7. Static Method
class Greeting
{
    public static function welcome()
    {
        return "Hello World!";
    }
}
echo "<tr><td>Static method</td><td>" . Greeting::welcome() . "</td></tr>";

// 8. Static constant
class Connection
{
    const MAX_USER = 100;
}
echo "<tr><td>Static constant</td><td>" . Connection::MAX_USER . "</td></tr>";

// 9. Interface
interface Animal
{
    public function makeSound();
}

class Cat implements Animal
{
    public function makeSound()
    {
        return "Meow";
    }
}
$animal = new Cat();
echo "<tr><td>Interface & Implementation</td><td>" . $animal->makeSound() . "</td></tr>";

// 10. Trait
trait HelloWorld
{
    public function sayHello()
    {
        return "Hello World Trait!";
    }
}

class Greetings
{
    use HelloWorld;
}

$object = new Greetings();
echo "<tr><td>Trait (mix-in)</td><td>" . $object->sayHello() . "</td></tr>";

echo "</table></body></html>";
