<?php
class StudentRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function search(string $query): array
    {
        $sql = 'SELECT * FROM students';
        $values = [];
        if ($query !== '') {
            $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $sql .= " WHERE name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!'";
            $values = [$pattern, $pattern];
        }
        $statement = $this->database->prepare($sql . ' ORDER BY name, id');
        $statement->execute($values);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->database->prepare('SELECT * FROM students WHERE id = ?');
        $statement->execute([$id]);
        $student = $statement->fetch();
        return $student === false ? null : $student;
    }

    public function create(array $student): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO students (name, email, phone, department) VALUES (:name, :email, :phone, :department)'
        );
        $student['phone'] = $student['phone'] === '' ? null : $student['phone'];
        $this->save($statement, $student);
    }

    public function update(int $id, array $student): bool
    {
        $statement = $this->database->prepare(
            'UPDATE students SET name = :name, email = :email, phone = :phone, department = :department WHERE id = :id'
        );
        $student['phone'] = $student['phone'] === '' ? null : $student['phone'];
        $this->save($statement, $student + ['id' => $id]);
        return $statement->rowCount() > 0 || $this->find($id) !== null;
    }

    private function save(PDOStatement $statement, array $values): void
    {
        try {
            $statement->execute($values);
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new DuplicateEmailException('That student email is already registered.', 0, $exception);
            }
            throw $exception;
        }
    }

    public function delete(int $id): bool
    {
        $statement = $this->database->prepare('DELETE FROM students WHERE id = ?');
        $statement->execute([$id]);
        return $statement->rowCount() > 0;
    }
}
