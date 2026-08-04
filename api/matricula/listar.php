<?php
header("Content-Type: application/json; charset=UTF-8");

require_once("../../config/conexao.php");
require_once("../../classes/matricula.php");

$conexao = new Conexao();
$matricula = new Matricula($conexao);

$resultado = $matricula->listar();
echo json_encode($resultado);