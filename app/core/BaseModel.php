<?php
/**
 * Abstract Class BaseModel
 */
abstract class BaseModel
{
    protected PDO $conn;

    public function __construct(?PDO $db = null)
    {
        $this->conn = $db ?? Database::getConnection();
    }

    abstract protected function getTableName(): string;

    public function countAll(): int
    {
        $table = $this->getTableName();
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM {$table}");
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }
}
