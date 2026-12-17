<?php

namespace Modelo;

interface Autenticavel
{
    public function podeAutenticar(string $senha): bool;
}