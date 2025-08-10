<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            'nome' => 'Joao da Silva',
            'email' => 'joao@exemplo.com',
            'telefone' => '(00) 91310655',
            'data_nascimento' => '1990-05-20',
        ]);

        DB::table('contacts')->insert([
            'nome' => 'Maria Souza',
            'email' => 'maria@exemplo.com',
            'telefone' => '(00) 91310659',
            'data_nascimento' => '1990-05-21',
        ]);
    }
}
