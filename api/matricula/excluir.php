<?php

header("Content-Type: application/json");

require_once("../../config/conexao.php");
require_once("../../classes/matricula.php");

$conexao = new Conexao();

$matricula = new Matricula($conexao);

/*
Receberemos os dados enviados pelo cliente.
Na próxima seção aprenderemos como esses dados são obtidos.
*/

$dados = json_decode(file_get_contents("php://input"), true);

$resultado = $matricula->excluir(
    $dados["id_matricula"],
);

echo json_encode($resultado);