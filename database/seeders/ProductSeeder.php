<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     *  @return void
     */
    public function run()
    {
        //
        DB::table('products')->insert([
            'name' => "Iphone 13",
            'description' => "Telefono mobil de apple",
            'amount' => 650
        ]);
        DB::table('products')->insert([
            'name' =>"ipad 11 pro",
            'description' => "tablet de apple",
            'amount' => 600
        ]);
        DB::table('products')->insert([
            'name' => "Playstation",
            'description' => "consola de juego",
            'amount' => 480
        ]);
    }
}
