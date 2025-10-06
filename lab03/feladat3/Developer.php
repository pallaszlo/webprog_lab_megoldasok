<?php

use csop2\feladat2\Employee;

require_once 'Employee.php';

class Developer extends Employee {
    private int $projectCount;

    public function __construct(string $name, float $baseSalary, int $projectCount) {
        parent::__construct($name, $baseSalary);
        $this->projectCount = $projectCount;
    }

    public function calculateSalary(): float {
        return $this->baseSalary * (1 + 0.1 * $this->projectCount);
    }
}
