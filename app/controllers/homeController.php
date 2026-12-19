<?php

class homeController extends Controller
{
    
    public function index() //Pagina principal do site caso não tenha nenhum Login
    {
    
        $this->carregarTemplate('/home/home');

    }
        //Em sequencia a home de cada nivel de login .OBS: O auth.php se vira dno bloqueio das rotas depois, don't worry about it 
    public function student()
    {
        unset($_SESSION['success']);


        $this->carregarTemplate('/home/student');
    }

    public function professor()
    {
        unset($_SESSION['success']);


        $this->carregarTemplate('/home/professor');
    }

    public function admin()
    {
        unset($_SESSION['success']);


        $this->carregarTemplate('/home/admin');
    }

}