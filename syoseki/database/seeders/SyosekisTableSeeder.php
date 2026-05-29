<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SyosekisTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('syosekis')->insert([
            [
                'isbn' => 4295017930, 
                'title' => 'スッキリわかるJava入門 第4版',          
                'author' => '国本大悟',
                'url' => '4295017930.png',
                'created_at' => now(),              // 💡 timestamp属性用
                'updated_at' => now()               // 💡 timestamp属性用
            ],
            [
                'isbn' => 4815624313, 
                'title' => '新しいLinuxの教科書 第2版',          
                'author' => '三宅英明',
                'url' => '4815624313.png',
                'created_at' => now(),              // 💡 timestamp属性用
                'updated_at' => now()               // 💡 timestamp属性用
            ],
            [
                'isbn' => 9784798176444, 
                'title' => 'スラスラわかるJavaScript 新版',          
                'author' => '桜庭洋之',
                'url' => '9784798176444.png',
                'created_at' => now(),              // 💡 timestamp属性用
                'updated_at' => now()               // 💡 timestamp属性用
            ]
    ]);
    }
}
