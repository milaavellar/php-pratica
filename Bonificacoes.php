<?php

require_once 'autoload.php';

use Modelo\Funcionario\{Diretor, Funcionario, Gerente, Desenvolvedor, EditorVideo};
use Servico\ControladorDeBonificacoes;
use Modelo\CPF;

$umaFuncionaria = new Gerente(
    'milena',
    new CPF('987.654.321-10'),
    3000
    
);

$umFuncionario = new Desenvolvedor(
    'vinicius',
    new cpf ('123.456.789-00'),
    2000
);

$umFuncionario->sobeDeNivel ();


$umDiretor = New Diretor(
    'ana paula',
    new CPF('123.456.789-00'),
    5000
);

$umeditorVideo = new EditorVideo(
    'paulo silva',
    new CPF('123.456.789-00'),
    1500

);    

$controlador = new ControladorDeBonificacoes();
$controlador->adicionaBonificacaoDe($umaFuncionaria);
$controlador->adicionaBonificacaoDe($umFuncionario);
$controlador->adicionaBonificacaoDe($umDiretor);    
$controlador->adicionaBonificacaoDe($umeditorVideo);

echo $controlador->recuperaTotal();