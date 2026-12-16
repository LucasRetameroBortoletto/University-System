<?php 
class courseService 
{
    private $userModel;
    private $courseModel;

    public function __construct()
    {
        $this->userModel = new userModel();
        $this->courseModel = new courseModel();
    }
    public function criarCurso($dados)
    {

        $erros=[];$error_db='';$success=''; 
        extract($dados);

        if($name_course === '')
        {
            $erros[] = "Todos os campos devem estar prenchidos";
        }


        if((preg_match("/[^\p{L}\p{N}\s'#+:().-]/u" , $name_course)))
        {
            $erros[] = "Caracteres especiais não permitidos em nome do curso";
        }
        if(mb_strlen($name_course) > 120)
        {
            $erros[] = "Nome curso não pode ter mais de 120 caracteres";
        }
        if($this->courseModel->courseInfo($name_course))
        {
            $erros[] = "Este curso já existe !!";
        }

        
        if($description === '')
        {
            $erros[] = "O campo descrição deve estar prenchido";
        }elseif(mb_strlen($description) > 1500)
        {
            $erros[] = "Descrição não pode ter mais de 120 caracteres";
        }

        
        if($max_students < 1)
        {
            $erros[] = "Numero de estudantes deve ser maior que 1";
        }
        if(!filter_var($max_students, FILTER_VALIDATE_INT))
        {
            $erros[]="Apenas números inteiros são permitidos em limite de estudantes";
        }

        if($professor_select === 'select')
        {
            $dados['professor_select'] = null;
        }else
        {
            if(filter_var($professor_select, FILTER_VALIDATE_INT) === false || $professor_select < 1)
        {
            $erros[] = "ID de professor inválido (type: (int))";
        }else
        {   
            $userDados=$this->userModel->findById($professor_select);
            if($userDados == false)
            {
                $erros[] = "O professor selecionado não existe";
            }elseif($userDados['user_role'] !== 'professor')
            {
                $erros[] = "Apenas professores podem ser adicionados a um curso";
            }
        }
        }
        

        if(empty($erros))
        {
            try {
                $this->courseModel->createCourse($dados);
                $success = "Curso criado com sucesso, Curso: {$name_course}";
            } catch (PDOException $e)
            {
                $error_db = "Erro: {$e->getMessage()}";
            }
        }

        $result = [
            "erros"=>$erros,
            "error_db"=>$error_db,
            "success"=>$success
        ];
        return $result;

    }

    public function getCursos(): array //retorna todos os cursos, chave e valor 
    {
        return $this->courseModel->findAll();
    }

    

}