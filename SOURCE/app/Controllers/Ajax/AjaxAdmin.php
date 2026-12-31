<?php

class AjaxAdmin extends Controller
{


    private $model;



    public function __construct()
    {
        $this->model = $this->model('Admin/Class_teacherModel');
    }
    public function index() {}
}
