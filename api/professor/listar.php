<?php
header("Content-Type: application/json; charset=UTF-8");

require_once("../../config/conexao.php");
require_once("../../classes/professor.php");

$conexao = new Conexao();
$professor = new Professor($conexao);

$resultado = $professor->listar();
echo json_encode($resultado);