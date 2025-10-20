<?php

class Library {
    private array $books = [];

    public function addBook(Book $book): void {
        $this->books[] = $book;
    }

    public function getBooks(): array {
        return $this->books;
    }

    public function getBookCount(): int {
        return count($this->books);
    }

    public function __toString(): string {
        return "Library with {$this->getBookCount()} books";
    }
}
