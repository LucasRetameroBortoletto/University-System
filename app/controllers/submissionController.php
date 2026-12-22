<?php

class submissionController extends Controller
{
    private $submissionService;

    public function __construct()
    {
        parent::__construct();
        $this->submissionService = new submissionService();

    }

    public function enviar($id)
    {
        $dados_user_submit = [
            "id"=>$id, "description"=>$_POST['description'] ?? '',"file"=>$_FILES['file'] ?? ''
        ];

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {

            $result = $this->submissionService->entrega($id, $dados_user_submit);
        
            if(!empty($result['error_db']))
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = $result['error_db'];
                exit();
            }
        }

        
        $dadosView = [
            'success'=>$result['success'] ?? '',
            'erros'=>$result['erros'] ?? '',
            'description'=>$dados_user_submit['description'] ?? '',
            'id'=>$id
        ];

        $this->carregarTemplate('/submission/enviar', $dadosView);
    }



}

