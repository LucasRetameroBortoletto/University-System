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

        $email = $_POST['email'] ?? '';
        $email = trim($email);
        $password = $_POST['password'] ?? '';
        $password = trim($password);
        $erros = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $dados = ["email"=>$email,"password"=>$password];
            $result = $this->service->login($dados); //chama services trazendo os dados do usuario

            if(isset($result['erros']))
            {
                $erros = $result['erros'];
            }
            if(($result['success'] ?? false) === true)
            {
                //dependendo do login o usuario sera redirecionado para uma tela home diferente user/professor/admin
                $users = ['student', 'professor', 'admin'];
                foreach($users as $u)
                {
                    if($result['user_role'] === "{$u}")
                    {
                        header("Location: /home/{$u}");
                        $_SESSION['success'] = "Login realizado com sucesso";
                        exit();
                    }

                }
            }
        }

            $dadosView = [
                "email" => $email,
                "erros" => $erros
            ];
            $this->carregarTemplate('/user/login', $dadosView);
    }

    public function cadastro()
    {
        $name = $_POST['name'] ?? '';
        $name = trim($name);
        $email = $_POST['email'] ?? '';
        $email = trim($email);
        $password = $_POST['password'] ?? '';
        $erros = [];

        $dados = ["email" => $email, "name" => $name, "password" => $password,];
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            //chamando metodo em services
            $result = $this->service->cadastrarStudent($dados);

            if(!empty($result['erros']))
            {
                $erros = $result['erros'];
            }
            if(!empty($result['success']))
            {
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

    public function cadastroAdmin()
    {
        $name = $_POST['name'] ?? '';
        $name = trim($name);
        $email = $_POST['email'] ?? '';
        $email = trim($email);
        $password = $_POST['password'] ?? '';
        $user_role = $_POST['user_role'] ?? ''; //input tipo de conta, admin ou professor

        $erros = [];
        $success = '';

        $dados = ["email" => $email, "name" => $name, "password" => $password, "user_role"=>$user_role];
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            //chamando metodo em services
            $result = $this->service->cadastrarAdmin($dados);

            if(!empty($result['erros']))
            {
                $erros = $result['erros'];
            }
            if(!empty($result['success']))
            {
                $success = "Conta criada com sucesso";
                $name='';$email='';
            }
            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }
        }

        $dadosView = [
            "success"=>$success,
            "erros" => $erros,
            "name" => $name,
            "email"=>$email
        ];

        $this->carregarTemplate('/user/cadastroAdmin', $dadosView);
    }


        public function alterarSenha()
    {
        $senhaAtual = $_POST['senhaAtual'] ?? '';
        $novaSenha1 = $_POST['novaSenha1'] ?? '';
        $novaSenha2 =  $_POST['novaSenha2'] ?? '';
        $erros = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $dados_user_password = [
                'senhaAtual' => $senhaAtual,
                'novaSenha1' => $novaSenha1,
                'novaSenha2' => $novaSenha2
            ];

            $result = $this->service->changePassword($dados_user_password);

            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }
        }
        $dados = [
            "erros" => $result['erros'] ?? ''
        ];

        $this->carregarTemplate('/user/alterarSenha', $dados);
    }

    public function logout()
    {
        $this->carregarTemplate('/user/logout');
    }

}