<?php

require_once 'vendor/autoload.php';

use App\Controllers\UserController;
use App\Controllers\ProductController;

echo " Demostración de Autoloading con Composer \n\n";

// Instanciar controladores usando autoloading
$userController = new UserController();
$productController = new ProductController();

echo "UserController:\n";
echo $userController->index() . "\n";
echo $userController->show(1) . "\n";
echo $userController->create() . "\n\n";

echo "ProductController:\n";
echo $productController->index() . "\n";
echo $productController->show(1) . "\n";
echo $productController->create() . "\n\n";

echo "Autoloading funcionando correctamente.. Las clases se cargaron automáticamente sin requirimintoo manual.\n";
