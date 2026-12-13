<?php


require_once 'Employee.php';

class Designer extends Employee {
    public function calculateSalary(): float {
        return $this->baseSalary;
    }
}
