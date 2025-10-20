<?php

class SmartCalculator
{
    private float $value;

    public function __construct(float $initialValue = 0)
    {
        $this->value = $initialValue;
    }

    public function add(float $number): self
    {
        $this->value += $number;
        return $this;
    }

    public function subtract(float $number): self
    {
        $this->value -= $number;
        return $this;
    }

    public function multiply(float $number): self
    {
        $this->value *= $number;
        return $this;
    }

    public function divide(float $number): self
    {
        if ($number == 0) {
            throw new Exception("Division by zero!");
        }
        $this->value /= $number;
        return $this;
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function reset(): self
    {
        $this->value = 0;
        return $this;
    }

    public function __call(string $method, array $args): self
    {
        switch ($method) {
            case 'square':
                $this->value = $this->value * $this->value;
                break;
            case 'cube':
                $this->value = $this->value * $this->value * $this->value;
                break;
            case 'sqrt':
                if ($this->value < 0) {
                    throw new Exception("Cannot calculate square root of negative number");
                }
                $this->value = sqrt($this->value);
                break;
            case 'power':
                if (isset($args[0])) {
                    $this->value = pow($this->value, $args[0]);
                }
                break;
            case 'percent':
                if (isset($args[0])) {
                    $this->value = $this->value * ($args[0] / 100);
                }
                break;
            case 'abs':
                $this->value = abs($this->value);
                break;
            default:
                throw new Exception("Unknown method: $method");
        }
        return $this;
    }

    public function __toString(): string
    {
        return "Current value: {$this->value}";
    }
}
