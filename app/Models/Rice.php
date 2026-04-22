<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rice extends Model
{
    protected $table = 'rices';  // Add this line!
    
    protected $fillable = ['name', 'price', 'stock', 'description'];
}