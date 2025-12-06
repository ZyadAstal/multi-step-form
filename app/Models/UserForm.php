<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserForm extends Model
{
    use HasFactory;

    protected $table = 'users_forms';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'favorite_color',
        'hobby',
        'notes'
    ];

    /**
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
