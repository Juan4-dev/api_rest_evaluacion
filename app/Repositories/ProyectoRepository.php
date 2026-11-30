<?php

namespace App\Repositories;

use App\Interfaces\ProyectoInterface;
use App\Models\Proyecto;

class ProyectoRepository extends BaseRepository implements ProyectoInterface
{
    public function __construct(Proyecto $proyecto)
    {
        parent::__construct($proyecto);
    }

    public function findByCode(string $code)
    {
        return $this->model
            ->where('codigo', 'LIKE', '%' . $code . '%')
            ->get();
    }

    public function findByName(string $name)
    {
        return $this->model
            ->where('nombre', 'LIKE', '%' . $name . '%')
            ->get();
    }
}