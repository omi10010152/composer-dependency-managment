<?php

namespace App\Controllers;

class ProductController
{
    public function index()
    {
        return "Lista de productos";
    }

    public function show($id)
    {
        return "Mostrar producto con ID: " . $id;
    }

    public function create()
    {
        return "Crear nuevo producto";
    }

    public function update($id)
    {
        return "Actualizar producto con ID: " . $id;
    }

    public function delete($id)
    {
        return "Eliminar producto con ID: " . $id;
    }
}
