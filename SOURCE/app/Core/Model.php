<?php

class Model extends Database
{
    public function __construct()
    {
        $this->connectIfNeeded();
    }

    private function connectIfNeeded()
    {
        if (!$this->connection) {
            $this->connect();
        }
    }

    public function query($sql, $throwOnError = false)
    {
        $this->connectIfNeeded();


        $result = mysqli_query($this->connection, $sql);

        if (!$result) {
            $error = 'Query failed: ' . mysqli_error($this->connection);
            if ($throwOnError) {
                throw new RuntimeException($error);
            }
            die($error);
        }

        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
        return $data;
    }

    public function update($sql, $throwOnError = false)
    {
        $this->connectIfNeeded();

        if (!mysqli_query($this->connection, $sql)) {
            $error = 'Update failed: ' . mysqli_error($this->connection);
            if ($throwOnError) {
                throw new RuntimeException($error);
            }
            die($error);
        }

        return mysqli_affected_rows($this->connection);
    }

    public function delete($sql, $throwOnError = false)
    {
        $this->connectIfNeeded();

        if (!mysqli_query($this->connection, $sql)) {
            $error = 'Delete failed: ' . mysqli_error($this->connection);
            if ($throwOnError) {
                throw new RuntimeException($error);
            }
            die($error);
        }

        return mysqli_affected_rows($this->connection);
    }

    public function insert($sql, $throwOnError = false)
    {
        $this->connectIfNeeded();

        if (!mysqli_query($this->connection, $sql)) {
            $error = 'Insert failed: ' . mysqli_error($this->connection);
            if ($throwOnError) {
                throw new RuntimeException($error);
            }
            die($error);
        }

        return mysqli_insert_id($this->connection);
    }

    public function transaction(callable $callback)
    {
        $this->connectIfNeeded();

        if (!mysqli_begin_transaction($this->connection)) {
            throw new RuntimeException('Không thể bắt đầu giao dịch database.');
        }

        try {
            $result = $callback();
            mysqli_commit($this->connection);
            return $result;
        } catch (Throwable $error) {
            mysqli_rollback($this->connection);
            throw $error;
        }
    }
}
