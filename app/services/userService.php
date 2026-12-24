<?php

class userService 
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new userModel();
    }

//===========================================================================================
    public function cadastrarStudent($dados)
    {
        $erros = [];
        $success = "";
        $error_db = "";
        extract($dados);
        $user_role = 'student';
        //validando nome
        if(mb_strlen($name) < 4 || mb_strlen($name) > 120)
        {
            $erros[] = "Adicione um nome válido (min: 4 caracteres, max:120)";
        }elseif(preg_match("/[^\p{L}\s'-]/u" , $name))// Permite apenas letras (com acento), espaços, hífen e apóstrofo
        {   
             $erros[] = "Caracteres inválidos em nome";
        }
        //validando email
        if($email === '')
        {
            $erros[] = "Campo email é obrigatorio";
        }elseif(mb_strlen($email) > 255)
        {
            $erros[] = "Tamanho em email inválido";
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $erros[] = "Fomato de email inválido";
        }elseif($this->userModel->userInfo($email))
        {
            $erros[] = "Este email já está cadastrado";
        }

        //validando senha
        if(mb_strlen($password) < 4)
        {
            $erros[] = "Senha precisa ter o minímo 4 caracteres";
        }elseif(mb_strlen($password) > 255)
        {
            $erros[] = "Senha pode ter ao maximo 255 caracteres";
        }

        //Cadastradando usuario
        if(empty($erros))
        {   
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try
            {
                $this->userModel->register($name,$email,$hash,$user_role);
                $success = "Conta criada com sucesso faça login para continuar";
            }catch (PDOException $e)
            {
                $error_db = "Erro:". $e->getMessage();
            }
        }

        $result = [
            "erros" => $erros,
            "success" => "$success",
            "error_db" => $error_db

        ];

        return $result;
    }


    //Login 
    public function login($dados)
    {
        $erros = [];
        $success = [];
        extract($dados);
        if($this->userModel->userInfo($email))
        {
            $userDados = $this->userModel->userInfo($email);

            if(!password_verify($password, $userDados['password']))
            {
                $erros[] = "Email ou senha incorretos";
            }else
            {
                $success = true;
                $_SESSION['user_info'] = $userDados;
            }
        }else 
        {
            $erros[] = "Email ou senha incorretos";
        }

        $result = [
            "user_role"=>$userDados['user_role'] ?? '',
            "erros"=>$erros,
            "success"=>$success
        ];
        return $result;

    }

    public function cadastrarAdmin($dados)
    {
        $erros = [];
        $success = "";
        $error_db = "";
        extract($dados);
        //validando nome
        if(mb_strlen($name) < 4 || mb_strlen($name) > 120)
        {
            $erros[] = "Adicione um nome válido (min: 4 caracteres, max:120)";
        }elseif(preg_match("/[^\p{L}\s'-]/u" , $name))// Permite apenas letras (com acento), espaços, hífen e apóstrofo
        {   
             $erros[] = "Caracteres inválidos em nome";
        }
        //validando email
        if($email === '')
        {
            $erros[] = "Campo email é obrigatorio";
        }elseif(mb_strlen($email) > 255)
        {
            $erros[] = "Tamanho em email inválido";
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $erros[] = "Fomato de email inválido";
        }elseif($this->userModel->userInfo($email))
        {
            $erros[] = "Este email já está cadastrado";
        }

        //validando senha
        if(mb_strlen($password) < 4)
        {
            $erros[] = "Senha precisa ter o minímo 4 caracteres";
        }elseif(mb_strlen($password) > 255)
        {
            $erros[] = "Senha pode ter ao maximo 255 caracteres";
        }

        //validando option/select
        if($user_role === 'select')
        {
            $erros[] = "Selecione um tipo de conta";
        }

        //Cadastradando usuario
        if(empty($erros))
        {   
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try
            {
                $this->userModel->register($name,$email,$hash,$user_role);
                $success = "Conta criada com sucesso faça login para continuar";
            }catch (PDOException $e)
            {
                $error_db = "Erro:". $e->getMessage();
            }
        }

        $result = [
            "erros" => $erros,
            "success" => "$success",
            "error_db" => $error_db

        ];

        return $result;
    }

    public function getProfessores(): array
    {
        $professores = $this->userModel->findFreeProfessors();
        return $professores;
    }

    public function getUsersById($id): array | bool //apenas id,nome,user_role
    {
        $user = $this->userModel->findById($id);
        return $user;
    }

    public function changePassword($dados)
    {       extract($dados);
        
            $userDados = $this->getUsersById($_SESSION['user_info']['id']);
            $password = $userDados['password']; //captura a senha do usuario logado

            if(!password_verify($senhaAtual, $password))
            {
                $erros[] = "Verifique a senha atual";
            } elseif(mb_strlen($novaSenha1) < 5 || mb_strlen($novaSenha2) < 5)
            {
                $erros[] = "Nova senha deve ter ao minimo 5 caracteres";
            }elseif($novaSenha1 !== $novaSenha2)
            {
                $erros[] = "Verifique novaSenha[#]";
            }


            if(empty($erros)) 
            {
                $hash_password = password_hash($novaSenha1, PASSWORD_DEFAULT);
                try 
                {
                $this->userModel->changeUserInfo($_SESSION['user_info']['id'],$hash_password, 'password');
                } catch (PDOException $e) 
                {
                    return $error_db = "Erro: " . $e ->getMessage();
                }
            }
        
        return  [
            'erros' => $erros ?? '',
            'error_db'=>$error_db ?? ''
        ];

    }
}