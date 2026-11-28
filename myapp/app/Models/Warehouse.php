<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    protected $fillable = ['name', 'location', 'status'];
    protected $casts = ['status' => 'boolean'];
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    
    }
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
