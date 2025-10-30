<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Stock extends Model
{
    protected $table = 'stocks'; 
    protected $primaryKey = 'laptop_asset_id'; // Vì cột này là PK/FK
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = [
        'name', 
        'department', 
        'mac_or_win', 
        'os', 
        'factory_reset', 
        'filevault_bitlocker', 
        'admin_with_the_pass'
    ];
}