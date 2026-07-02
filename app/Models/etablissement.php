<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class etablissement extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','description','contact','localisation','ouverture','fermeture','picture1','picture2','picture3','picture4','picture5','ville_id',
        'user_id','category_id','type_id',
    ];

    public function category(){
        return $this->belongsTo(category::class);
    }

    public function type(){
        return $this->belongsTo(Type::class);
    }
    public function ville(){
        return $this->belongsTo(Ville::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
