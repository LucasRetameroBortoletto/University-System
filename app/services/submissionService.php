<?php

class submissionService
{
    private $submissionModel;
    private $activityService;
    private $enrollService;
    private $activityModel;
    private $fileService;
    public function __construct()
    {
        $this->submissionModel = new submissionModel();
        $this->activityService = new activityService();
        $this->enrollService = new enrollService();
        $this->activityModel = new activityModel();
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



    public function entrega($id, $dados)
    {
        $erros = [];

        $check_submit = $this->verificaEntrega($id);
        
        $check_file = $this->fileService->checkFile($dados['file']);

        if(!empty($check_submit))
        {
            
            $erros[] = $check_submit;
            
        }else
        if(!empty($check_file))
        {
            $erros[] = $check_file;
        }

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

    



}