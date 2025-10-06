<?php

require_once 'Shape.php';

class Triangle extends Shape {
    private float $a;
    private float $b;
    private float $c;

    public function __construct(string $color, float $a, float $b, float $c) {
        parent::__construct($color);
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getArea(): float {
        // Heron-képlet
        $s = ($this->a + $this->b + $this->c) / 2;
        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }

    public function getPerimeter(): float {
        return $this->a + $this->b + $this->c;
    }

    public function draw(): string {
        return "<div class='shape' style='background-color: {$this->color};'>Triangle</div>";
    }
}
