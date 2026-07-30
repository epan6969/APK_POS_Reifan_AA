<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Jenis;   // ← tambahkan baris ini

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        $harga_beli = $this->faker->numberBetween(10000, 500000);

        return [
            'user_id' => User::factory(),
            'jenis_id' => Jenis::factory(),
            'foto' => 'produk/' . $this->faker->uuid() . '.jpg',
            'nama' => $this->faker->word(),
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_beli + $this->faker->numberBetween(5000, 100000),
            'stok' => $this->faker->numberBetween(1, 500),
        ];
    }
}