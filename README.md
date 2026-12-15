# Inmobiliaria

Ejercicio de Laravel 12 sobre una inmobiliaria. La tabla `pisos` tiene los campos
`direccion`, `metros`, `habitaciones`, `precio` y `amueblado`, ademas de `id`,
`created_at` y `updated_at`.

La migracion `create_pisos_table` crea la tabla e inserta 6 pisos de ejemplo.

## Rutas

Todas son `GET` y devuelven JSON. Cada nivel resuelve lo mismo de una forma distinta.

| Accion | Nivel 1: SQL directo | Nivel 2: Query Builder | Nivel 3: Eloquent |
|---|---|---|---|
| Listar todos | `/nivel1/pisos` | `/nivel2/pisos` | `/nivel3/pisos` |
| Por id | `/nivel1/pisos/{id}` | `/nivel2/pisos/{id}` | `/nivel3/pisos/{id}` y `/nivel3/pisos/{id}/estricto` |
| Filtrar por direccion | `/nivel1/pisos/filtro/{valor}` | `/nivel2/pisos/filtro/{valor}` | `/nivel3/pisos/filtro/{valor}` |
| Precio maximo | `/nivel1/pisos/baratos/{precio}` | | |
| Estadisticas | `/nivel1/pisos/stats` | `/nivel2/stats` | |
| Buscar con LIKE | | `/nivel2/pisos/buscar/{texto}` | |
| Insertar | `/nivel1/pisos/insertar` | `/nivel2/pisos/insertar` | `/nivel3/pisos/insertar` |
| Actualizar | `/nivel1/pisos/actualizar/{id}/{valor}` | `/nivel2/pisos/actualizar/{id}/{valor}` | `/nivel3/pisos/actualizar/{id}` |
| Eliminar | `/nivel1/pisos/eliminar/{id}` | `/nivel2/pisos/eliminar/{id}` | `/nivel3/pisos/eliminar/{id}` |

En los niveles 1 y 2, `actualizar` cambia el `precio` del piso al valor indicado.
En el nivel 3, `actualizar` sube el precio un 5% y marca el piso como amueblado.

## Ejercicio 10: comparacion de los 3 niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| Lineas para listar todos | 2 dentro de la ruta: el `DB::select` y el `return` | 2 dentro de la ruta: el `DB::table('pisos')->get()` y el `return` | 1 dentro de la ruta: `return response()->json(Piso::all());`, mas el modelo `Piso` que se escribe una sola vez |
| Necesitas escribir SQL | Si, toda la consulta a mano (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) | No, se encadenan metodos (`where`, `orderBy`, `count`...) | No, ni siquiera el nombre de la tabla en cada consulta |
| Que devuelve | Un array de objetos `stdClass` | Una `Collection` de objetos `stdClass` | Una `Collection` de objetos del modelo `Piso` |
| Cual es mas legible | El mas largo y el que mas se parece a la base de datos, pero hay que leer el SQL | Se lee casi como una frase en ingles | El mas corto: `Piso::find($id)`, `$piso->save()`, `$piso->delete()` |
| Cual usaria en un proyecto real | Solo para consultas muy concretas o muy complejas que los otros no expresen bien | Para informes y consultas con varias tablas donde no hace falta un modelo | Eloquent como opcion por defecto: menos codigo, el `$fillable` protege la asignacion masiva y los `casts` convierten los tipos |

### Diferencias que se vieron al probar las rutas

- `amueblado` sale como `0` o `1` en los niveles 1 y 2, y como `false` o `true` en el nivel 3
  porque el modelo lo convierte con `casts`.
- `created_at` y `updated_at` salen como `2026-12-15 19:31:16` en los niveles 1 y 2, y en formato
  ISO 8601 (`2026-12-15T19:31:16.000000Z`) en el nivel 3.
- En el nivel 3, `findOrFail()` lanza un 404 solo, mientras que con `find()` hay que comprobar el `null`.
- Los niveles 1 y 2 no rellenan `created_at` y `updated_at` solos. Hay que pasar `now()` a mano.
  `Piso::create()` y `save()` si lo hacen.
