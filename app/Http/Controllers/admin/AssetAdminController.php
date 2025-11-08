<?php

namespace App\Http\Controllers\admin;
use App\Models\Asset;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session;
class AssetAdminController extends Controller
{
    /**
     * Displays all users/assets in the admin dashboard.
     * Maps to GET /admin
     */
    public function index()
    {
        // Join asset_laptops with stocks and users based on laptop_asset_id
        $assets = DB::table('asset_laptops')
            ->leftJoin('stocks', 'asset_laptops.laptop_asset_id', '=', 'stocks.laptop_asset_id')
            ->leftJoin('users', 'asset_laptops.laptop_asset_id', '=', 'users.laptop_asset_id')
            ->select(
                'asset_laptops.laptop_asset_id',
                'asset_laptops.mac_or_win',
                'asset_laptops.device_model',
                'asset_laptops.chip',
                'asset_laptops.memory',
                'asset_laptops.storage_gb',
                'asset_laptops.SerialNumber',
                
                // fields from stocks
                'stocks.name as stock_name',
                'stocks.department as stock_department',
                'stocks.os as stock_os',
                'stocks.factory_reset as stock_factory_reset',
                'stocks.filevault_bitlocker as stock_filevault_bitlocker',
                'stocks.Admin_with_the_new_password as stock_Admin_with_the_new_password',
                // fields from users
                'users.name as user_name',
                'users.department as user_department',
                'users.team as user_team',
                'users.email as user_email',
                'users.os as user_os',
                'users.available_storage_gb as user_available_storage_gb',
                'users.GoogleAuth as user_GoogleAuth',
                'users.Speedometer as user_Speedometer',
                'users.Apple_ID_Microsoft_account as user_Apple_ID_Microsoft_account',
                'users.Admin_with_the_new_password as user_Admin_with_the_new_password',
                'users.User_Type as user_User_Type',
                'users.filevault_bitlocker as user_filevault_bitlocker',
                'users.MicrosoftAuth as user_MicrosoftAuth',
                'users.ChatworkAuth as user_ChatworkAuth',
                'users.ms as user_ms',
                'users.ms2 as user_ms2'
            )
            ->get();

        return view('admin.manage_assets', compact('assets'));
    }

    /**
     * Displays the form to add a new asset.
     * Maps to GET /admin/assets/add
     */
    public function showAddAssetForm()
    {
        return view('admin.add_asset'); // your Blade form
    }

