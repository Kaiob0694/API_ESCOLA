<?php

header("Content-Type: application/json");

require_once("../../config/conexao.php");
require_once("../../classes/disciplina.php");

$conexao = new Conexao();

$disciplina = new Disciplina($conexao);

/*
Receberemos os dados enviados pelo cliente.
Na próxima seção aprenderemos como esses dados são obtidos.
*/

$dados = json_decode(file_get_contents("php://input"), true);

$resultado = $disciplina->editar(
    $dados["id_disciplina"],
    $dados["nome_disciplina"],
    $dados["carga_horaria"],
    $dados["id_professor"],
    
);

echo json_encode($resultado);