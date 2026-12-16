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

    public function criarCurso()
    {
        $name_course = $_POST['name_course'] ?? '';
        trim($name_course);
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
        $this->carregarTemplate('/course/criarCurso', $dadosView);
    }


    public function exibirCursos()
    {
        $dados = $this->courseService->getCursos();
        $this->carregarTemplate('/course/exibirCursos', ["dados"=>$dados]);
    }

}