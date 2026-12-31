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

    public function query($sql)
    {
        $this->connectIfNeeded();


        $result = mysqli_query($this->connection, $sql);

        if (!$result) {
            die('Query failed: ' . mysqli_error($this->connection));
        }

        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
        return $data;
    }

    public function update($sql)
    {
        $this->connectIfNeeded();

        if (!mysqli_query($this->connection, $sql)) {
            die('Update failed: ' . mysqli_error($this->connection));
        }

        return mysqli_affected_rows($this->connection);
    }

    public function delete($sql)
    {
        $this->connectIfNeeded();

        if (!mysqli_query($this->connection, $sql)) {
            die('Delete failed: ' . mysqli_error($this->connection));
        }

        return mysqli_affected_rows($this->connection);
    }

    public function insert($sql)
    {
        $this->connectIfNeeded();

        if (!mysqli_query($this->connection, $sql)) {
            die('Insert failed: ' . mysqli_error($this->connection));
        }

        return mysqli_insert_id($this->connection);
    }
}
