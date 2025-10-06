<?php

interface Transaction {
    public function deposit(float $amount): void;
    public function withdraw(float $amount): void;
}
