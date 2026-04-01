<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookshelfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bookshelf')->insert([
            'code' => 'MLK019',
            'name' => "Rak 2"
        ]);
        DB::table('bookshelf')->insert([
            'code' => 'MLK020',
            'name' => "Rak 3"
        ]);
        DB::table('bookshelf')->insert([
            'code' => 'MLK021',
            'name' => "Rak 4"
        ]);
        DB::table('bookshelf')->insert([
            'code' => 'MLK022',
            'name' => "Rak 5"
        ]);
    }
}
