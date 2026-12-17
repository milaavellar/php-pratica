<?php

namespace Modelo\Funcionario;


class Desenvolvedor extends Funcionario
{
    public function sobeDeNivel()
    {
      $this->recebeAumento($this->recuperaSalario() * 0.75);
    }
 

     public function calculabonificacao(): float
    {
       return 500.00;

    }

}
