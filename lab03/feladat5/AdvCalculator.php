<?php

require_once 'Calculator.php';

class AdvCalculator extends Calculator {
    public function power(float $exp): float {
        return pow($this->val1, $exp);
    }

    public function sqrt(): float {
        if ($this->val1 < 0) {
            throw new Exception("Negatív számból nem vonható négyzetgyök!");
        }
        return sqrt($this->val1);
    }

    public function __toString(): string {
        return "AdvCalculator({$this->val1}, {$this->val2})";
    }
}
