<?php

class activityService 
{
    private $courseService;
    private $activityModel;

    public function __construct()
    {
        $this->courseService = new courseService();
        $this->activityModel = new activityModel();
    }

    public function criarAtividade($dados_user_curso)
    {   
        $erros = [];

        $id_professor = $_SESSION['user_info']['id'];
        $dados_curso = $this->courseService->getCourseByProfessorId($id_professor);

        //fazer verificação dos campos ---> Criar metodo aqui 

        if($dados_curso === false)
        {
            $erros[] = "Não é possivel adicionar uma atividade sem possuir um curso vinculado";
        }else 
        {
            try
            {
                $this->activityModel->createActivity($dados_user_curso);    

            }catch(PDOException $e)
            {
                $error_db = "Erro: {$e->getMessage()}";
            }



        }


        return $result = [
            "erros"=>$erros
        ];
    }


}