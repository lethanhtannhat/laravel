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
        // 1. Users data
        $speedometerStats = \DB::table('users')
        ->selectRaw('AVG(Speedometer) as avg_speed, STDDEV(Speedometer) as std_speed')
        ->first();

        
        $avgSpeed = $speedometerStats->avg_speed ?? 0;
        $stdSpeed = $speedometerStats->std_speed ?? 1; 

        //Count Z-Score: (X - AVG) / STDDEV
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
                \DB::raw('round(users.available_storage_gb/asset_laptops.storage_gb*100,2) AS availability_percent_used_storage_gb'),
                'users.filevault_bitlocker',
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

        // 2. Stocks data
        $stocksData = Stock::join('asset_laptops', 'stocks.laptop_asset_id', '=', 'asset_laptops.laptop_asset_id')
            ->select(
                'stocks.name',
                'stocks.department',
                'stocks.laptop_asset_id as asset_id_stock',
                
                'asset_laptops.mac_or_win as macorwin',
                'stocks.os',     
                'stocks.factory_reset',
                'stocks.filevault_bitlocker',
                'stocks.Admin_with_the_new_password'
            )
            ->get();
        // 3. Asset Laptops Data
       $assetsData = Asset::select(
                'asset_laptops.*', // Get all columns
                
                \DB::raw("IFNULL(u.name, 'STOCK') as current_assignment_name"),
        
                
                \DB::raw("IFNULL(u.department, s.department) as current_assignment_department"),
                
                
                \DB::raw("IFNULL(u.team, 'N/A') as current_assignment_team")
            )
        
            ->leftJoin('users as u', 'asset_laptops.laptop_asset_id', '=', 'u.laptop_asset_id')
            
            ->leftJoin('stocks as s', 'asset_laptops.laptop_asset_id', '=', 's.laptop_asset_id')
            ->get();

        // 4. Return the data to the view
        return view('asset_display', [
            'usersData' => $usersData,
            'stocksData' => $stocksData,
            'assetsData' => $assetsData,
        ]);
    }
}