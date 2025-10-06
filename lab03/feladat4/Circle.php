<?php

require_once 'Shape.php';

class Circle extends Shape {
    private float $radius;

    public function __construct(string $color, float $radius) {
        parent::__construct($color);
        $this->radius = $radius;
    }

    public function getArea(): float {
        return pi() * $this->radius * $this->radius;
    }

    public function getPerimeter(): float {
        return 2 * pi() * $this->radius;
    }

    public function draw(): string {
        return "<div class='shape' style='background-color: {$this->color};'>Circle</div>";
    }
}
