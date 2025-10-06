<?php

require_once 'Transaction.php';

class BankAccount implements Transaction {
    protected string $accountNumber;
    protected string $accountName;
    protected float $balance;

    public function __construct(string $accountNumber, string $accountName, float $balance = 0) {
        $this->accountNumber = $accountNumber;
        $this->accountName = $accountName;
        $this->balance = $balance;
    }

    public function deposit(float $amount): void {
        if ($amount <= 0)
            throw new Exception("Az összegnek pozitívnak kell lennie!");
        $this->balance += $amount;
    }

    public function withdraw(float $amount): void {
        if ($amount > $this->balance)
            throw new Exception("Nincs fedezet!");
        $this->balance -= $amount;
    }

    public function getBalance(): float {
        return $this->balance;
    }

    public function getAccountNumber(): string {
        return $this->accountNumber;
    }

    public function getAccountName(): string {
        return $this->accountName;
    }
}
