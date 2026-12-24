<?php

//Classe usada para o envio de atividades pelo professor 


class activityController extends Controller
{
    private $activityService;
    private $fileService;

    public function __construct()
    {
        parent::__construct();
        $this->activityService = new activityService();
        $this->fileService = new fileService();
    }

    public function criarAtividade() //metodo para criar atividades
    {
        $title = $_POST['title'] ?? '';
        $title = trim($title);
        $description = $_POST['description'] ?? '';
        $description = trim($description);
        $due_date = $_POST['due_date'] ?? '';
        $max_grade = $_POST['max_grade'] ?? '';
        $file = $_FILES['file'] ?? '';
        

        //Toda essa etapa é feita pelo Service
        //validação dos campos --> retornar erros --> senão enviar para model --> caso de erros retorna os erros para o service, estes voltam para aqui e são despejados na página !=!=!= Erros do banco de dados são redirecionados para outra pagina e ficam armazenados em SESSION error_db (Tem que ser essa merda se não funciona sabe la deus pq)

        $dados_user_curso = ['title'=>$title,'description'=>$description,'due_date'=>$due_date,'max_grade'=>$max_grade, 'file'=>$file];

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {   
    
            $result = $this->activityService->criarAtividade($dados_user_curso);

            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }

            /*
            RF--> Verificar se professor possui algum curso vinculado
            ----> pesquisar como enviar/armazenar arquivos ( Atualmente criando as variaveis POST no Controller passar para array dados e em seguida terminar de fazer o service. Primeiro nivel de verificação já realizado, fazer metodo para verificar campos do usuario /// Result no controller devolvara 2 tipos de erro e 1 succes, lembrar de tratalos )
            RF--> Criar tela para add atividade a todos os alunos do curso (verificar o que uma atv precisa conter)
            RF--> Verificar com enviar um arquivo (link por esse metodo)
            RF--> Alunos podem ver atividade 
            RF--> Alunos podem enviar a atividade dentro do prazo 
            RF--> Professor pode ver envio e atribuir uma nota

            --> visualizar estudantes do curso
                */
        }

        $dadosView = [
            'success'=>$result['success'] ?? '',
            'erros'=>$result['erros'] ?? '',
            'dados'=>$dados_user_curso ?? ''
        ];
        $this->carregarTemplate('/activity/criar_atividade', $dadosView);

    }


    //Exibição das atividades para estudantes vinculados ao curso
    public function exibir()
    {
        $pendentes = ($_GET['filtro'] ?? 'AP') === 'AP';
        $dadosView = $this->activityService->getAtividades($pendentes);


        $this->carregarTemplate('/activity/exibir',['dados'=>$dadosView, 'pendentes'=>$pendentes,'devolutivas_notas'=>$devolutiva_notas ?? '']);
    }

    public function detalhesAtividade($id)
    {
        $result = $this->activityService->getAtividadeById($id);  

        if(!empty($result['erro_id']))
        {
            $dadosView = [
                "erro_id"=>$result['erro_id']
            ];
        }else
        {
            $dadosView = $result;
        }
        $this->carregarTemplate('/activity/detalhesAtividade', $dadosView);
    }


    public function download($id) //Rota para fazer o dowload da atividade, opção presente em detalhes da atividade como link <a>
    {
        if($_SERVER['REQUEST_METHOD'] === 'GET')
        {
            $result = $this->activityService->verificaAcessoAtividade($id);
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

        $this->carregarTemplate('/activity/download', $dadosView ?? '');
    }



}