<?php

for ($a = 1; $a <= 5; $a++){
    print 'Digite'. $a. ': <input type="text" name="Digite'. $a. '"> <br>';
}

$hardware = ['mouse', 'teclado', 'gabinete', 'monitor', 'headset', 'filtro de linha', 'roteador', 'hub usb'];
foreach ($hardware as $setup){
    print 'Equipamentos: '. $setup. '<br>';
}


$alunos = [
    'Renner' => 8.4,
    'Bruno' => 9,
    'Edson' => 7,
    'Leandro' => 6,
    'Wiliam' => 10,
    'Marlon' => 6.5,
    'Aldair' => 7,
];
foreach ($alunos as $nome => $nota){
    print 'Nome: '. $nome. ' - Nota: '. $nota. '<br>';
}    