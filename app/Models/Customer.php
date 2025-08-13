<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name','email','phone','note'];

    // 簡易検索（名前/メール）
    public function scopeSearch($q, ?string $kw) {
        if (!$kw) return $q;
        return $q->where(function($qq) use ($kw) {
            $qq->where('name','like',"%{$kw}%")
               ->orWhere('email','like',"%{$kw}%");
        });
    }
}
