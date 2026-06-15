<?php

trait Helper {
    public function formatString($value) {
        return trim($value);
    }
}

class City {
    use Helper;

    private $name;
    private $age;
    private $population;

    public function __construct($name, $age, $population) {
        $this->name = $this->formatString($name);
        $this->age = $age;
        $this->population = $population;
    }

    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }

    public function getPopulation() {
        return $this->population;
    }
}

// тест (ВАЖНО — добавь это, иначе "ничего не видно")
$city = new City(" Riga ", 822, 600000);

echo $city->getName();
echo "<br>";
echo $city->getAge();
echo "<br>";
echo $city->getPopulation();