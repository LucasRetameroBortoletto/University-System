<?php

class submissionService
{
    private $submissionModel;
    private $activityService;
    private $enrollService;
    private $courseService;
    private $activityModel;
    private $fileService;
    public function __construct()
    {
        $this->submissionModel = new submissionModel();
        $this->activityService = new activityService();
        $this->enrollService = new enrollService();
        $this->activityModel = new activityModel();
        $this->courseService = new courseService();
        $this->fileService = new fileService();
    }

    public function verificaEntrega($id)
    {
        $user_id = $_SESSION['user_info']['id'];//capturando id do usuario

        //verificando o id
        $check_id = $this->activityService->verificaAtividadeId($id); //verifica o tipo do id e se a atividade existe
        if(!empty($check_id))
        {
            return [
                "erro"=>$check_id
            ];
        }
        //Verificando se a atividade é realmente do mesmo curso em que o usuario está matriculado
        //pegando id do curso pelo id/informações da atividade
        $atividade_dados = $this->activityModel->findById($id);
        $curso_id_activity = $atividade_dados['course_id'];

        if(!$this->enrollService->getIfStudentInMatricula($user_id))//Testando se o usuario está matriculado em um curso
        {
            return [
                "erro"=>"Impossivel enviar uma atividade sem estar vinculado a um curso"
            ];
        }
            
        $enroll_dados = $this->enrollService->getInfoEnrollByUserId($user_id);
        $curso_id_by_enroll = $enroll_dados['course_id'];
        //capturando o id do curso pelas informações do usuario em sua matricula
        if($curso_id_by_enroll != $curso_id_activity) //comparando se o curso da atividade é o mesmo curso em que o usuario se matriculou 
        {
            return [
                "erro"=>"Esta atividade não está disponivel no momento"
            ];
        }

        $submit_check = $this->submissionModel->checkSubmission($user_id, $id);
        if($submit_check === true)
        {
            return ["erro"=>"Parece que essa atividade já foi enviada"];
        }

        //due_date_validate
        $activity_dados = $this->activityModel->findById($id);
        $due_date_activity = $activity_dados['due_date'];

        //Para verificar o data, utiliza-se como default horario de America SP
        $time_zone = new DateTimeZone('America/Sao_Paulo'); 
        //Normalizando variavel data vinda do input em um objeto para o PHP
        $due_date_activity = new DateTimeImmutable($due_date_activity, $time_zone);
        //Capturando a data atual 
        $date_right_now = new DateTimeImmutable('now', $time_zone);

        if($due_date_activity < $date_right_now)
        {
            return ["erro"=> "Hmm..Parece que o prazo da atividade já expirou"];
        }
  
    }



    public function entrega($id, $dados)//metodo responsavel pela feat dos alunos façam as entregas da atividade
    {
        $erros = [];

        $check_submit = $this->verificaEntrega($id);
        
        $check_file = $this->fileService->checkFile($dados['file']);


        $erros = array_merge(
            (array) ($check_submit['erro'] ?? []),
            $check_file
        );
        
        if(empty($erros))
        {
            
            $save_file = $this->fileService->save_file($dados['file'], 'submissions');
            if($save_file === false)
            {
                $erros[] = "Um erro interno não permitiu que a atividade fosse enviada, aguarde alguns instantes e tente novamente"; 
            }else 
            {
                $dados['file'] = $save_file;

                try 
                {
                $this->submissionModel->makeSubmission($dados, $_SESSION['user_info']['id']);
                $success = "Entrega feita com sucesso";
                } catch (PDOException $e) {
                $error_db = "Erro: {$e->getMessage()}";
                }
            }


        }

        return [
            "erros"=>$erros,
            "success"=>$success ?? '',
            "error_db"=>$error_db ?? ''
        ];
    }


    public function getAll(bool $pendentes): array //devolve todas as devolutivas
    {
        $professor_id = $_SESSION['user_info']['id'];
        $curso_dados = $this->courseService->getCourseByProfessorId($professor_id);
        
        return $this->submissionModel->findAll($curso_dados['id'], $pendentes);
    }


    public function verificaDownloadAlunoFile($id_atividade, $id_student)//Verifica o acesso do professor para baixar o arquivo e caso tenha sucesso devolve o filename da atividade
    {
        $acesso = $this->verificaAcessoProfessor($id_atividade, $id_student);

        if(isset($acesso['erro']))
        {
            return $acesso;
        }else
        {
            //Se nao parar em nenhum verificação a função retorna o nome do arquivo
            $filename = $acesso['entrega']['file_url'];
            return [
            "arquivo"=>$filename
        ];
        }

    }

    public function submitGrade($grade, $id_atividade, $id_student)
    {
        //fazer verificação da nota

        if(!filter_var($grade, FILTER_VALIDATE_INT, true))
        {
            return [
                "erro"=>"Tipo de nota inválido, apenas numeros inteiros são permitidos"
            ];
        }
        if($grade < 0 || $grade > 100)
        {
            return [
                "erro"=>"A nota não pode ser maior que 100, nem menor que 0"
            ];
        }

        $acesso = $this->verificaAcessoProfessor($id_atividade, $id_student);

        if(isset($acesso['erro']))
        {
            return $acesso;
        }else
        {
            //Se nao parar em nenhuma verificação fazemos um update que na vdd é apenas uma atribuição da nota 
            try
            {
                $this->submissionModel->gradeUpdate($grade, $id_atividade, $id_student);
                return "Apenas parar de chorar"; //é literalmente isso, não tem erro
            }catch(PDOException $e)
            {
                return [
                    "error_db"=> "Erro: ". $e->getMessage()
                ];
            }
        
        }

    }


    private function verificaAcessoProfessor($id_atividade, $id_student)
    {
        $user_id = $_SESSION['user_info']['id'];//capturando id do usuario

        //verificando o id
        $check_id = $this->activityService->verificaAtividadeId($id_atividade); //verifica o tipo do id e se a atividade existe
        if(!empty($check_id))
        {
            return [
                "erro"=>$check_id
            ];
        }

        //Capturando dados do curso do professor pelo id registrado na seção
        $professor_curso_dados = $this->courseService->getCourseByProfessorId($user_id);

        if($professor_curso_dados === false)
        {
            return [
                "erro"=> "Impossivel baixar uma atividade sem pertencer a um curso"
            ];
        }

        $id_curso_by_professor_id = $professor_curso_dados['id'];

        $atividade_dados = $this->activityModel->findById($id_atividade);
        $atividade_course_id = $atividade_dados['course_id'];

        if($id_curso_by_professor_id !== $atividade_course_id)
        {
            return [
                "erro"=>"Parece que essa entrega não pertence ao seu curso"
            ];
        }

        $search_submission = $this->submissionModel->findSubmission($id_student, $id_atividade);
        if($search_submission === false)
        {
            return [
                "erro"=>"Verifique se essa entrega realmente existe"
            ];
        }

        return ["entrega"=>$search_submission];
    }
    

    public function validaSelect($filter_select)
    {
        if($filter_select !== 'NA' || $filter_select !== 'TD')
        {
            return true;
        }
    }



}