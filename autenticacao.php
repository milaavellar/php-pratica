<?php

use Modelo\CPF;
use Modelo\Funcionario\Diretor;
use Servico\Autenticador;

require_once 'autoload.php';

$autenticador = new Autenticador();
$diretor = new Diretor(
    'Joao da Silva',
    new CPF('123.456.789-00'),
    10000
);

$autenticador->tentaLogin($diretor, '1234');
