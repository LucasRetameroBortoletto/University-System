<?php 
class courseService 
{
    private $userModel;
    private $courseModel;

    private $enrollService;

    public function __construct()
    {
        $this->userModel = new userModel();
        $this->courseModel = new courseModel();
        $this->enrollService = new enrollService();
    }

    //usado para validar os campos prenchidos em criar e atualizar cursos
    public function verificaCampos($dados, $idAtual = null) //O id apenas é utilizado em edição, condicionais para {== , !== null [PARA O 'IDATUAL']}são utilizados como separação para cada caso (criação e edição); 
    {
        $erros=[];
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
        $cursoExistente = $this->courseModel->findByName($name_course);
        if($cursoExistente && ($idAtual === null || (int) $cursoExistente['id'] !== (int) $idAtual))
        {
            $erros[] = "Este curso já existe !!";
        }

        
        if($description === '')
        {
            $erros[] = "O campo descrição deve estar prenchido";
        }elseif(mb_strlen($description) > 1500)
        {
            $erros[] = "Descrição não pode ter mais de 1500 caracteres";
        }

        
        if($max_students < 1)
        {
            $erros[] = "Numero de estudantes deve ser maior que 1";
        }
        if(!filter_var($max_students, FILTER_VALIDATE_INT))
        {
            $erros[]="Apenas números inteiros são permitidos em limite de estudantes";
        }

        if($professor_select !== null) //Este é limpo/tratado antes da chamada da função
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
        return $erros;


    }

    
    public function criarCurso($dados)
    {
        $erros = []; $error_db = ''; $success = '';
        if($dados['professor_select'] === 'select') //para caso nenhum professor seja selecionado, se não o db reclama, pelo menos tem um tela especial para ele (se chegar nessa tela lascou {alegria})
        {
            $dados['professor_select'] = null;
        }

        $erros = $this->verificaCampos($dados);

        //Quando erros resolvidos 
        if(empty($erros))
        {
            try {
                $this->courseModel->createCourse($dados);
                $success = "Curso criado com sucesso, Curso: {$dados['name_course']}";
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


    //EDIÇÃO DE CURSO --> When method request == post 
    public function editarCurso($dados)
    {
        $erros = []; $error_db = ''; $success = '';
        if($dados['professor_select'] === 'select') //para caso nenhum professor seja selecionado (vinculado);
        {
            $dados['professor_select'] = null;
        }

        $erros = $this->verificaCampos($dados, $dados['id']);

        //Testando se o numero de matriculas maximo atendem a quantidade de alunos ja matriculados neste curso
        $enroll_dados_now = $this->enrollService->getCountMatriculas($dados['id']); 
        //buscando dados da matricula  atualmente
        $num_matriculas_now = $enroll_dados_now['num_matriculas_atual'];
        if($num_matriculas_now > $dados['max_students'])
        {
            $erros[] = "O numero de alunos ja matriculados ultrapassam o limite da tentativa de update -->Este deve ser maior que -->numero-atual: {$num_matriculas_now}";
        }
    
        
        //Para quando erros tratados
        if(empty($erros))
        {
            try {
                $this->courseModel->updateCourse($dados);
                $success = "Curso editado com sucesso, Curso: {$dados['name_course']}";
            } catch (PDOException $e)
            {
                $error_db = "Erro: {$e->getMessage()}";
            }
        }

        $result = [
            "name_course"=>$dados['name_course'],
            "max_students"=>$dados['max_students'],
            "description"=>$dados['description'],
            "erros"=>$erros,
            "error_db"=>$error_db,
            "success"=>$success
        ];
        return $result;

    }


//EDIÇAO DE CURSO --> carrega as informações dos inputs ao abrira a pagina..Declara erro caso falhe nas chegagens dos IDs
    public function getCursoById($id): array
    {//OBS: Sim essa á mesma função que checou o ID e que trouxe os dados do curso, que são usados em trecentos lugares diferentes. Alterar isso vai mexer em coisas que não quero voltar
        $erroId = [];
        $curso = [];

        if(!filter_var($id, FILTER_VALIDATE_INT))
        {
            $erroId[] = "Tipo de id inválido";
        }else 
        {   
            $curso=$this->courseModel->findById($id);
            
            if($curso === false)
            {
                $erroId[] = "Não foi possivel encontrar o ID";
            }
        }

        if(empty($erroId))
        {
            return $curso;

        }else
        {
            $result = [
                "erroId"=>$erroId
            ];
            return $result;
        
        }   
    }

    public function getCursos(): array //retorna todos os cursos, chave e valor,
    //utilizado em relatorio [exibirCursos] 
    {
        return $this->courseModel->findAll();
    }

    public function deleteCurso($id): array 
    {
            try 
            {
                $this->courseModel->delete($id);
                $success = "Curso excluido com sucesso";
            } catch (PDOException $e)
            {
                $error_db = "Erro: {$e->getMessage()}";
            }
        return $result = [
            "error_db"=>$error_db ?? '', //é para funcionar não testei ainda, funcionou em todos os outros deve seguir o padrão 
            "success"=>$success ?? ''
        ];
    }

    public function getCourseByProfessorId($id_professor): array | bool
    {
        return $this->courseModel->findByProfessorId($id_professor);
    }



    

}