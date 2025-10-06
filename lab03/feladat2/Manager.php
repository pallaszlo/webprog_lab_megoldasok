<?php

use csop2\feladat2\Employee;

require_once 'Employee.php';

class Manager extends Employee {
    private float $bonus;

    public function __construct(string $name, float $baseSalary, float $bonus) {
        parent::__construct($name, $baseSalary);
        $this->bonus = $bonus;
    }

    public function calculateSalary(): float {
        return $this->baseSalary + $this->bonus;
    }
}
