<?php

namespace Modelo\Funcionario;

use Modelo\CPF;
use Modelo\Pessoa;

abstract class Funcionario extends Pessoa
{
   
    private $salario;

    public function __construct(string $nome, CPF $cpf, float $salario)
    {
        parent::__construct($nome, $cpf);
        $this->salario = $salario;
        
    }

    public function alteraNome(string $nome): void
    {
        $this->validaNomeTitular($nome);
        $this->nome = $nome;
    }

     public function recuperaSalario(): float
    {
        return $this->salario;
    }

    

     abstract public function calculaBonificacao(): float;

     

    public function recebeaumento(float $valoraumento): void
    {
    
    
    if ($valoraumento < 0) {
            echo "O valor do aumento não pode ser negativo";
            return; 
        }
        $this->salario += $valoraumento;


    }

}