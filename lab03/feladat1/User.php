<?php

class User {
    private string $firstName;
    private string $lastName;
    private int $birthYear;
    private static int $minAge = 18;

    public function __construct(string $firstName, string $lastName, int $birthYear) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->birthYear = $birthYear;
    }

    public function getFirstName(): string {
        return $this->firstName;
    }

    public function getLastName(): string {
        return $this->lastName;
    }

    public function getBirthYear(): int {
        return $this->birthYear;
    }

    public function getAge(): int {
        return 2025 - $this->birthYear;
    }

    public static function setMinAge(int $age): void {
        self::$minAge = $age;
    }

    public static function getMinAge(): int {
        return self::$minAge;
    }
}
