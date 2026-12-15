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

// Ejercicio 3a: pisos con precio menor o igual al indicado, de menor a mayor precio
Route::get('/nivel1/pisos/baratos/{precio}', function ($precio) {
    $pisos = DB::select('SELECT * FROM pisos WHERE precio <= ? ORDER BY precio ASC', [$precio]);

    return response()->json($pisos);
})->whereNumber('precio');

// Ejercicio 3b: total de pisos y precio medio
Route::get('/nivel1/pisos/stats', function () {
    $stats = DB::select('SELECT COUNT(*) AS total, AVG(precio) AS precio_medio FROM pisos');

    return response()->json($stats[0]);
});
