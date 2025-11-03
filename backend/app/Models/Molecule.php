<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Laravel\Scout\Searchable;

class Molecule extends Model
{
    use HasFactory,SoftDeletes,Searchable;
    
     protected $fillable = ['name', 'is_active', 'created_by_id', 'updated_by_id','deleted_at'];

    public function productDrafts()
    {
        return $this->belongsToMany(ProductDraft::class, 'product_molecules', 'molecule_id', 'product_id');
    }

    public function productPublished()
    {
        return $this->belongsToMany(ProductPublished::class, 'product_molecules', 'molecule_id', 'product_id');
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
