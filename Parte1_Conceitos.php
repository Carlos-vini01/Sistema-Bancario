<?php
/*
 PARTE 1 - CONCEITOS

a) Finalidade da BoletoInterface:
A interface define um contrato que todas as classes de boletos devem seguir,
garantindo que possuam os mesmos métodos essenciais (gerarCodigoBarras, validar, renderizar).
Isso é importante porque promove padronização, polimorfismo e baixo acoplamento.

b) Por que a classe BoletoAbstrato é abstract?
Ela é abstrata porque serve como base para outras classes, contendo tanto métodos
concretos (já implementados) quanto métodos abstratos (que devem ser implementados
pelas subclasses). Se não fosse abstrata, seria possível instanciá-la diretamente,
o que não faz sentido pois não existe um "boleto genérico".

c) Vantagem do método renderizar() delegando para métodos abstratos:
Permite reutilizar a lógica comum (escolha do formato), mas deixa cada banco
responsável por implementar a forma específica de renderizar. Isso facilita
a manutenção e extensibilidade, evitando duplicação de código.
*/
?>
