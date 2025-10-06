<?php

require_once 'Drawable.php';

abstract class Shape implements Drawable {
    protected string $color;

    public function __construct(string $color) {
        $this->color = $color;
    }

    abstract public function getArea(): float;
    abstract public function getPerimeter(): float;

    public function getColor(): string {
        return $this->color;
    }
}
