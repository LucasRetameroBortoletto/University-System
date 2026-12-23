<?php

class submissionController extends Controller
{
    private $submissionService;
    private $fileService;

    public function __construct()
    {
        parent::__construct();
        $this->submissionService = new submissionService();
        $this->fileService = new fileService();
    }

    public function enviar($id)
    {
        $dados_user_submit = [
            "id"=>$id, "description"=>$_POST['description'] ?? '',"file"=>$_FILES['file'] ?? ''
        ];

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {

            $result = $this->submissionService->entrega($id, $dados_user_submit);
        
            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }
        }

        
        $dadosView = [
            'success'=>$result['success'] ?? '',
            'erros'=>$result['erros'] ?? '',
            'description'=>$dados_user_submit['description'] ?? '',
            'id'=>$id
        ];

        $this->carregarTemplate('/submission/enviar', $dadosView);
    }

    public function exibir() 
    {
        $dadosView = [];
        $dadosView = $this->submissionService->getAll();
        
        $this->carregarTemplate('/submission/exibir',['dados' => $dadosView]);
    }

    public function download($id_atividade) //Rota para fazer o dowload da atividade, opção presente em detalhes da atividade como link <a>
    {
        if($_SERVER['REQUEST_METHOD'] === 'GET')
        {
            $id_student = $_GET['student'] ?? '';
            $result = $this->submissionService->verificaDownloadAlunoFile($id_atividade, $id_student);
            //O metodo faz as verificações para baixar a atividade e retorna os erros, caso nao caia em nenhuma verificação o metodo retorna o nome do arquivp armazenado no banco de dados

            if(!empty($result['erro']))
            {
                $dadosView = [
                    "erro"=>$result['erro']
                ];
            }else 
            {
                $filename = $result['arquivo'];
                $result_download = $this->fileService->getDownloadFile($filename, 'activities');

                if($result_download['erro'] == true)
                {
                    $dadosView = [
                        "erro" => "Parece que um problema interno impediu o download do arquivo"
                    ];
                }else
                {
                    $dadosView = [
                        "erro" => "nice"
                    ];
                }
            }
        
        }

        $this->carregarTemplate('/submission/download', $dadosView ?? '');
    }

    public function devolutiva()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $id_atividade = $_POST['id_atividade'];
            $id_student = $_POST['id_student'];
            $grade = $_POST['grade'];

            $result = $this->submissionService->submitGrade($grade, $id_atividade, $id_student);

            if(!empty($result['erro']))
            {
                $dadosView = [
                    "erro"=>$result['erro']
                ];
            }else if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            } else 
            {
                $dadosView = [
                    "success"=>"Nota submetida com sucesso"
                ];
            }
        }

        $this->carregarTemplate('/submission/devolutiva', $dadosView ?? '');
    }



}

