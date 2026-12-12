<?php
class StudentRepository
{
    public function __construct(private PDO $database)
    {
    }

    public const SORTS = [
        'name' => 'name ASC, id ASC',
        'newest' => 'created_at DESC, id DESC',
    ];

    public function departments(): array
    {
        return $this->database->query('SELECT DISTINCT department FROM students ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);
    }

    private function searchFilter(string $query, string $department): array
    {
        $conditions = [];
        $values = [];
        if ($query !== '') {
            $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $conditions[] = "(name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!' OR department LIKE ? ESCAPE '!')";
            $values = [$pattern, $pattern, $pattern];
        }
        if ($department !== '') {
            $conditions[] = 'department = ?';
            $values[] = $department;
        }
        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $values];
    }

    public function countMatches(string $query, string $department): int
    {
        [$where, $values] = $this->searchFilter($query, $department);
        $statement = $this->database->prepare('SELECT COUNT(*) FROM students' . $where);
        $statement->execute($values);
        return (int) $statement->fetchColumn();
    }

    public function searchPage(string $query, string $department, string $sort, int $limit, int $offset): array
    {
        [$where, $values] = $this->searchFilter($query, $department);
        $order = self::SORTS[$sort] ?? self::SORTS['name'];
        $statement = $this->database->prepare(
            'SELECT * FROM students' . $where . ' ORDER BY ' . $order . ' LIMIT ? OFFSET ?'
        );
        foreach ($values as $index => $value) {
            $statement->bindValue($index + 1, $value, PDO::PARAM_STR);
        }
        $statement->bindValue(count($values) + 1, $limit, PDO::PARAM_INT);
        $statement->bindValue(count($values) + 2, $offset, PDO::PARAM_INT);
        $statement->execute();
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
