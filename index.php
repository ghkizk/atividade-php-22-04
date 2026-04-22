<?php
echo "Página Principal";
$nome = "isac bryan";
$idade = 17;
$comida = "peixe frito";
$objeto = "computador";
echo "<br>";
echo "olá, meu nome é $nome";
echo "<br>";
echo "tenho $idade anos de idade";
echo "<br>";
echo "minha comida favorita é $comida";
echo "<br>";
echo "estou no $objeto";
echo "<br>";
function soma($n1,$n2){
    $resultado = $n1 + $n2;
    return "a soma de $n1 e $n2 é $resultado";
}
echo subtração(10,25);
function subtração($n1,$n2){
    $resultado = $n1 - $n2;
    return "a subtração de $n1 - $n2 é igual a $resultado";
}    
echo "<br>";
echo multiplicar(5,5);
function multiplicar($n1,$n2){
    $resultado = $n1 * $n2;
    return "a multiplicação de $n1 * $n2 é igual a $resultado";
}    
echo "<br>";
echo divisão(40,2);
function divisão($n1,$n2){
    $resultado = $n1 / $n2;
    return "a divisão de $n1 / $n2 é igual a $resultado";
}    