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



    //metodo faz a validação completa do arquivo enviado retornando error_file
    public function checkFile($file)
    {
        $erros = [];
        // Verifica se há arquivos enviados antes de iniciar as validações
        if (!empty($file))
        {
        
            if($file['error'] !== UPLOAD_ERR_OK)
            {
                // Verifica se ocorreu algum erro nativo do PHP durante o upload
                switch ($file['error'])
                {
                    case UPLOAD_ERR_PARTIAL:
                        $erros[] = "Arquivo parcialmente baixado";
                        break;
                    case UPLOAD_ERR_EXTENSION:
                        $erros[] = "O upload foi interrompido por uma extensão do PHP";
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $erros[] = "Nenhum arquivo foi enviado";
                        break;
                    case UPLOAD_ERR_NO_TMP_DIR:
                        $erros[] = "Pasta temporária não encontrada";
                        break;
                    case UPLOAD_ERR_CANT_WRITE:
                        $erros[] = "Falha ao escrever o arquivo";
                        break;
                    default:
                        $erros[] = "Erro inesperado ao enviar o arquivo";
                        break;
                }

                return $erros;
            }

            // Valida se o tamanho do arquivo excede o limite de 2MB (2 * 1024 * 1024 bytes)
            if ($file['size'] > 2097152)
            {
                $erros[] = "O arquivo ultrapassa 2MB";
            }

            // Obtém o tipo MIME real do arquivo usando o arquivo temporário (mais seguro que confiar no navegador)
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $real_mime_type = $finfo->file($file['tmp_name']);
            
            // Lista de tipos MIME permitidos (PDF, Office, JPEG e PNG)
            $allowed_mime_type = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'image/jpeg',
                'image/png',
            ];

            // Verifica se o tipo do arquivo está na lista de permitidos
            if ($real_mime_type === false || !in_array($real_mime_type, $allowed_mime_type, true)) 
            {
            $erros[] = "Tipo de arquivo não permitido";
            }
                
        }

        // Retorna os erros acumulados (ou string vazia caso não haja erros)
        return $erros ;
    }

//==========================================================================================

    //Faz a sanitização do nome do arquivo e salva este em disco
    public function save_file($file, string $subpasta)
    {
        // Separa o nome base e a extensão do arquivo original
        $pathinfo = pathinfo($file['name']);
        $base = $pathinfo['filename'];
        // Remove/substitui caracteres especiais do nome para evitar problemas no caminho do servidor
        $base = preg_replace("/[^\w-]/", "_", $base);
        // Monta o nome sanitizado e define o caminho final de destino
        $filename = $base . "." . $pathinfo["extension"] ?? '';
        $destination = __DIR__ . "/../../uploads/{$subpasta}/{$filename}";
        // Evita sobrescrever arquivos existentes adicionando um contador ao nome (ex: arquivo(1).pdf)
        $i = 1;
        while (file_exists($destination))
        {
            $filename = $base . "($i)." . $pathinfo['extension'];
            $destination = __DIR__ . "/../../uploads/{$subpasta}/{$filename}";
            $i++;
        }
        
        // Move o arquivo da pasta temporária para o destino final
        if(!move_uploaded_file($file['tmp_name'], $destination))
        {
            return false;
        }else
        {
            return $filename;
        }

    }


//=========================================================================
    public function criarAtividade($dados_user_curso)
    {   
        $erros = [];

        //get/try get o curso do professor pelo seu id, caso não exista o erro é tratado a diante 
        $id_professor = $_SESSION['user_info']['id'];
        $dados_curso = $this->courseService->getCourseByProfessorId($id_professor);

        $checkCampos = $this->verificaCampos($dados_user_curso);//Faz a verificação dos inputs de texto. A atribuição e validação do arquivo é feita pelo método seguinte

        //Fazer validação do arquivo enviado e retorna os erros
        $checkFile = $this->checkFile($dados_user_curso['file']);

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
            $filename = $this->save_file($dados_user_curso['file'], 'activities');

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

    public function getAtividades()
    {
        return $this->activityModel->findAll();
    }

}