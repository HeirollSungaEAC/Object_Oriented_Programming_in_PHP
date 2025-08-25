<?php
class Rectangle {
    private $width;
    private $height;

    // Constructor
    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    // Get Area
    public function getArea() {
        return $this->width * $this->height;
    }

    // Get Perimeter
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
}

// test
$rect1 = new Rectangle();
echo "Default Rectangle Area: " . $rect1->getArea() . "<br>";
echo "Default Rectangle Perimeter: " . $rect1->getPerimeter() . "<br>";

$rect2 = new Rectangle(5, 10);
echo "Rectangle Area: " . $rect2->getArea() . "<br>";
echo "Rectangle Perimeter: " . $rect2->getPerimeter() . "<br>";
?>

