<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPublished extends Model
{
    use HasFactory;


    protected $fillable = [
        'product_draft_id', 'name', 'ws_code', 'category_id', 'combination',
        'is_assured', 'is_live', 'is_discontinued', 'is_active',
        'created_by_id', 'updated_by_id', 'deleted_at'
    ];

    protected $casts = [
        'is_assured' => 'boolean',
        'is_live' => 'boolean',
        'is_discontinued' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function draft()
    {
        return $this->belongsTo(ProductDraft::class, 'product_draft_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function images()
    {
        return $this->hasManyThrough(
            ProductImage::class,   // Final model
            ProductDraft::class,   // Intermediate model
            'id',                  // Foreign key on drafts table (draft.id)
            'product_id',          // Foreign key on images table
            'product_draft_id',    // Local key on published table
            'id'                   // Local key on drafts table
        );
    }
    public function molecules()
    {
        return $this->belongsToMany(
            Molecule::class,
            'product_molecules',
            'product_id',   // Pivot column referencing product_drafts.id
            'molecule_id'
        )->using(ProductDraft::class)
         ->withTimestamps();
    }

     public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

}
