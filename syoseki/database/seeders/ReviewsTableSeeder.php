<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('reviews')->insert([
            [
                'comment' => 'test_comment', 
                'rating' => 1,                  
                'syoseki_id' => 1,
                'syain_id' => 1,
                'created_at' => now(),              // 💡 timestamp属性用
                'updated_at' => now()               // 💡 timestamp属性用
            ]
    ]);
    }
}
