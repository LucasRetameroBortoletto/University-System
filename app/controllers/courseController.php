<?php


class courseController extends Controller
{

    private $courseService;
    private $userService;

    public function __construct()
    {
        parent::__construct();
        $this->courseService = new courseService();
        $this->userService = new userService();
    }

    public function criarCurso() //Literalmente oque o nome diz, não tem erro
    {
        $name_course = $_POST['name_course'] ?? '';
        $name_course = trim($name_course);
        $max_students = $_POST['max_students'] ?? '';
        trim($max_students);
        $description = $_POST['description'] ?? '';
        trim($description); 
        $professor_select = $_POST['professor_select'] ?? '';

        $erros=[];
        $success='';
    
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $dados = ["name_course"=>$name_course, "max_students"=>$max_students, "description"=>$description,"professor_select"=>$professor_select];

            $result = ($this->courseService->criarCurso($dados));

            if(!empty($result['erros']))
            {
                $erros = $result['erros'];
            }
            if(!empty($result['success']))
            {
                $success = $result['success'];
                $name_course='';$max_students='';$description='';
            }
            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }

        }
        $professors = $this->userService->getProfessores();

        $dadosView = [ 
            "professors"=>$professors,
            "erros"=>$erros,
            "success"=>$success,
            "name_course"=>$name_course,
            "max_students"=>$max_students, 
            "description"=>$description
        ];
        $this->carregarTemplate('/course_admin/criarCurso', $dadosView);
    }


    public function exibirCursos()
    {
        $dados = $this->courseService->getCursos();
        $this->carregarTemplate('/course_admin/exibirCursos', ["dados"=>$dados]);
    }

    public function editarCurso($id)
    {
        $dadosView = [];
        $erros = [];

        if($_SERVER['REQUEST_METHOD'] === 'GET') //Ao carregar a página
        {
            //validação do ID e captura de dados para pre prenchimento ao abrir a tela de edição
            $dados=$this->courseService->getCursoById($id);
            extract($dados);

            $professors = $this->userService->getProfessores(); //traz apenas professores que não possuem nenhum vinculo

                $dadosView = [
                    "name_course"=>$name_course ?? '',
                    "description"=>$description ?? '',
                    "max_students"=>$max_students ?? '',
                    "professors"=>$professors ?? '',
                    "professor_name"=>$professor_name ?? '',
                    "professor_id"=>$professor_id ?? '',
                    "erroId"=>$erroId ?? ''
              ];
            
        }



        //Quando usuario envia o formulario, quando botão é pressionado
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $name_course = $_POST['name_course'] ?? '';
            $name_course = trim($name_course);
            $max_students = $_POST['max_students'] ?? '';
            trim($max_students);
            $description = $_POST['description'] ?? '';
            trim($description); 
            $professor_select = $_POST['professor_select'] ?? '';


            $dados = ["id"=>$id, "name_course"=>$name_course, "max_students"=>$max_students, "description"=>$description,"professor_select"=>$professor_select];

            $result = ($this->courseService->editarCurso($dados));

            if(!empty($result['erros']))
            {
                $erros = $result['erros'];
            }
            if(!empty($result['success']))
            {
                $success = $result['success'];
            }
            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }

            $professors = $this->userService->getProfessores(); //traz apenas professores que não possuem nenhum vinculo

            $dadosView = [ 
            "professors"=>$professors,
            "erros"=>$erros,
            "success"=>$success ?? '',
            "name_course"=>$name_course,
            "max_students"=>$max_students, 
            "description"=>$description
        ];

        }

        $this->carregarTemplate('/course_admin/editarCurso', $dadosView);
    }


    //Exibição completa dos cursos
    public function detalhesCurso($id) 
    {

        if($_SERVER['REQUEST_METHOD'] === 'GET')
        {
            $dados=$this->courseService->getCursoById($id);

            if(!empty($dados['erroId']))
            {
                $dadosView = [
                    "erroId"=>$dados['erroId']
                ];
            }else 
            {
                $dadosView = $dados; //O método "template" fara a extração do primeiro nivel da array, o segundo, na propia view
            }
        }


        $this->carregarTemplate('/course_admin/detalhesCurso', $dadosView);
    }

    //metodo para excluir um curso, este não possui uma tela própia
    public function excluirCurso()
    {   
        $erros = []; $success = '';
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            //Id vem do formulario em exibição de cursos
            $id = $_POST['id'] ?? '';
            //verificando se o id enviado existe, reaproveitando o metodo usado para exibição dos cursos
            $curso = $this->courseService->getCursoById($id);
            if(empty($curso['erroId'])) //ID está correto
            {
                //tratando PDOExcepetion, função retorna do try/catch
                $result = $this->courseService->deleteCurso($id);
                if(!empty($result['error_db']))
                {
                    header("Location: /error/error_db");
                    $_SESSION['error_db'] = $result['error_db'];
                    exit();
                }else 
                {
                    $success = $result['success'];
                }
            }else
            {
                $erros = $curso['erroId'];
            }
            
        }else 
        {
            if($_SERVER['REQUEST_METHOD'] === 'GET')
            {
                $erros[] = "Para excluir um curso, acesse exibição e clique em excluir";
            }
        }

        $dadosView = [
            "erros"=>$erros, //erros decai em uma array por conta de erroId
            "success"=>$success ?? ''
        ];
        $this->carregarTemplate('/course_admin/excluirCurso', $dadosView);
        
    }
}