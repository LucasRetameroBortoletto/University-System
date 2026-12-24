<?php

class activityService 
{
    private $courseService;
    private $activityModel;
    private $fileService;
    private $enrollService;

    public function __construct()
    {
        $this->courseService = new courseService();
        $this->activityModel = new activityModel();
        $this->enrollService = new enrollService();
        $this->fileService = new fileService();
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
        }else if(mb_strlen($description) < 10 || mb_strlen($description) > 1500)
        {
            $erros[] = "O campo descrição deve conter ao menos 10 caracteres e no maximo 1500";
        }

        if($due_date === '')
        {
            $erros[] = "Selecione um prazo para atividade";
        }else 
        {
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
        }
        


        if($max_grade < 0 || $max_grade > 100)
        {
            $erros[] = "Nota max deve variar entre 0 e 100 pontos";
        }else if(filter_var($max_grade, FILTER_VALIDATE_INT) === false)
        {
            $erros[] = "Nota maxima deve corresponder a numero inteiro";
        }

        return $erros;
    }

    public function criarAtividade($dados_user_curso)
    {   
        $erros = [];

        //get/try get o curso do professor pelo seu id, caso não exista o erro é tratado a diante 
        $id_professor = $_SESSION['user_info']['id'];
        $dados_curso = $this->courseService->getCourseByProfessorId($id_professor);

        $checkCampos = $this->verificaCampos($dados_user_curso);//Faz a verificação dos inputs de texto. A atribuição e validação do arquivo é feita pelo método seguinte

        //Fazer validação do arquivo enviado e retorna os erros
        $checkFile = $this->fileService->checkFile($dados_user_curso['file']);

        //Capturando as validações (nice++)
        if($dados_curso === false)//PDO retorna false caso não encontre o id correspondente na tabela (logo ele nao está vinculado a um curso)
        {
            $erros[] = "Não é possivel adicionar uma atividade sem possuir um curso vinculado";
        }

        // Junta todos os erros em uma única lista plana
        $erros = array_merge(
            $erros, $checkCampos, $checkFile
        );

        if (empty($erros)) {

            //try to save the file, if something went wrong the method returns false
            $filename = $this->fileService->save_file($dados_user_curso['file'], 'activities');

            if($filename === false)
            {
                $erros[] = "Falha interna ao salvar o arquivo, aguarde alguns instantes";
            } else 
            {   //renomeia após sanitização
                $dados_user_curso['file'] = $filename;

                try 
                {
                $this->activityModel->createActivity($dados_user_curso, $dados_curso['id']);
                $success = "Atividade criada com sucesso";
                } catch (PDOException $e) {
                $error_db = "Erro: {$e->getMessage()}";
                }
            }
        }

        return [
                'erros'=>$erros,
                'error_db'=>$error_db ?? '',
                'success'=>$success ?? ''
            ];
    }


    public function verificaAtividadeId($id)
    { //Checa se o id está correto e é existentente no banco de dados neste caso (Tabela acitivities)
        if(!filter_var($id, FILTER_VALIDATE_INT))
        {
            $erroId[] = "Tipo de id inválido";
        }else 
        {   
            $curso=$this->activityModel->checkExistsById($id);
            if($curso === false)
            {
                $erroId[] = "Não foi possivel encontrar o ID";
            }
        }
        return $erroId ?? [];
    }


    //Traz os dados especificos de uma atividade pelo ID desta, a verificação do id enviado via GET é feita pelo metodo de cima (é pra ta em cima né, vai saber)
    public function getAtividadeById($id)
    {   
        $check_id = $this->verificaAtividadeId($id);//check Id apenas retorna erros 
        if(empty($check_id))
        {
            $dados_atividade = $this->activityModel->findById($id);
            return $dados_atividade;
        }else 
        {
            return [
                'erro_id'=>$check_id
            ];
        }

    }   



    public function getAtividades($pendentes) //Busca todas as atividades no banco de dados 
    {
        $student_id = $_SESSION['user_info']['id'];

        $course_dados = $this->enrollService->getInfoEnrollByUserId($student_id);
        $course_id = $course_dados['course_id'];

        return $this->activityModel->findAll($pendentes,$student_id,$course_id);
    }


    public function verificaAcessoAtividade($id)//Metodo para fazer as verificações. O download acontece após todas as verficações em outro metodo. Este tambem retorna o nome do arquivo caso nao falhar nas verificações
    {
        $user_id = $_SESSION['user_info']['id'];//capturando id do usuario

        //verificando o id
        $check_id = $this->verificaAtividadeId($id); //verifica_Id apenas retorna erros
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
                "erro"=>"Impossivel baixar uma atividade sem estar vinculado a um curso"
            ];
        }
            
        $enroll_dados = $this->enrollService->getInfoEnrollByUserId($user_id);
        $curso_id_by_enroll = $enroll_dados['course_id'];
        //capturando o id do curso pelas informações do usuario em sua matricula
        if($curso_id_by_enroll != $curso_id_activity) //comparando se o curso da atividade é o mesmo curso em que o usuario se matriculou 
        {
            return [
                "erro"=>"Parece que esse material não está disponivel no momento"
            ];
        }

        //Se nao parar em nenhum verificação a função retorna o nome do arquivo
        $filename = $atividade_dados['file_url'];
        return [
         "arquivo"=>$filename
        ];
    }


}