<?php

spl_autoload_register(function ($nome_arquivo) {
    $pastas = [
        'app/controllers',
        'app/models',
        'app/services',
        'app/views',
        'core',
    ];

    foreach ($pastas as $pasta) {
        $arquivo = __DIR__ . "/../{$pasta}/{$nome_arquivo}.php";

        if (file_exists($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});