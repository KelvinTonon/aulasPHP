<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'name'=>'Catecismo Igreja Católica',
            'price'=> '39.90',
            'description'=> 'O Catecismo da Igreja Católica é uma exposição completa e sistemática da fé e doutrina católica, fundamentada na Sagrada Escritura, Tradição viva da Igreja e Magistério autêntico',
            'created_at'=>'1992-12-07',
        ]);

        DB::table('products')->insert([
            'name'=>'Bibliografia: Carlo Acutis',
            'price'=> '42.90',
            'description'=> 'A obra apresenta a história de vida de um garoto comum e original, mas já reconhecido mundialmente como modelo de santidade na era digital',
            'created_at'=>'2008-05-26',
        ]);

        DB::table('products')->insert([
            'name'=>'Livro Itinerário dos 40 Dias com São Miguel Arcanjo',
            'price'=>'42.31',
            'description'=>'Itinerário dos 40 dias com São Miguel 2025 guia sua oração e fortalecimento espiritual com temas diários, reflexões e espaço para anotações pessoais.',
            'created_at' => '2018-06-04',
        ]);
    }
}
