<?php

class Student {
    private int $id;
    private string $firstName;
    private string $lastName;
    private array $grades = [];

    public function __construct(int $id, string $firstName, string $lastName) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function addGrade(int $grade): void {
        $this->grades[] = $grade;
    }

    public function getGrades(): array {
        return $this->grades;
    }

    public function getAverage(): float {
        if (empty($this->grades)) {
            return 0;
        }
        return array_sum($this->grades) / count($this->grades);
    }

    public function getId(): int {
        return $this->id;
    }

    public function getFirstName(): string {
        return $this->firstName;
    }

    public function getLastName(): string {
        return $this->lastName;
    }

    public function __clone(): void {
        // Mély másolás - új tömbpéldány létrehozása
        $this->grades = array_values($this->grades);
    }

    public function __toString(): string {
        return "{$this->lastName} {$this->firstName}";
    }
}
