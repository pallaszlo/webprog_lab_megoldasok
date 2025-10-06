<?php

require_once 'BankAccount.php';

class SavingsAccount extends BankAccount {
    private float $interestRate;

    public function __construct(string $accountNumber, string $accountName, float $balance, float $interestRate) {
        parent::__construct($accountNumber, $accountName, $balance);
        $this->interestRate = $interestRate;
    }

    public function addInterest(): float {
        $interest = $this->balance * ($this->interestRate / 100);
        $this->balance += $interest;
        return $interest;
    }

    public function getInterestRate(): float {
        return $this->interestRate;
    }
}
