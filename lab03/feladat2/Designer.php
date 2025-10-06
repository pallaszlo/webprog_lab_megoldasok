<?php

use csop2\feladat2\Employee;

require_once 'Employee.php';

class Designer extends Employee {
    public function calculateSalary(): float {
        return $this->baseSalary;
    }
}
