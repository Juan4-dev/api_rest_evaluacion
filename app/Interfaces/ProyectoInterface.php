<?php

namespace App\Interfaces;

interface ProyectoInterface extends BaseInterface
{
    public function findByCode(string $code);

    public function findByName(string $name);
}