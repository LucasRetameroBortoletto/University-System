<?php 



class fileService
{
    //=================================upload e download de arquivos=================================

    //metodo faz a validação completa do arquivo enviado/upload retornando error_file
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

    
    public function getDownloadFile($filename, string $path) // Este metodo é designado para realizar o dowload de forma literal .
    {
        $filename = basename($filename); //garantindo que o nome do arquivo esteja limpo

        $filepath = __DIR__ . "/../../uploads/{$path}/{$filename}"; //criando a rota para o arquivo, como todas as atividades estão nesta pasta, a uniac variavel a ser alterado é de fato o nome do arquivo, agora tem que por a pasta main tambem 'cause yes. 

        if(!empty($filename) && file_exists($filepath))//É improvavel e não pensavel que a atividade não possua um material disponivel para download, mas apenas por precausao em caso do arquivo tenha sido deletado
        {
            //headers define
            header("Cache-Control:public");
            header("Content-Description:File Transfer");
            header("Content-Disposition:attachment;filename='$filename'");
            header("Content-Type:". mime_content_type($filepath));
            
            readfile($filepath);
            exit();
        }else
        {
            return [
                "erro"=>true
            ];
        }

    }


//=========================================================================

}