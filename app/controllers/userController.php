<?php


class userController extends Controller
{
    private $service;

    public function __construct()
    {
        parent::__construct();
        $this->service = new userService();
        
    }


    public function login()
    {

    }

    public function cadastro()
    {
        $name = $_POST['name'] ?? '';
        $name = trim($name);
        $email = $_POST['email'] ?? '';
        $email = trim($email);
        $password = $_POST['password'] ?? '';
        $erros = [];

        $dados = ["email" => $email, "name" => $name, "password" => $password];
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            //chamando metodo em services
            $result = $this->service->cadastrarAluno($dados);

            if(!empty($result['erros']))
            {
                $erros = $result['erros'];
            }
            if(!empty($result['success']))
            {
                $_SESSION['success'] = $result['success'];
                header("Location: /user/login");
                exit();
            }
            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }
        }

        $dadosView = [
            "erros" => $erros,
            "name" => $name,
            "email"=>$email
        ];
        $this->carregarTemplate('/user/cadastro', $dadosView);
    }



}