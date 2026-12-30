<?php

class Database
{
    protected $connection;

    public function connect()
    {
        if (!$this->connection) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $port = (int)(getenv('DB_PORT') ?: 3306);
            $database = getenv('DB_DATABASE') ?: 'hotflix';
            $username = getenv('DB_USERNAME') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: '';

            $this->connection = mysqli_init();
            if (!mysqli_real_connect(
                $this->connection,
                $host,
                $username,
                $password,
                $database,
                $port
            )) {
                die('Connection failed: ' . mysqli_connect_error());
            }

            mysqli_set_charset($this->connection, 'utf8mb4');
        }

        return $this->connection;
    }

    public function close()
    {
        if ($this->connection) {
            mysqli_close($this->connection);
            $this->connection = null;
        }
    }
}
