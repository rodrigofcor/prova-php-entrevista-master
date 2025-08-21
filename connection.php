<?php

class Connection {

    private $databaseFile;
    private $connection;

    public function __construct()
    {
        $this->databaseFile = realpath(__DIR__ . "/database/db.sqlite");
        $this->connect();
    }

    private function connect()
    {
        return $this->connection = new PDO("sqlite:{$this->databaseFile}");
    }

    public function getConnection()
    {
        return $this->connection ?: $this->connection = $this->connect();
    }

    public function query($query)
    {
        $result      = $this->getConnection()->query($query);

        $result->setFetchMode(PDO::FETCH_INTO, new stdClass);

        return $result;
    }

    public function prepare($sql)
    {
        return $this->getConnection()->prepare($sql);
    }

    public function lastInsertId(): string
    {
        return $this->getConnection()->lastInsertId();
    }

    public function updateUserColors(int $userId, array $colorIds): void
    {
        $stmt = $this->prepare("DELETE FROM user_colors WHERE user_id = ?");
        $stmt->execute([$userId]);

        if (!empty($colorIds)) {
            $stmt = $this->prepare("INSERT INTO user_colors (user_id, color_id) VALUES (?, ?)");

            foreach ($colorIds as $colorId) {
                if (is_numeric($colorId)) {
                    $stmt->execute([$userId, $colorId]);
                }
            }
        }
    }
}