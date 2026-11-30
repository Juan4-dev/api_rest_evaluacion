<?php

namespace App\Services;

use App\Interfaces\ProyectoInterface;

class ProyectoService
{
    public function __construct(
        private ProyectoInterface $proyectoRepository
    ) {}

    public function getAll()
    {
        return $this->proyectoRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->proyectoRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->proyectoRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->proyectoRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->proyectoRepository->delete($id);
    }

    public function findByCode(string $code)
    {
        return $this->proyectoRepository->findByCode($code);
    }

    public function findByName(string $name)
    {
        return $this->proyectoRepository->findByName($name);
    }
}