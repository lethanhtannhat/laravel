<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class User extends Model
{
    protected $table = 'users'; 
    protected $primaryKey = 'laptop_asset_id'; // Giả sử bạn dùng asset_id làm PK
    protected $keyType = 'string';
    public $timestamps = false; // Tắt nếu không có created_at/updated_at
}