<?php
namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
// KHÔNG CẦN DÒNG NÀY: use App\Http\Controllers\Controller;
// Class sẽ tự động tìm thấy Controller gốc

class AssetUpdateController extends \App\Http\Controllers\Controller
{
    public function updateStatus(Request $request)
    {
        // 1. Xác thực dữ liệu đầu vào
        $validated = $request->validate([
            'laptop_asset_id' => 'required|string',
            'column' => 'required|string',
            'value' => 'required|string',
        ]);
        
        // 2. Định nghĩa cột được phép cập nhật (BẢO MẬT: CHỈNH SỬA Ở ĐÂY)
        $allowedColumns = [
            'FileVault_Bitlocker',
            'User_Type',                       // Cột mới
            'Admin_with_the_new_password',     // Cột mới
            'Apple_ID_Microsoft_account', 
            'os',
            'available_storage_gb',
            'Speedometer',     
        ]; 
        
        if (!in_array($validated['column'], $allowedColumns)) {
             // 400 Bad Request: Lỗi bảo mật
             return response()->json(['success' => false, 'message' => 'Lỗi bảo mật: Cột cập nhật không hợp lệ.'], 400);
        }

        try {
            // 3. Tìm bản ghi User
            // Đảm bảo Model User đã được cấu hình Primary Key đúng là 'laptop_asset_id'
            $user = User::where('laptop_asset_id', $validated['laptop_asset_id'])->first();

            if (!$user) {
                // 404 Not Found
                return response()->json(['success' => false, 'message' => 'Không tìm thấy tài sản để cập nhật.'], 404);
            }

            // 4. Cập nhật giá trị và lưu
            $user->{$validated['column']} = $validated['value'];
            $user->save();

            return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công.']);

        } catch (\Throwable $e) { // Dùng Throwable để bắt tất cả lỗi
            // 5. Xử lý lỗi server
            \Log::error('Lỗi cập nhật toggle: ' . $e->getMessage(), ['request' => $request->all()]);
            // 500 Internal Server Error
            return response()->json(['success' => false, 'message' => 'Lỗi server khi cập nhật dữ liệu.'], 500);
        }
    }
}