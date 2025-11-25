<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- 1. Import this
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'current_inventory',
        'avg_sales_per_week',
        'days_to_replenish'
    ];
}
