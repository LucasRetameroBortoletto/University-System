<?php


class Controller 
{

    public $dados;

    public function __construct()
    {
        $this->dados = array();
    }

    public function carregarTemplate($nomeDaView, $dados=array())
    {
        $this->dados = $dados;
        require_once __DIR__ . '/../app/views/template.php';
    }

    public function carregarViewNoTemplate($nomeDaView, $dados=array())
    {
        extract($dados);
        require_once __DIR__ . '/../app/views/'.$nomeDaView.'.php';
    }


}