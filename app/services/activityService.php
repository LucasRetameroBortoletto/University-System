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


//=============VALIDACÃO DE DADOS / ARQUIVO ======================================
    private function verificaCampos($dados): array
    {//Faz a validação de TITULO, DESCRIÇÃO, PRAZO E NOTA MAXIMA

        extract($dados); //Transformando a array enviada em variaveis
        $erros = [];

        if($title === '') //testand o campo title
        {
            $erros[] = 'O campo title não pode estar vazio';
        }else if(mb_strlen($title) < 5 || mb_strlen($title) > 120)
        {
            $erros[] = "O campo titulo deve conter ao menos 5 caracteres e no maximo 120";
        }else
        {
            if(preg_match("/[^\p{L}\p{N}\s'#+:().-]/u", $title))
            {
                $erros[] = "Caracteres especiais não permitidos em title";
            }
        }

        if($description === '')
        {
            $erros[] = "O campo descrição não deve estar vazio";
        }else if(mb_strlen($description) < 10 || mb_strlen($description) > 120)
        {
            $erros[] = "O campo titulo deve conter ao menos 10 caracteres e no maximo 1500";
        }

        //Para verificar o data, utiliza-se como default horario de America SP
        $time_zone = new DateTimeZone('America/Sao_Paulo'); 
        //Normalizando variavel data vinda do input em um objeto para o PHP
        $dateInput = new DateTimeImmutable($due_date, $time_zone);
        //Capturando a data atual 
        $date_right_now = new DateTimeImmutable('now', $time_zone);
        if($dateInput < $date_right_now)
        {
            $erros[] = "O prazo da atividade dever ser para alem do dia/hora atual";
        }


        if($max_grade < 0 || $max_grade > 0)
        {
            $erros[] = "Nota max deve variar entre 0 e 100 pontos";
        }else if(!filter_var($max_grade, FILTER_VALIDATE_INT))
        {
            $erros[] = "Nota maxima deve corresponder a numero inteiro";
        }


        //Validações do arquivo enviado
        


        $result = [
            'erros'=>$erros
        ];
        return $result;
    }



//=========================================================================
    public function criarAtividade($dados_user_curso)
    {   
        $erros = [];

        $id_professor = $_SESSION['user_info']['id'];
        $dados_curso = $this->courseService->getCourseByProfessorId($id_professor);

        //fazer verificação dos campos ---> Criar metodo aqui 

        $checkCampos = $this->verificaCampos($dados_user_curso);//Faz a verificação dos inputs de texto. A atribuição e validação do arquivo é feita pelo método seguinte

        //Fazer validação e armazenamento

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
            "erros"=>$erros,
            "error_db"=>$error_db ?? ''
        ];
    }


}