<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pisos', function (Blueprint $table) {
            $table->id();
            $table->string('direccion');
            $table->integer('metros');
            $table->integer('habitaciones');
            $table->decimal('precio', 10, 2);
            $table->boolean('amueblado')->default(false);
            $table->timestamps();
        });

        $ahora = now();

        DB::table('pisos')->insert([
            [
                'direccion' => 'Calle Delicias 45, 3ºB, Zaragoza',
                'metros' => 78,
                'habitaciones' => 3,
                'precio' => 142000.00,
                'amueblado' => false,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'direccion' => 'Paseo Independencia 12, 5ºA, Zaragoza',
                'metros' => 105,
                'habitaciones' => 4,
                'precio' => 265000.00,
                'amueblado' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'direccion' => 'Avenida Cataluña 88, 1ºC, Zaragoza',
                'metros' => 52,
                'habitaciones' => 2,
                'precio' => 98500.00,
                'amueblado' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'direccion' => 'Calle Universidad 7, Bajo, Huesca',
                'metros' => 64,
                'habitaciones' => 2,
                'precio' => 87000.00,
                'amueblado' => false,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'direccion' => 'Plaza del Pilar 3, Ático, Zaragoza',
                'metros' => 130,
                'habitaciones' => 5,
                'precio' => 389900.00,
                'amueblado' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'direccion' => 'Calle Mayor 21, 2ºD, Teruel',
                'metros' => 45,
                'habitaciones' => 1,
                'precio' => 59900.00,
                'amueblado' => false,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pisos');
    }
};
