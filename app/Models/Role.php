<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Role extends Model
{
    use HasFactory; 
    protected $fillable = [
        'name'
    ];

    public function user()
    {
        return $this->hasmany(User::class, 'role_id');
        
    }
}
