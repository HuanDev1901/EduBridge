<?php


class HomeModel extends Model
{
    private $model;
    public function __construct()
    {
        $this->model = new Model();
    }
    public function getStaffList($table)
    {
        $sql = "SELECT * FROM $table";
        return $this->query($sql);
    }

}