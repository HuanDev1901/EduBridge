<?php
class Controller 
{

    public function model($model)
    {
        $modelPath = str_replace('\\', '/', $model);
        require_once "./app/Models/" . $modelPath . ".php";

        $className = basename($modelPath);
        return new $className;
    }



    public function view($view, $data = [])
    {
        extract($data); //Đổi key mảng thành biến
        require_once "./app/Views/" . $view . ".php";
    }



    public function library($library, $data = [])
    {
        extract($data);
        require_once "./app/Library/" . $library;
    }
}
