<?php
class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    // Constructor
    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    // Getters
    public function getA() {
        return $this->a;
    }

    public function getB() {
        return $this->b;
    }

    public function getC() {
        return $this->c;
    }

    // Get Discriminant
    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    // Root 1
    public function getRoot1() {
        $disc = $this->getDiscriminant();
        if ($disc < 0) {
            return null; // No real roots
        }
        return (-$this->b + sqrt($disc)) / (2 * $this->a);
    }

    // Root 2
    public function getRoot2() {
        $disc = $this->getDiscriminant();
        if ($disc < 0) {
            return null; // No real roots
        }
        return (-$this->b - sqrt($disc)) / (2 * $this->a);
    }
}

// test
$eq = new QuadraticEquation(1, -3, 2); // x^2 - 3x + 2 = 0
echo "a = " . $eq->getA() . "<br>";
echo "b = " . $eq->getB() . "<br>";
echo "c = " . $eq->getC() . "<br>";
echo "Discriminant = " . $eq->getDiscriminant() . "<br>";
echo "Root 1 = " . $eq->getRoot1() . "<br>";
echo "Root 2 = " . $eq->getRoot2() . "<br>";
?>
