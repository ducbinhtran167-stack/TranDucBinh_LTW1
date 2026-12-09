<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Student.php";
class StudentDAO
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $students = [];

        while ($row = $result->fetch_assoc()) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"];
            $students[] = $student;
        }

        return $students;
    }
    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            return null;
        }

        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];

        return $student;
    }
    public function existsByCode(string $studentCode, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $sql = "SELECT id FROM students WHERE studentcode = ? AND id != ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $studentCode, $excludeId);
        } else {
            $sql = "SELECT id FROM students WHERE studentcode = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $studentCode);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students(studentcode, fullname, phone, gender) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender
        );
        return $stmt->execute();
    }
    public function update(Student $student): bool
    {
        $sql = "UPDATE students SET studentcode = ?, fullname = ?, phone = ?, gender = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender,
            $student->id
        );
        return $stmt->execute();
    }
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}