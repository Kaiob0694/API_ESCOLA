<?php
header("Content-Type: application/json; charset=UTF-8");

require_once("../../config/conexao.php");
require_once("../../classes/disciplina.php");

$conexao = new Conexao();
$disciplina = new Disciplina($conexao);

$resultado = $disciplina->listar();
echo json_encode($resultado);