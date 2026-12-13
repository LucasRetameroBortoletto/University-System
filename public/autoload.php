<?php

spl_autoload_register(function($nome_arquivo)
{
    $pastas = ['controllers', 'models', 'services', 'views'];
    foreach($pastas as $pasta) //verifica se o arquivo está em alguma subpasta de 'app/...';
    {
        $fileApp = __DIR__ . '/../app/'.$pasta.'/'.$nome_arquivo.'.php';
        if(file_exists($fileApp))
        {
            require_once $fileApp;
        }
    }

    $fileCore = __DIR__ . '/../core/'.$nome_arquivo.'.php';
    if(file_exists($fileCore))
    {
        require_once $fileCore;
    }

});