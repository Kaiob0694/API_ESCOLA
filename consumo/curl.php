<?php

$url = "http://localhost/escola/api/aluno/listar.php";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$resposta = curl_exec($ch);

curl_close($ch);

$alunos = json_decode($resposta, true);

foreach ($alunos as $aluno) {

    echo "Nome: " . $aluno['nome'] . "<br>";
    echo "Data de nascimento: " . $aluno['data_nasc'] . "<br>";
    echo "Endereço: " . $aluno['endereco'] . "<br>";
    echo "<hr>";
}