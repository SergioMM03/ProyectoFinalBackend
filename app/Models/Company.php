<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','code','address','contact_name','phone','email','commission_percentage','category_id','user_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    /**
     * Relación con el usuario propietario de la empresa.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
