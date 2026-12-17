<?php

namespace Servico;

use Modelo\Autenticavel;

class Autenticador
{
    public function tentaLogin(Autenticavel $autenticavel, string $senha): void
    {
        if ($autenticavel->podeAutenticar($senha)) {
            echo "ok. usuario logado no sistema";
        } else {
            echo "ops senha incorreta";
            }
    }
}   