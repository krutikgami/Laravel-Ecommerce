<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function productDraftsCreated(): HasMany
    {
        return $this->hasMany(ProductDraft::class,'created_by_id');
    }

    public function productDraftsUpdated(): HasMany
    {
        return $this->hasMany(ProductDraft::class, 'updated_by_id');
    }

    public function productPublishedCreated(): HasMany
    {
        return $this->hasMany(ProductPublished::class, 'created_by_id');
    }

    public function productPublishedUpdated(): HasMany
    {
        return $this->hasMany(ProductPublished::class, 'updated_by_id');
    }
}
