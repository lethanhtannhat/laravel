{{-- resources/views/asset_display.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Asset Manager Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    /* VARIABLES (Tuỳ chỉnh dễ dàng hơn) */
    :root {
        --sidebar-width: 250px; /* Chiều rộng cố định của Sidebar */
        --primary-color: #007bff; /* Màu chủ đạo: Xanh dương */
        --secondary-bg: #f4f6f9; /* Nền khu vực nội dung */
        --border-color: #e0e6ed;
        --text-color: #495057;
        --active-bg-color: #007bff;
        --active-text-color: #ffffff;
        --hover-bg-color: #e9f2ff;
        --hover-text-color: #0056b3;
        --padding-horizontal: 20px; /* Khoảng đệm ngang bên trong Sidebar */
    }

    /* --- CSS CHO BỐ CỤC SIDEBAR --- */
    .main-container {
        display: flex;
        min-height: 100vh;
        background-color: #ffffff;
    }

    .sidebar {
        width: var(--sidebar-width);
        background-color: #ffffff;
        /* Rất quan trọng: Bỏ padding ngang (left/right) khỏi sidebar */
        padding: 20px 0;
        border-right: 1px solid var(--border-color);
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
        z-index: 10;
    }

    .content-area {
        flex-grow: 1;
        padding: 30px;
        background-color: var(--secondary-bg);
    }

    /* --- CSS CHO MENU NAVIGATION CỐ ĐỊNH LỀ VÀ HIỆU ỨNG TRÀN LỀ --- */
    .nav-list {
        list-style: none;
        padding: 0; /* Loại bỏ padding mặc định của ul */
        margin: 0;
    }

    .nav-item {
        margin-bottom: 4px; /* Khoảng cách giữa các mục menu */
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        /* Sử dụng biến padding ngang */
        padding: 12px var(--padding-horizontal);
        text-decoration: none;
        color: var(--text-color);
        /* Bỏ border-radius ở trạng thái bình thường */
        transition: all 0.3s ease;
        font-size: 1.05em;
    }

    /* Hiệu ứng TRÀN LỀ và BO GÓC cho mục ACTIVE/HOVER */
    .nav-link:hover {
        background-color: var(--hover-bg-color);
        color: var(--hover-text-color);
        /* Hiệu ứng tràn lề bên phải */
        transform: scaleX(1.05);
        transform-origin: left;
    }

    .nav-link.active {
        background-color: var(--active-bg-color);
        color: var(--active-text-color);
        font-weight: 600;

        /* Quan trọng: Tạo hiệu ứng TRÀN LỀ */
        /* Chiều rộng bằng sidebar + 10px để nó tràn ra */
        width: calc(var(--sidebar-width) - 40px);
        margin-left: -5px; /* Dịch sang trái một chút để canh giữa hiệu ứng tràn */

        /* Bo góc ở đây */
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;

        /* Bóng đổ phía dưới và bên phải */
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        z-index: 1; /* Đảm bảo nó nằm trên đường border của sidebar */
        position: relative; /* Cần thiết cho z-index */
    }
    
    /* CSS cho Icon (điều chỉnh kích thước và căn chỉnh) */
    .nav-link .icon {
        font-size: 1.3em;
        line-height: 1; /* Căn chỉnh icon cho đúng giữa */
    }

    /* --- CSS Bảng (Giữ nguyên) --- */
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background-color: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }
    
    th, td { 
        border: 1px solid var(--border-color); 
        padding: 12px 15px;
        text-align: left;
    }
    
    th { 
        background-color: var(--secondary-bg); 
        color: var(--text-color);
        font-weight: 600;
        text-transform: uppercase;
    }
    table tr:nth-child(even) {
        background-color: #f8f9fa;
    }
    /* CSS cho Toggle Switch */
    .switch {
        position: relative;
        display: inline-block;
        width: 40px; /* Chiều rộng tổng thể */
        height: 24px; /* Chiều cao tổng thể */
    }

    /* Ẩn input mặc định */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* Thanh trượt (Slider) */
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc; /* Màu nền khi OFF */
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 4px; /* Vị trí ban đầu */
        bottom: 4px;
        background-color: white;
        transition: .4s;
    }

    /* Màu khi ON */
    input:checked + .slider {
        background-color: #3498db; 
    }

    /* Di chuyển nút tròn sang phải khi ON */
    input:checked + .slider:before {
        transform: translateX(16px);
    }

    /* Bo tròn nút (kiểu pill) */
    .slider.round {
        border-radius: 24px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>
</head>
<body>

    <h1>Asset Management</h1>

    <div class="main-container">
        
        {{-- LEFT: SIDEBAR NAVIGATION --}}
        <div class="sidebar">
            <a href="javascript:void(0)" class="nav-link active" onclick="openTab(event, 'Users')">
                👥 User
            </a>
            <a href="javascript:void(0)" class="nav-link" onclick="openTab(event, 'Stocks')">
                📦 Stock
            </a>
            <a href="javascript:void(0)" class="nav-link" onclick="openTab(event, 'Assets')">
                💻 All Laptop Asset Id
            </a>
        </div>
        
        {{-- RIGHT: CONTENT --}}
        <div class="content-area">

            {{-- USERS --}}
            <div id="Users" class="tab-pane active">
                <h3></h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th><th>Department</th><th>Team</th><th>Email</th><th>Laptop Asset ID</th><th>Mac or Win</th><th>OS</th><th>Used Storage (GB)</th><th>Available Storage (GB)</th><th>Available Storage (%)</th><th>FileVault / BitLocker</th><th>User Type</th><th>Admin Password</th><th>Apple ID / Microsoft Account</th><th>Speedometer</th><th>Speedometer ZScore</th><th>Speedometer TScore</th><th>Google Auth</th><th>Chatwork Auth</th><th>ms</th><th>ms2</th><th>Microsoft Auth</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usersData as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->department }}</td>
                                <td>{{ $user->team }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->asset_id_users }}</td>
                                <td>{{ $user->typeos }}</td>
                                <td>
                                    <input 
                                        type="text" 
                                        value="{{ $user->os }}" 
                                        style="width: 150px;" 
                                        data-asset-id="{{ $user->laptop_asset_id }}" 
                                        data-column="os" 
                                        onblur="updateInput(this)">
                                </td>
                                <td>{{ $user->calculated_used_storage_gb }}</td>
                                <td>
                                    <input 
                                        type="number" 
                                        value="{{ $user->available_storage_gb }}" 
                                        style="width: 80px; text-align: center;" 
                                        data-asset-id="{{ $user->laptop_asset_id }}" 
                                        data-column="available_storage_gb" 
                                        onblur="updateInput(this)"
                                        step="0.01">
                                </td>
                                <td>{{ $user->availability_percent_used_storage_gb }}</td>
                                <td>
                                    <label class="switch">
                                        {{-- Checkbox 'on' or'off' --}}
                                        <input 
                                            type="checkbox" 
                                            data-asset-id="{{ $user->laptop_asset_id }}" 
                                            data-user-id="{{ $user->user_id ?? '' }}"
                                            data-column="FileVault_Bitlocker"
                                            {{ $user->FileVault_Bitlocker == 'On' ? 'checked' : '' }}
                                            onchange="updateToggle(this)">
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>
                                    <select name="User_Type" 
                                            data-asset-id="{{ $user->laptop_asset_id }}" 
                                            data-column="User_Type" 
                                            onchange="updateSelection(this)">
                                        <option value="Admin" {{ $user->User_Type == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="Standard" {{ $user->User_Type == 'Standard' ? 'selected' : '' }}>Standard</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="Admin_Password" 
                                            data-asset-id="{{ $user->laptop_asset_id }}" 
                                            data-column="Admin_with_the_new_password" 
                                            onchange="updateSelection(this)">
                                        <option value="Ok" {{ $user->Admin_with_the_new_password == 'Ok' ? 'selected' : '' }}>Ok</option>
                                        <option value="Not yet" {{ $user->Admin_with_the_new_password == 'Not yet' ? 'selected' : '' }}>Not yet</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="Apple_ID" 
                                            data-asset-id="{{ $user->laptop_asset_id }}" 
                                            data-column="Apple_ID_Microsoft_account" 
                                            onchange="updateSelection(this)">
                                        <option value="Sign in" {{ $user->Apple_ID_Microsoft_account == 'Sign in' ? 'selected' : '' }}>Sign in</option>
                                        <option value="Sign out" {{ $user->Apple_ID_Microsoft_account == 'Sign out' ? 'selected' : '' }}>Sign out</option>
                                    </select>
                                </td>
                                <td>
                                    <input 
                                        type="number" 
                                        value="{{ $user->Speedometer }}" 
                                        style="width: 80px; text-align: center;"
                                        data-asset-id="{{ $user->laptop_asset_id }}" 
                                        data-column="Speedometer" 
                                        onblur="updateInput(this)">
                                </td>
                                <td>{{ $user->calculated_speedometer_zscore,2 }}</td>
                                <td>{{ $user->calculated_speedometer_tscore,2 }}</td>
                                <td>{{ $user->GoogleAuth }}</td>
                                <td>{{ $user->ChatworkAuth }}</td>
                                <td>{{ $user->ms }}</td>
                                <td>{{ $user->ms2 }}</td>
                                <td>{{ $user->MicrosoftAuth }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- STOCKS --}}
            <div id="Stocks" class="tab-pane">
                <h3></h3>
                <table>
                    <thead>
                        <tr><th>Name</th><th>Department</th><th>Laptop Assset Id</th><th>Mac or Win</th><th>OS</th><th>Factory Reset</th><th>FileVault / Bitlocker</th><th>Admin with the new password</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($stocksData as $stock)
                            <tr>
                                <td>{{ $stock->name }}</td>
                                <td>{{ $stock->department }}</td>
                                <td>{{ $stock->asset_id_stock }}</td>
                                <td>{{ $stock->macorwin }}</td>
                                <td>
                                    <input 
                                        type="text" 
                                        value="{{ $stock->os }}" 
                                        style="width: 150px;" 
                                        data-asset-id="{{ $user->laptop_asset_id }}" 
                                        data-column="os" 
                                        onblur="updateInput(this)">
                                </td>
                                <td>
                                    <select name="Factory Reset" 
                                            data-asset-id="{{ $stock->laptop_asset_id }}" 
                                            data-column="factory_reset" 
                                            onchange="updateSelection(this)">
                                        <option value="Ok" {{ $user->factory_reset == 'Ok' ? 'selected' : '' }}>Ok</option>
                                        <option value="Not yet" {{ $user->factory_reset == 'Not yet' ? 'selected' : '' }}>Not yet</option>
                                    </select>
                                </td>
                                <td>
                                    <label class="switch">
                                        {{-- Checkbox 'on' or'off' --}}
                                        <input 
                                            type="checkbox" 
                                            data-asset-id="{{ $stock->laptop_asset_id }}" 
                                            data-user-id="{{ $stock->user_id ?? '' }}"
                                            data-column="FileVault_Bitlocker"
                                            {{ $user->FileVault_Bitlocker == 'On' ? 'checked' : '' }}
                                            onchange="updateToggle(this)">
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>
                                    <select name="Admin with the new password" 
                                            data-asset-id="{{ $stock->laptop_asset_id }}" 
                                            data-column="Admin_with_the_new_password" 
                                            onchange="updateSelection(this)">
                                        <option value="Ok" {{ $user->Admin_with_the_new_password == 'Ok' ? 'selected' : '' }}>Ok</option>
                                        <option value="Not yet" {{ $user->Admin_with_the_new_password == 'Not yet' ? 'selected' : '' }}>Not yet</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ASSET LAPTOPS --}}
            <div id="Assets" class="tab-pane">
                <h3></h3>
                <table>
                    <thead>
                        <tr><th>Asset ID</th><th>User name</th><th>Department</th><th>Team</th><th>Mac or Win</th><th>Device Model</th><th>Chip</th><th>Memory</th><th>Storage (GB)</th><th>Serial Number</th><th>Notes</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($assetsData as $asset)
                            <tr>
                                <td>{{ $asset->laptop_asset_id }}</td>
                                <td>{{ $asset->current_assignment_name }}</td> 
                                <td>{{ $asset->current_assignment_department }}</td> 
                                <td>{{ $asset->current_assignment_team }}</td>
                                <td>{{ $asset->mac_or_win }}</td>
                                <td>{{ $asset->device_model }}</td>
                                <td>{{ $asset->chip }}</td>
                                <td>{{ $asset->memory }}</td>
                                <td>{{ $asset->storage_gb }}</td>
                                <td>{{ $asset->SerialNumber }}</td>
                                <td>{{ $asset->Notes }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>


    <script>
        // Cập nhật hàm JavaScript để xử lý thanh điều hướng (liên kết)
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            
            // Ẩn tất cả nội dung tab
            tabcontent = document.getElementsByClassName("tab-pane");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove('active');
            }
            
            // Xóa class 'active' khỏi tất cả menu links (nav-link)
            tablinks = document.getElementsByClassName("nav-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove('active');
            }
            
            // Hiển thị tab hiện tại và thêm class 'active' cho link
            document.getElementById(tabName).classList.add('active');
            evt.currentTarget.classList.add('active');
        }
        function updateToggle(element) {
            const isChecked = element.checked;
            const assetId = element.getAttribute('data-asset-id');
            const userId = element.getAttribute('data-user-id');
            const column = element.getAttribute('data-column');
            const newValue = isChecked ? 'On' : 'Off'; // Giá trị mới để lưu vào DB

            // Lấy CSRF Token của Laravel
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/api/asset/update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken // Bắt buộc phải có token bảo mật của Laravel
                },
                body: JSON.stringify({
                    laptop_asset_id: assetId,
                    column: column,
                    value: newValue
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Cập nhật thành công:', data.message);
                    // Thêm thông báo phản hồi trên UI nếu cần
                } else {
                    console.error('Lỗi cập nhật:', data.message);
                    // Trả lại trạng thái cũ nếu lỗi
                    element.checked = !isChecked;
                    alert('Cập nhật thất bại: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Lỗi mạng hoặc server:', error);
                // Hiển thị mã lỗi cụ thể (ví dụ: 419, 404, 500)
                element.checked = !isChecked;
                alert('Lỗi: ' + error.message + '. Kiểm tra Console (F12) để xem chi tiết.');
            });
        }
        function updateSelection(element) {
            const assetId = element.getAttribute('data-asset-id');
            const column = element.getAttribute('data-column');
            const newValue = element.value; // Lấy giá trị được chọn (Sign in, Admin, Ok, etc.)

            // Lấy CSRF Token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/api/asset/update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    laptop_asset_id: assetId,
                    column: column,
                    value: newValue
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Cập nhật thành công:', data.message);
                } else {
                    console.error('Lỗi cập nhật:', data.message);
                    // Cảnh báo người dùng và chuyển lại giá trị cũ nếu thất bại
                    alert('Cập nhật thất bại: ' + data.message);
                    // Logic để revert giá trị cũ phức tạp hơn, nhưng cảnh báo là đủ cho debug
                }
            })
            .catch(error => {
                console.error('Lỗi mạng hoặc server:', error);
                alert('Lỗi kết nối. Vui lòng thử lại.');
            });
        }
        function updateInput(element) {
            const assetId = element.getAttribute('data-asset-id');
            const column = element.getAttribute('data-column');
            const newValue = element.value; // Lấy giá trị mới từ input

            // Kiểm tra xem giá trị có trống không
            if (newValue === '' || isNaN(newValue)) {
                alert('Vui lòng nhập giá trị số hợp lệ.');
                // Bạn có thể thêm logic để revert giá trị cũ nếu cần
                return; 
            }

            // Lấy CSRF Token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/api/asset/update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    laptop_asset_id: assetId,
                    column: column,
                    value: newValue
                })
            })
            .then(response => {
                // Xử lý lỗi HTTP status code (ví dụ: 404, 500)
                if (!response.ok) {
                    alert('Lỗi server. Kiểm tra console để biết chi tiết.');
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    console.log('Cập nhật thành công:', data.message);
                    // Gợi ý: Làm mới toàn bộ trang sau khi cập nhật thành công 
                    // vì Z-Score và T-Score phụ thuộc vào giá trị Speedometer mới này.
                    // window.location.reload(); 
                } else {
                    console.error('Lỗi cập nhật:', data.message);
                    alert('Cập nhật thất bại: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Lỗi mạng hoặc server:', error);
                alert('Lỗi kết nối. Vui lòng thử lại.');
            });
        }
    </script>

</body>
</html>