<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'code_member',
        'name_member',
        'address',
        'telefone'
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class, 'member_id', 'id');
    }
}
