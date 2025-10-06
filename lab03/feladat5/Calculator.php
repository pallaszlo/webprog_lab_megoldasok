<?php

class Calculator {
    protected float $val1;
    protected float $val2;

    public function __construct(float $val1, float $val2) {
        $this->val1 = $val1;
        $this->val2 = $val2;
    }

    public function add(): float {
        return $this->val1 + $this->val2;
    }

    public function subtract(): float {
        return $this->val1 - $this->val2;
    }

    public function multiply(): float {
        return $this->val1 * $this->val2;
    }

    public function divide(): float {
        if ($this->val2 == 0)
            throw new Exception("Nullával való osztás!");
        return $this->val1 / $this->val2;
    }

    public function __toString(): string {
        return "Calculator({$this->val1}, {$this->val2})";
    }

    public function __get(string $name): float {
        if ($name === 'val1' || $name === 'val2') {
            return $this->$name;
        }
        throw new Exception("Property '$name' does not exist");
    }

    public function __set(string $name, float $value): void {
        if ($name === 'val1' || $name === 'val2') {
            $this->$name = $value;
        } else {
            throw new Exception("Property '$name' does not exist");
        }
    }
}
