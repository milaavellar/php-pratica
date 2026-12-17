<?php

require_once 'autoload.php';

use Modelo\CPF;
use Modelo\Titular;

class Teste2 
{
    public function __construct()
    {
        $cpf = new CPF('123.456.789-00');
      
    }
}

$teste2 = new Teste2();
var_dump($teste2);