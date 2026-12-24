<?php

class Core 
{
    public function __construct()
    {
        $this->run();
    }


    public function run() 
    {

        $parametros = array();

        if(isset($_GET['pag'])) //get['pag'] vem de router.php
        {
            $url = $_GET['pag'];
        }

        if(!empty($url))
        {
            $url = explode('/', $url);
            $controller = $url[0].'Controller';
            array_shift($url);

            if(!empty($url[0]))
            {
                $metodo = $url[0];
                array_shift($url);
            }else
            {
                //rota padrao caso o usuario envie apenas a classe/controller
                $metodo = 'index';
            }

            if(count($url) > 0)
            {
                //se algo ainda existir na url, oque sobra apenas pode ser os parametros
                $parametros = $url[0];
            }
            
        }else 
        {
            //rota padrão caso o usuario nao digite nada na URL
            $controller = 'homeController';
            $metodo = 'index';

        }

        $caminho = __DIR__ . '/../app/controllers/'.$controller.'.php';

        if(!file_exists($caminho) || !method_exists($controller,$metodo))
        {
            if(isset($_SESSION['user_info']))
            {
                $user_role = $_SESSION['user_info']['user_role'];
                header("Location: /home/{$user_role}");
                exit();
            }else
            {
                $controller = 'homeController';
                $metodo = 'index';
            }
        }


        if(Auth::verifyUser($controller, $metodo)) //verifica se o usuario esta autenticado e tem permissão para prosseguir em determinadas paginas
        {
            $c = new $controller; //instanciando a classe[esta é variavel, e muda dependendo da qual o usuario digitar]
            $c->{$metodo}($parametros);
        } else 
        {
            if(isset($_SESSION['user_info']))
            {
                $user_role = $_SESSION['user_info']['user_role'];
                header("Location: /home/{$user_role}");
                exit();
            }else
            {
                header("Location: /user/login");
                exit();
            }
        }
    

    }


}