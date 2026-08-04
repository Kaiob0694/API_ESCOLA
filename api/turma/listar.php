<?php
header("Content-Type: application/json; charset=UTF-8");

require_once("../../config/conexao.php");
require_once("../../classes/turma.php");

$conexao = new Conexao();
$turma = new Turma($conexao);

$resultado = $turma->listar();
echo json_encode($resultado);