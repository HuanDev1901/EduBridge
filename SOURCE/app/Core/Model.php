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
}
