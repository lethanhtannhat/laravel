<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stocks'; 
    protected $primaryKey = 'laptop_asset_id';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    
    // Allow mass assignment on all fields we modify
    protected $guarded = [];
}
