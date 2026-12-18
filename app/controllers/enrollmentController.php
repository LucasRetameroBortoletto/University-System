<?php

class enrollmentController extends Controller
{
    private $courseService;

    private $enrollService;

    public function __construct()
    {
        parent::__construct();
        $this->courseService = new courseService();
        $this->enrollService = new enrollService();
    }

    public function matricula()
    {
        $dados = $this->courseService->getCursos(); //Exibição de cursos {Apenas mostra, usado para o usuario se matricular tambem}

        // bloqueando a opção de realizar matricula caso o usuario já estiver matriculado
        // $checkUser = $this->enrollService->getIfStudentInMatricula($_SESSION['user_info']['id']);
        // if($checkUser)
        // {
        //     $hide_enroll_user = true ;
        // }
        

        $dadosView = [
            'dados'=>$dados ,
            'hide_enroll_user'=> $hide_enroll_user ?? false    
        ];
        $this->carregarTemplate('/enrollment/exibir_cursos', $dadosView);
    }


    public function inscrever() // "Criação da matricula de fato" 
    {
        $dadosView = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $id_curso = $_POST['id_curso'];
            //quando botao de matricula for clicado, primeiro passo verificar se o curso de fato existe, em seguida se o numero de vagas não estão lotadas, apesar da opção de matricular-se ficar oculta na tela de exibição

            $courseDados=$this->courseService->getCursoById($id_curso); //ja faz a verificação do ID, traz dados caso id correto

            
            if(!empty($courseDados['erroId']))
            {
                $erros = $courseDados['erroId'];
            }else
            {   //Traz as informações da matricula incluindo o calculo de qtd de matriculas restantes
            //Isso aqui faz oque ta no comentario do metodo, adicionando a verificação para caso o usuário já estiver matriculado 
                $matDados = $this->enrollService->getCountMatriculas($id_curso);
                if($matDados['num_matriculas_restantes'] <= 0)
                {
                    $erros[] = "O numero max de matriculas já foi atingido";
                }else
                {   $id_user = $_SESSION['user_info']['id'];

                    $check = $this->enrollService->getIfStudentInMatricula($id_user);
                    if($check)
                    {
                        $erros[] = "Você já está matriculado em um curso";
                    }else
                    {
                        //cria a matricula de fato
                        $result = $this->enrollService->criaMatricula($id_curso, $id_user);
                        if(!empty($result['error_db'])) //tratando PDO exeception
                        {
                            header("Location: /error/error_db"); //Tem que ser tudo error_db ,por algum motivo se trocar em qualquer lugar não funciona (to falando das variaveis dentro de SERVICEs)
                            $_SESSION['error_db'] = $result['error_db'];
                            exit(); 
                        }else 
                        {
                            $success = "Matricula criada com sucesso";
                        }
                        }
                }

            }

        }else 
        {   //Se a pagina for carregado colocando o link na url ao invés do botão explicito em ver cursos/matricula
            if($_SERVER['REQUEST_METHOD'] === 'GET')
            {
                $erros[] = "Para se matricular em um curso acesse VER CURSOS em home"; 
            }
        }

        $dadosView = [
            "success"=>$success ?? '',
            "erros"=>$erros ?? [],
        ];
        $this->carregarTemplate('/enrollment/inscrever', $dadosView);
    }





}