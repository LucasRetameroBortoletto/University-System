<?php 

$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$arquivoFisico = __DIR__ . $caminho;

// arquivos reais (css, imagens, js) são entregues direto pelo servidor
if($caminho !== '/' && file_exists($arquivoFisico) && is_file($arquivoFisico)) {
    return false;
}

// faz o papel do RewriteRule: "/noticias" vira $_GET['pag'] = "noticias"
$_GET['pag'] = ltrim($caminho, '/');

require_once __DIR__ . '/index.php';