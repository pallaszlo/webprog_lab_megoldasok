<?php
// Student modell (PDO) - MEGOLDÁS

class Student
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        return $this->pdo
            ->query('SELECT id, name, major, gpa, enrollment_year FROM students ORDER BY name')
            ->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, major, gpa, enrollment_year FROM students WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /** @param array{name:string, major:string, gpa:string|float, enrollment_year:int|string} $data */
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO students (name, major, gpa, enrollment_year)
             VALUES (:name, :major, :gpa, :year)'
        );
        $stmt->execute([
            ':name'  => $data['name'],
            ':major' => $data['major'],
            ':gpa'   => $data['gpa'],
            ':year'  => $data['enrollment_year'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE students
             SET name = :name, major = :major, gpa = :gpa, enrollment_year = :year
             WHERE id = :id'
        );

        return $stmt->execute([
            ':name'  => $data['name'],
            ':major' => $data['major'],
            ':gpa'   => $data['gpa'],
            ':year'  => $data['enrollment_year'],
            ':id'    => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /** @return array<int, array{major:string, db:int}> */
    public function countByMajor(): array
    {
        return $this->pdo
            ->query('SELECT major, COUNT(*) AS db FROM students GROUP BY major ORDER BY db DESC, major')
            ->fetchAll();
    }
}
