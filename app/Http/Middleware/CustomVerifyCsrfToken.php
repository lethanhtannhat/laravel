<?php

namespace App\Http\Middleware;

// Rất quan trọng: Kế thừa từ Middleware gốc
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class CustomVerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // THÊM NGOẠI LỆ CHO ROUTE API CỦA BẠN VÀO ĐÂY
        '/api/asset/update-status', 
    ];
}