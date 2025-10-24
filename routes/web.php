<?php

use Illuminate\Support\Facades\Route;

// Página principal con enlaces
Route::get('/', function () {
    return view('ejercicios');
});

// Función helper para incluir archivos de forma segura
function incluirEjercicio($carpeta) {
    $path = realpath(__DIR__ . '/../resources/views/ejercicios/' . $carpeta . '/index.php');
    if ($path && file_exists($path)) {
        include $path;
    } else {
        echo "No se encontró el archivo: " . $carpeta;
    }
}

// Ejercicios
Route::get('/ejercicio1', function () {
    incluirEjercicio('Ejercicio1');
});

Route::get('/ejercicio2', function () {
    incluirEjercicio('Ejercicio2');
});

Route::get('/ejercicio3', function () {
    incluirEjercicio('Ejercicio3');
});

Route::get('/ejercicio4', function () {
    incluirEjercicio('Ejercicio4');
});
