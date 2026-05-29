<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Syoseki extends Model
{
    use HasFactory;

    // データベースの書籍テーブル名が「syosekis」の場合はここを指定します
    protected $table = 'syosekis';

    // もし「この書籍に紐づく過去のレビュー」を一緒に取得したい場合は、ここにリレーションを書きます
    public function reviews()
    {
        // Reviewモデル（レビュー用テーブル）との一対多の繋がりを定義
        // ※第2引数にはレビューテーブル側にある「書籍IDの列名（例: syoseki_id）」を指定してください
        return $this->hasMany(Review::class, 'syoseki_id', 'id');
    }
}
