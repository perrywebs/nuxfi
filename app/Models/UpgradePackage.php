<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpgradePackage extends Model
{
    use HasFactory;

    protected $table = 'upgrade_packages';

    protected $fillable = [
        'name',
        'description',
        'price',
        'currency',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function requests()
    {
        return $this->hasMany(UpgradeRequest::class, 'upgrade_package_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'account_level_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }
}
