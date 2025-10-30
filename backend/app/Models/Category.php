<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

     protected $fillable = ['name', 'is_active', 'created_by_id', 'updated_by_id'];

    public function productDrafts()
    {
        return $this->hasMany(ProductDraft::class);
    }

    public function productPublished()
    {
        return $this->hasMany(ProductPublished::class);
    }
}
