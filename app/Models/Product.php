<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'location',
        'quantity',
        'total_quantity',
        'condition',
        'status',
        'image',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