    /**
     * Creates a new asset record in both the users and stock tables (Transactional).
     * Maps to POST /admin/assets/add
     */
    public function addNewAsset(Request $request)
    {
        try {
            // ✅ Validate against the asset_laptops table
            $validated = $request->validate([
                'laptop_asset_id' => 'required|string|max:255|unique:asset_laptops,laptop_asset_id',
                'mac_or_win' => ['required', 'string', Rule::in(['Mac', 'Win'])],
                'device_model' => 'nullable|string|max:255',
                'chip' => 'nullable|string|max:255',
                'memory' => 'nullable|string|max:255',
                'storage_gb' => 'nullable|numeric|min:0',
                'SerialNumber' => 'required|string|max:255',
                'os' => 'nullable|string|max:255',
            ]);


            DB::beginTransaction();

            $assetData = collect($validated)->except('os')->toArray();

            Asset::create($assetData);
            
            // ✅ Prepare data to insert into stocks
            $stockData = [
                'laptop_asset_id' => $validated['laptop_asset_id'],
                'name' => 'STOCK',
                'department' => 'STOCK in Citilight',
                'os' => $validated['os'] ?? null,
                'factory_reset'=>1,
                'filevault_bitlocker' => 1,
                'Admin_with_the_new_password'=>1,
            ];

            Stock::create($stockData);

            DB::commit();

            return redirect('/admin')->with('success', 'New asset added successfully!');
        } 
        catch (ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } 
        catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Asset Creation Error: ' . $e->getMessage());
            return back()->with('error', 'A server error occurred while creating the asset.');
        }
    }


    /**
     * Handles single-column updates and asset transfers (STOCK <-> User).
     * Maps to PUT /admin/assets/update/{laptop_asset_id}
     */
    public function updateAsset(Request $request, string $laptop_asset_id)
    {
        $modelAlias = 'UNKNOWN';

        try {
            // --- 1. Validation and Variable Definition ---
            $validated = $request->validate([
                'column' => 'required|string',
                'model' => ['required', Rule::in(['Asset', 'Stock', 'User'])],
                'value' => 'nullable',
            ]);

            $column = $validated['column'];
            $modelAlias = $validated['model'];
            $modelName = "\\App\\Models\\" . $modelAlias;
            $newValue = trim($validated['value']);
            $isNameColumn = ($column === 'name');
            $isReturningToStock = (strtoupper($newValue) === 'STOCK');
            
            DB::beginTransaction();
            
            // Fetch records to determine current state
            $userRecord = User::where('laptop_asset_id', $laptop_asset_id)->first();
            $stockRecord = Stock::where('laptop_asset_id', $laptop_asset_id)->first();
            $isCurrentlyAssigned = (bool)$userRecord;
            $isCurrentlyInStock = (bool)$stockRecord;
            
            // --- 2. Asset Transfer Logic (Only for the 'name' column) ---
            if ($isNameColumn) {
                
                // A. Transfer from User to Stock (User returns asset)
                if ($isCurrentlyAssigned && $isReturningToStock) {
                    
                    $userRecord->delete(); // Delete the User record

                    // Create the Stock record with defaults
                    Stock::create([
                        'laptop_asset_id' => $laptop_asset_id,
                        'name' => 'STOCK',
                        'department' => 'STOCK in Citilight',
                        'filevault_bitlocker' => 1, // Reset value
                        'Admin_with_the_new_password' => 1, // Reset value
                        // You must add other non-nullable Stock fields here
                    ]);
                    
                    DB::commit();
                    return response()->json(['success' => true, 'message' => "Asset returned to STOCK."], 200);

                } 
                
                // B. Transfer from Stock to User (Asset assignment)
                elseif ($isCurrentlyInStock && !$isReturningToStock) {
                    
                    $stockRecord->delete(); // Delete the Stock record

                    // Create the new User record
                    User::create([
                        'laptop_asset_id' => $laptop_asset_id,
                        'name' => $newValue,
                        'department' => 'Assigned', 
                        'email' => $newValue . '@example.com', // Example default email
                        // You must add other non-nullable User fields here
                    ]);
                    
                    DB::commit();
                    return response()->json(['success' => true, 'message' => "Asset assigned to user {$newValue}."], 200);
                }
            }

            // --- 3. Standard Single-Column Update Logic (Non-Transfer) ---
            
            $record = $modelName::where('laptop_asset_id', $laptop_asset_id)->first();
            
            if (!$record) {
                 DB::rollBack();
                 return response()->json(['success' => false, 'message' => "Record not found for direct update."], 404);
            }
            
            // Check if value is the same 
            if (isset($record->{$column}) && (string)$record->{$column} === (string)$newValue) {
                 DB::rollBack();
                 return response()->json(['success' => false, 'message' => "The value is already '{$newValue}'. No update was performed."], 200);
            }

            // Perform the standard single-column update
            $record->{$column} = $newValue;
            $saveSuccess = $record->save();

            if (!$saveSuccess) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => "Database error: Update failed to save record."], 500);
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => "Successfully updated {$column} for asset {$laptop_asset_id} to '{$newValue}'."], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Asset Update Fatal Error for ID [{$laptop_asset_id}] and Model [{$modelAlias}]: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error during update: ' . $e->getMessage()
            ], 500);
        }
    }


    public function deleteAsset(string $laptop_asset_id)
    {
        try {
            DB::beginTransaction();

            // Delete dependent child rows first
            \App\Models\Stock::where('laptop_asset_id', $laptop_asset_id)->delete();
            \App\Models\User::where('laptop_asset_id', $laptop_asset_id)->delete();

            // Then delete the main asset
            $assetDeleted = \App\Models\Asset::where('laptop_asset_id', $laptop_asset_id)->delete();

            if (!$assetDeleted) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Asset not found.'
                ], 404);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Asset {$laptop_asset_id} and related records successfully deleted."
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Asset Deletion Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'A server error occurred during deletion.'
            ], 500);
        }
    }

    public function showAdminLoginForm()
    {
        return view('admin.admin_login_form');
    }
    public function tempAdminLogin(Request $request)
    {
        // Hardcoded credentials for development/testing ONLY
        $HARDCODED_USERNAME = 'admin@gmail.com';
        $HARDCODED_PASSWORD = 'assetmanagetest';
        
        // 1. Validate incoming credentials
        $credentials = $request->validate([
            'email' => ['required', 'string'], // Using 'email' field for the username
            'password' => ['required', 'string'],
        ]);

        // 2. Check against Hardcoded Credentials
        if ($credentials['email'] === $HARDCODED_USERNAME && $credentials['password'] === $HARDCODED_PASSWORD) {
            
            // Set a unique session key to flag the user as a logged-in admin.
            // THIS IS THE MANUAL AUTHENTICATION.
            Session::put('is_admin_logged_in', true);
            $request->session()->regenerate();
            
            // 3. Redirect to the admin dashboard on success
            return redirect()->route('admin.dashboard');
        }

        // 4. Authentication failed - Redirect back to form with an error
        return back()->withInput()->withErrors([
            'email' => 'Invalid username or password.',
        ]);
    }
}