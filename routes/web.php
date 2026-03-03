<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// CRUD para la agenda telefónica
Route::resource('personas', 'App\\Http\\Controllers\\PersonaController');

// Rutas anidadas para contactos de una persona
Route::resource('personas.contactos', 'App\\Http\\Controllers\\ContactoController');
