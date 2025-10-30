<?php

namespace App\Http\Controllers;

use App\Models\User; 
use App\Models\Asset; 
use App\Models\Stock; 
use Illuminate\Http\Request;

class AssetDisplayController extends Controller
{
    public function index()
    {
        // 1. Dữ liệu Users (Join với Asset để lấy thông tin đầy đủ)
        $speedometerStats = \DB::table('users')
        ->selectRaw('AVG(Speedometer) as avg_speed, STDDEV(Speedometer) as std_speed')
        ->first();

        // Lấy giá trị thống kê
        $avgSpeed = $speedometerStats->avg_speed ?? 0;
        $stdSpeed = $speedometerStats->std_speed ?? 1; // Dùng 1 để tránh chia cho 0

        // Tính Z-Score: (X - AVG) / STDDEV
        $zScoreFormula = "(users.Speedometer - {$avgSpeed}) / {$stdSpeed}";
        $usersData = User::join('asset_laptops', 'users.laptop_asset_id', '=', 'asset_laptops.laptop_asset_id')
            ->select(
                'users.name', 
                'users.department',
                'users.team', 
                'users.email', 
                'users.laptop_asset_id as asset_id_users',
                'asset_laptops.mac_or_win as typeos',
                'users.os',
                \DB::raw('asset_laptops.storage_gb - users.available_storage_gb AS calculated_used_storage_gb'),
                'users.available_storage_gb',
                \DB::raw('users.available_storage_gb/asset_laptops.storage_gb AS availability_percent_used_storage_gb'),
                'users.FileVault_Bitlocker',
                'users.User_Type',
                'users.Admin_with_the_new_password',
                'users.Apple_ID_Microsoft_account',
                'users.Speedometer',
                \DB::raw("ROUND({$zScoreFormula},2) AS calculated_speedometer_zscore"),
                \DB::raw("ROUND(50 + {$zScoreFormula}*10,2) AS calculated_speedometer_tscore"),
                'users.GoogleAuth',
                'users.ChatworkAuth',
                'users.ms',
                'users.ms2',
                'users.MicrosoftAuth')
            ->get();

        // 2. Dữ liệu Stocks (Join với Asset để lấy thông tin đầy đủ)
        $stocksData = Stock::join('asset_laptops', 'stocks.laptop_asset_id', '=', 'asset_laptops.laptop_asset_id')
            ->select(
                'stocks.name',
                'stocks.department', // Đã sửa lỗi chính tả
                'stocks.laptop_asset_id as asset_id_stock',
                
                'asset_laptops.mac_or_win as macorwin', // Đã sửa alias
                'stocks.os',     
                'stocks.factory_reset',
                'stocks.filevault_bitlocker', // Đã sửa lỗi chính tả
                'stocks.admin_with_the_pass' // Đã sửa lỗi chính tả
            )
            ->get();
        // 3. Dữ liệu Asset Laptops (Lấy thông tin tĩnh của tất cả tài sản)
       $assetsData = Asset::select(
                'asset_laptops.*', // Lấy TẤT CẢ các cột từ bảng tài sản tĩnh
                
                \DB::raw("IFNULL(u.name, 'STOCK') as current_assignment_name"),
        
                // SỬA LỖI CHÍNH TẢ Ở ĐÂY: s.deparment -> s.department
                \DB::raw("IFNULL(u.department, s.department) as current_assignment_department"),
                
                // GỘP CỘT TEAM (Giữ nguyên)
                \DB::raw("IFNULL(u.team, 'N/A') as current_assignment_team")
            )
            // LEFT JOIN với bảng users (dùng alias 'u')
            ->leftJoin('users as u', 'asset_laptops.laptop_asset_id', '=', 'u.laptop_asset_id')
            // LEFT JOIN với bảng stocks (dùng alias 's')
            ->leftJoin('stocks as s', 'asset_laptops.laptop_asset_id', '=', 's.laptop_asset_id')
            ->get();

        // Truyền cả 3 biến dữ liệu sang View
        return view('asset_display', [
            'usersData' => $usersData,
            'stocksData' => $stocksData,
            'assetsData' => $assetsData,
        ]);
    }
}