<?php

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$nota = $_POST['nota'];

if($nota < 0 || $nota > 10){
    echo "Nota inválida!";
}

if($nota > 7){
    echo "Parabéns você foi: Aprovado";
} else if($nota >= 5 && $nota < 7){
    echo "Você está de: Recuperação";
} else{
    echo "Infelizmente você foi: Reprovado";
}


?>