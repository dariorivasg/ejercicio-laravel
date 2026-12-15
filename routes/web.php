<?php

use App\Models\Piso;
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

// Ejercicio 4a: insertar un piso nuevo
Route::get('/nivel1/pisos/insertar', function () {
    $ahora = now();

    DB::insert(
        'INSERT INTO pisos (direccion, metros, habitaciones, precio, amueblado, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
        ['Calle Alfonso I 30, 4ºA, Zaragoza', 90, 3, 198000.00, 1, $ahora, $ahora]
    );

    $id = DB::getPdo()->lastInsertId();

    return response()->json(['mensaje' => 'Piso insertado', 'id' => (int) $id]);
});

// Ejercicio 4b: modificar el precio de un piso
Route::get('/nivel1/pisos/actualizar/{id}/{valor}', function ($id, $valor) {
    $filas = DB::update(
        'UPDATE pisos SET precio = ?, updated_at = ? WHERE id = ?',
        [$valor, now(), $id]
    );

    return response()->json(['mensaje' => 'Precio actualizado', 'filas_afectadas' => $filas]);
})->whereNumber(['id', 'valor']);

// Ejercicio 4c: eliminar un piso por id
Route::get('/nivel1/pisos/eliminar/{id}', function ($id) {
    $filas = DB::delete('DELETE FROM pisos WHERE id = ?', [$id]);

    return response()->json(['mensaje' => 'Piso eliminado', 'filas_afectadas' => $filas]);
})->whereNumber('id');

/*
|--------------------------------------------------------------------------
| Nivel 2: Query Builder (DB::table)
|--------------------------------------------------------------------------
*/

// Ejercicio 5a: todos los registros
Route::get('/nivel2/pisos', function () {
    $pisos = DB::table('pisos')->get();

    return response()->json($pisos);
});

// Ejercicio 5b: un registro por id
Route::get('/nivel2/pisos/{id}', function ($id) {
    $piso = DB::table('pisos')->where('id', $id)->first();

    if (! $piso) {
        return response()->json(['error' => 'Piso no encontrado'], 404);
    }

    return response()->json($piso);
})->whereNumber('id');

// Ejercicio 5c: filtrar por un campo de texto (direccion)
Route::get('/nivel2/pisos/filtro/{valor}', function ($valor) {
    $pisos = DB::table('pisos')->where('direccion', 'like', '%' . $valor . '%')->get();

    return response()->json($pisos);
});

// Ejercicio 6a: count, avg, max y min del precio
Route::get('/nivel2/stats', function () {
    return response()->json([
        'count' => DB::table('pisos')->count(),
        'avg' => DB::table('pisos')->avg('precio'),
        'max' => DB::table('pisos')->max('precio'),
        'min' => DB::table('pisos')->min('precio'),
    ]);
});

// Ejercicio 6b: buscar texto en la direccion con LIKE
Route::get('/nivel2/pisos/buscar/{texto}', function ($texto) {
    $pisos = DB::table('pisos')->where('direccion', 'like', '%' . $texto . '%')->get();

    return response()->json($pisos);
});

// Ejercicio 7a: insertar un piso nuevo
Route::get('/nivel2/pisos/insertar', function () {
    $id = DB::table('pisos')->insertGetId([
        'direccion' => 'Calle San Miguel 18, 2ºB, Zaragoza',
        'metros' => 70,
        'habitaciones' => 2,
        'precio' => 125000.00,
        'amueblado' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json(['mensaje' => 'Piso insertado', 'id' => $id]);
});

// Ejercicio 7b: modificar el precio de un piso
Route::get('/nivel2/pisos/actualizar/{id}/{valor}', function ($id, $valor) {
    $filas = DB::table('pisos')->where('id', $id)->update([
        'precio' => $valor,
        'updated_at' => now(),
    ]);

    return response()->json(['mensaje' => 'Precio actualizado', 'filas_afectadas' => $filas]);
})->whereNumber(['id', 'valor']);

// Ejercicio 7c: eliminar un piso por id
Route::get('/nivel2/pisos/eliminar/{id}', function ($id) {
    $filas = DB::table('pisos')->where('id', $id)->delete();

    return response()->json(['mensaje' => 'Piso eliminado', 'filas_afectadas' => $filas]);
})->whereNumber('id');

/*
|--------------------------------------------------------------------------
| Nivel 3: Eloquent ORM (modelo Piso)
|--------------------------------------------------------------------------
*/

// Ejercicio 9a: todos los registros
Route::get('/nivel3/pisos', function () {
    return response()->json(Piso::all());
});

// Ejercicio 9b: un registro por id con find(); devuelve null si no existe
Route::get('/nivel3/pisos/{id}', function ($id) {
    $piso = Piso::find($id);

    if (! $piso) {
        return response()->json(['error' => 'Piso no encontrado'], 404);
    }

    return response()->json($piso);
})->whereNumber('id');

// Ejercicio 9b: lo mismo con findOrFail(); lanza una excepcion 404 si no existe
Route::get('/nivel3/pisos/{id}/estricto', function ($id) {
    return response()->json(Piso::findOrFail($id));
})->whereNumber('id');

// Ejercicio 9c: filtrar por un campo de texto (direccion)
Route::get('/nivel3/pisos/filtro/{valor}', function ($valor) {
    $pisos = Piso::where('direccion', 'like', '%' . $valor . '%')->get();

    return response()->json($pisos);
});

// Ejercicio 9d: insertar un piso nuevo con create()
Route::get('/nivel3/pisos/insertar', function () {
    $piso = Piso::create([
        'direccion' => 'Calle Coso 52, 6ºC, Zaragoza',
        'metros' => 85,
        'habitaciones' => 3,
        'precio' => 172500.00,
        'amueblado' => true,
    ]);

    return response()->json(['mensaje' => 'Piso insertado', 'piso' => $piso], 201);
});

// Ejercicio 9e: buscar con find(), modificar atributos y guardar con save()
Route::get('/nivel3/pisos/actualizar/{id}', function ($id) {
    $piso = Piso::find($id);

    if (! $piso) {
        return response()->json(['error' => 'Piso no encontrado'], 404);
    }

    $piso->precio = round($piso->precio * 1.05, 2);
    $piso->amueblado = true;
    $piso->save();

    return response()->json(['mensaje' => 'Piso actualizado (precio +5% y amueblado)', 'piso' => $piso]);
})->whereNumber('id');

// Ejercicio 9f: buscar con find() y borrar con delete()
Route::get('/nivel3/pisos/eliminar/{id}', function ($id) {
    $piso = Piso::find($id);

    if (! $piso) {
        return response()->json(['error' => 'Piso no encontrado'], 404);
    }

    $piso->delete();

    return response()->json(['mensaje' => 'Piso eliminado', 'id' => (int) $id]);
})->whereNumber('id');
