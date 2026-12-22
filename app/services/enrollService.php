<?php


class enrollService
{
    private $enrollModel;
    private $courseModel;

    public function __construct()
    {
        $this->enrollModel = new enrollmentModel();
        $this->courseModel = new courseModel();
    }

    public function getCountMatriculas($id_curso): array //In the end of the end esse metodo retorna todos os dados relacionado um numero a matriculas e aina faz a conta
    {
        $courseDados=$this->courseModel->findById($id_curso);// a verficação se o ID está correto ou não já foi feita no controller. Aqui não é necessario tratar isso pois o propio controller cuida disso. Usando esta apenas para trazer os dados do curso.

        $max_matriculas = $courseDados['max_students'];//qtd matriculas permitidas

        $dadoMatricula = $this->enrollModel->countEnroll($id_curso); //qtd matriculas atualmente
        $num_matriculas_atual = $dadoMatricula;//Apenas por que sim, fica mais livel do verbo ler, só aceitar

        $num_matriculas_restantes = $max_matriculas -  $num_matriculas_atual;

        $result = [
            "num_matriculas_restantes"=>$num_matriculas_restantes,
            "max_matriculas"=>$max_matriculas,
            "num_matriculas_atual"=>$num_matriculas_atual,
        ];
        return $result;
    }


    public function getIfStudentInMatricula($id_user): bool//literalmente só para ver se o usuario já não está em um curso. Usado para tratar erro em enrollService e para tirar a opção de se matricular p/ o usuário
    {   
        return $this->enrollModel->findIfStudentExists($id_user);
    }


    public function criaMatricula($id_curso, $id_user): array
    {
        try
        {   
            $this->enrollModel->createEnroll($id_curso,$id_user);

        }catch (PDOException $e)
        {
            $error_db = "Erro: {$e->getMessage()}";
        }

        $result = [  
            "error_db"=>$error_db ?? ''
        ];
        return $result; //Apenas capturando PDOEcexeption
    }


    public function getInfoEnrollByUserId($id)
    {
        return $this->enrollModel->findInfoByUserId($id);
    }


}