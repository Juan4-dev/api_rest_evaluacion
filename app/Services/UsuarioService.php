<?php

namespace App\Services;

use App\Interfaces\UsuarioInterface;

class UsuarioService
{
    public function __construct(
        private UsuarioInterface $usuarioRepository
    ) {}

    public function getAll()
    {
        return $this->usuarioRepository->getAll();
    }

    public function getById(int $id)
    {
        return $this->usuarioRepository->getById($id);
    }

    public function create(array $data)
    {
        return $this->usuarioRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->usuarioRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->usuarioRepository->delete($id);
    }

    public function findByEmail(string $email)
    {
        return $this->usuarioRepository->findByEmail($email);
    }

    public function findByName(string $name)
    {
        return $this->usuarioRepository->findByName($name);
    }
}