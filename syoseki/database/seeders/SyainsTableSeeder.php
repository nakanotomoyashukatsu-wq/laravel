<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SyainsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('syains')->insert([
            [
                'name' => 'taro',
                'pass' => 'taropass', 
                'role' => 1,                  // 💡 管理者権限など
                'created_at' => now(),              // 💡 timestamp属性用
                'updated_at' => now()               // 💡 timestamp属性用
            ],
            [
                'name' => 'hanako',
                'pass' => 'hanakopass',
                'role' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ]
    ]);
    }
}
