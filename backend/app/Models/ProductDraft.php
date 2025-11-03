<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class ProductDraft extends Model
{
    use HasFactory, SoftDeletes,Searchable;

    protected $fillable = [
        'name', 'ws_code', 'category_id', 'combination',
        'is_assured', 'is_live', 'is_discontinued', 'is_active',
        'published_at', 'created_by_id', 'updated_by_id', 'deleted_at'
    ];

    protected $casts = [
        'is_assured' => 'boolean',
        'is_live' => 'boolean',
        'is_discontinued' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function productPublished()
    {
        return $this->hasOne(ProductPublished::class, 'product_draft_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function molecules()
    {
        return $this->belongsToMany(Molecule::class, 'product_molecules', 'product_id', 'molecule_id');
    }

   public function syncMolecules(array $moleculeIds)
    {
        // Sync the pivot table
        $this->molecules()->sync($moleculeIds);
        // Fetch molecule names
        $names = $this->molecules()->pluck('name')->toArray();
        // Generate combination string
        $combination = implode(', ', $names);
        // Update the combination field
        $this->update(['combination' => $combination]);
        return $this;
    }
    
    public function createImage(array $data)
    {
        $this->images()->create($data);
        return $this;
    }

    public function toSearchableArray()
    {
        return[
            'name'=> $this->name,
            'ws_code'=> $this->ws_code,
            'combination'=> $this->combination,
            'is_active'=> $this->is_active,
            'is_assured'=> $this->is_assured,
            'is_live'=> $this->is_live,
            'is_discontinued'=> $this->is_discontinued
        ];
    }
}
