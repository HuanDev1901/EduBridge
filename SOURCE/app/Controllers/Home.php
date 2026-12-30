<?php

class Home extends Controller
{


    private $model;
    


    public function __construct()
    {
        $this->model = $this->model('HomeModel');
    }
    public function index()
    {

        $a = $this->model->getStaffList('role');
        $a2 = $this->model->getStaffList('role');


        $sub = [
            'calculateMovieRevenue' => $a,
            'calculateMovieRevenue2' => $a2
        ];

        $this->view('layout/home', ['content' => 'home/index','sub' => $sub]);

    }



}
