<?php

class homeController extends Controller
{
    
    public function index()
    {
    
        $this->carregarTemplate('/home/home');

    }

    public function student()
    {
        unset($_SESSION['success']);
    }

    public function professor()
    {
        unset($_SESSION['success']);
    }

    public function admin()
    {
        unset($_SESSION['success']);


        $this->carregarTemplate('/home/admin');
    }

}