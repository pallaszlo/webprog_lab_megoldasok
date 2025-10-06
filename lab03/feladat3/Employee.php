<?php

require_once 'Comparable.php';

abstract class Employee implements Comparable {
    protected string $name;
    protected float $baseSalary;

    public function __construct(string $name, float $baseSalary) {
        $this->name = $name;
        $this->baseSalary = $baseSalary;
    }

    abstract public function calculateSalary(): float;

    public function getName(): string {
        return $this->name;
    }

    public function compareTo(Comparable $other): int {
        $thisSalary = $this->calculateSalary();
        $otherSalary = $other->calculateSalary();

        if ($thisSalary < $otherSalary) {
            return -1;
        } elseif ($thisSalary > $otherSalary) {
            return 1;
        } else {
            return 0;
        }
    }
}
