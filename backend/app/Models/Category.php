<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Category extends Model
{
    use HasFactory,SoftDeletes,Searchable;

     protected $fillable = ['name', 'is_active', 'created_by_id', 'updated_by_id', 'deleted_at'];

    public function productDrafts()
    {
        return $this->hasMany(ProductDraft::class);
    }

    public function productPublished()
    {
        return $this->hasMany(ProductPublished::class);
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function toSearchableArray()
    {
        return[
            'name'=> $this->name,
            'is_active'=> $this->is_active,
        ];
    }
}
