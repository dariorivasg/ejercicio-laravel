<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Nivel 1: SQL directo (DB::select, DB::insert, DB::update, DB::delete)
|--------------------------------------------------------------------------
*/

// Ejercicio 2a: todos los registros
Route::get('/nivel1/pisos', function () {
    $pisos = DB::select('SELECT * FROM pisos');

    return response()->json($pisos);
});

// Ejercicio 2b: un registro por id
Route::get('/nivel1/pisos/{id}', function ($id) {
    $pisos = DB::select('SELECT * FROM pisos WHERE id = ?', [$id]);

    if (empty($pisos)) {
        return response()->json(['error' => 'Piso no encontrado'], 404);
    }

    return response()->json($pisos[0]);
})->whereNumber('id');

// Ejercicio 2c: filtrar por un campo de texto (direccion)
Route::get('/nivel1/pisos/filtro/{valor}', function ($valor) {
    $pisos = DB::select('SELECT * FROM pisos WHERE direccion LIKE ?', ['%' . $valor . '%']);

    return response()->json($pisos);
});
