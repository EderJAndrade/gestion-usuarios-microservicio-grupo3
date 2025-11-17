<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = \App\Models\User::class;

    public function definition()
    {
        $faker = \Faker\Factory::create('es_ES');

        return [
            'name' => $faker->name(),
            'email' => $faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password123'), // contraseña por defecto
            'telefono' => '09' . $faker->numberBetween(10000000, 99999999),
            'perfil' => $faker->randomElement(['user','editor']),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin()
    {
        return $this->state(fn(array $attributes) => [
            'perfil' => 'admin',
            'email' => 'admin@grupo3.com',
            'password' => Hash::make('admin1234'),
        ]);
    }
}
