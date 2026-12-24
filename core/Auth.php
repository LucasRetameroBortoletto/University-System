<?php

//Este arquivo tem a função de verificar se o osuario esta autenticado, e portanto, se tem permissão para navegar entre o projeto


class Auth 
{
    public static function verifyUser($controller,$metodo): bool
    {
        $public = [
            "homeController" => ["index"],
            "errorController" => ["error_db"],
            "userController" => ["login", "cadastro", "logout"]
        ];

        $public_student = [
            "homeController" => ["student"],
            "enrollmentController" => ["matricula", "inscrever"],
            "activityController" => ["exibir", "detalhesAtividade", "download"],
            "submissionController" => ["enviar"],
            "userController" => ["alterarSenha", "logout"],
            "errorController" => ["error_db"]
        ];

        $public_professor = [
            "homeController" => ["professor"],
            "activityController" => ["criarAtividade"],
            "submissionController" => ["exibir", "download", "devolutiva"],
            "userController" => ["alterarSenha", "logout"],
            "errorController" => ["error_db"]
        ];

        $public_admin = [
            "homeController" => ["admin"],
            "userController" => ["cadastroAdmin", "alterarSenha", "logout"],
            "courseController" => ["criarCurso", "exibirCursos", "editarCurso", "detalhesCurso", "excluirCurso"],
            "errorController" => ["error_db"]
        ];

        if(!isset($_SESSION['user_info']))
        {
            if(isset($public[$controller]))
            {
                if(in_array($metodo, $public[$controller], true))
                {
                    return true;
                } else
                {
                    return false;
                }
            } else
            {
                return false;
            }
        }else
        {
            if($_SESSION['user_info']['user_role'] === 'student')
            {
                if(isset($public_student[$controller]))
                {
                    if(in_array($metodo, $public_student[$controller], true))
                    {
                        return true;
                    } else
                    {
                        return false;
                    }
                } else
                {
                    return false;
                }
            }

            if($_SESSION['user_info']['user_role'] === 'professor')
            {
                if(isset($public_professor[$controller]))
                {
                    if(in_array($metodo, $public_professor[$controller], true))
                    {
                        return true;
                    } else
                    {
                        return false;
                    }
                } else
                {
                    return false;
                }
            }

            if($_SESSION['user_info']['user_role'] === 'admin')
            {
                if(isset($public_admin[$controller]))
                {
                    if(in_array($metodo, $public_admin[$controller], true))
                    {
                        return true;
                    } else
                    {
                        return false;
                    }
                } else
                {
                    return false;
                }
            }

            return false;
        }

       
    }



}