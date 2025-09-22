<?php
require_once "Interface.php";
require_once "BoletoBancoBrasil.php";
require_once "BoletoItau.php";

// Exemplo de uso Banco do Brasil
$boletoBB = new BoletoBancoBrasil(150.75, "2025-12-01");
echo $boletoBB->gerarCodigoBarras() . PHP_EOL;
echo $boletoBB->renderizar("html") . PHP_EOL;
echo $boletoBB->renderizar("pdf") . PHP_EOL;

// Exemplo de uso Itaú
$boletoItau = new BoletoItau(200.00, "2025-11-15");
$boletoItau->aplicarJuros(10);
echo $boletoItau->gerarCodigoBarras() . PHP_EOL;
echo $boletoItau->renderizar("html") . PHP_EOL;
echo $boletoItau->renderizar("pdf") . PHP_EOL;
?>
