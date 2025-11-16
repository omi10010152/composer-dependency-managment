<?php

namespace App\Controllers;

class UserController
{
    public function index()
    {
        return "Lista de usuarios";
    }

    public function show($id)
    {
        return "Mostrar usuario con ID: " . $id;
    }

    public function create()
    {
        return "Crear nuevo usuario";
    }

    public function update($id)
    {
        return "Actualizar usuario con ID: " . $id;
    }

    public function delete($id)
    {
        return "Eliminar usuario con ID: " . $id;
    }
}
