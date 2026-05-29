<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 💡 自分たちが作った3つのシーダーを、エラーの出ない正しい順番で呼び出します！
        $this->call([
            SyosekisTableSeeder::class, // 1. まずは本（親）
            SyainsTableSeeder::class,   // 2. 次に社員（親）
            ReviewsTableSeeder::class,  // 3. 最後にレビュー（子）
        ]);
    }
}