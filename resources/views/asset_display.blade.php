{{-- resources/views/asset_display.blade.php --}}
@extends('layouts.viewer')

@section('content')
    @endsection
<!DOCTYPE html>
<html>
<head>
    
    <title>Asset Manager Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    /* VARIABLES */
    :root {
        --sidebar-width: 250px; 
        --primary-color: #007bff;
        --secondary-bg: #f4f6f9; 
        --border-color: #e0e6ed;
        --text-color: #495057;
        --active-bg-color: #007bff;
        --active-text-color: #ffffff;
        --hover-bg-color: #e9f2ff;
        --hover-text-color: #0056b3;
        --padding-horizontal: 20px; 
    }

    /* --- CSS SIDEBAR --- */
    .main-container {
        display: flex;
        min-height: 100vh;
        background-color: #ffffff;
    }

    .sidebar {
        width: var(--sidebar-width);
        background-color: #ffffff;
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

    /* --- CSS MENU NAVIGATION --- */
    .nav-list {
        list-style: none;
        padding: 0; 
        margin: 0;
    }

    .nav-item {
        margin-bottom: 4px; 
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        
        padding: 12px var(--padding-horizontal);
        text-decoration: none;
        color: var(--text-color);
        
        transition: all 0.3s ease;
        font-size: 1.05em;
    }

    /*ACTIVE/HOVER */
    .nav-link:hover {
        background-color: var(--hover-bg-color);
        color: var(--hover-text-color);
 
        transform: scaleX(1.05);
        transform-origin: left;
    }

    .nav-link.active {
        background-color: var(--active-bg-color);
        color: var(--active-text-color);
        font-weight: 600;

        
        width: calc(var(--sidebar-width) - 40px);
        margin-left: -5px; 

        
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;

        
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        z-index: 1; 
        position: relative; 
    }
    
    /* CSS Icon */
    .nav-link .icon {
        font-size: 1.3em;
        line-height: 1; 
    }

    /* --- CSS Table --- */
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
    /* CSS Toggle Switch */
    .switch {
        position: relative;
        display: inline-block;
        width: 40px; 
        height: 24px; 
    }

    
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc; 
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 4px; 
        bottom: 4px;
        background-color: white;
        transition: .4s;
    }

    
    input:checked + .slider {
        background-color: #3498db; 
    }

    
    input:checked + .slider:before {
        transform: translateX(16px);
    }

    
    .slider.round {
        border-radius: 24px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center py-3 px-3 border-bottom bg-light">
    
    <h1 class="h3 mb-0">Asset Management</h1>

    <div>
        <a href="{{ route('admin.login.form') }}" class="btn btn-primary btn-sm" >
            Log in as Admin
        </a>
    </div>
</div>
</div>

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
                        <tr class="text-nowrap">
                            <th>Name</th><th>Department</th><th>Team</th><th>Email</th><th>Laptop Asset ID</th><th>Mac or Win</th><th>OS</th><th>Used Storage (GB)</th><th>Available Storage (GB)</th><th>Available Storage (%)</th><th>FileVault / BitLocker</th><th>User Type</th><th>Admin Password</th><th>Apple ID / Microsoft Account</th><th>Speedometer</th><th>Speedometer ZScore</th><th>Speedometer TScore</th><th>Google Auth</th><th>Chatwork Auth</th><th>ms</th><th>ms2</th><th>Microsoft Auth</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usersData as $user)
                            <tr class="text-nowrap">
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->department }}</td>
                                <td>{{ $user->team }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->asset_id_users }}</td>
                                <td>{{ $user->typeos }}</td>
                                <td>{{ $user->os }}</td>
                                <td>{{ $user->calculated_used_storage_gb }}</td>
                                <td>{{ $user->available_storage_gb }}</td>
                                <td>{{ $user->availability_percent_used_storage_gb }}</td>
                                <td>{{ $user->FileVault_Bitlocker ? 'Off' : 'On' }}</td>
                                <td>{{ $user->User_Type }}</td>
                                <td>{{ $user->Admin_with_the_new_password }}</td>   
                                <td>{{ $user->Apple_ID_Microsoft_account }}</td>
                                <td>{{ $user->Speedometer}}</td>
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
                        <tr class="text-nowrap"><th>Name</th><th>Department</th><th>Laptop Assset Id</th><th>Mac or Win</th><th>OS</th><th>Factory Reset</th><th>FileVault / Bitlocker</th><th>Admin with the new password</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($stocksData as $stock)
                            <tr class="text-nowrap">
                                <td>{{ $stock->name }}</td>
                                <td>{{ $stock->department }}</td>
                                <td>{{ $stock->asset_id_stock }}</td>
                                <td>{{ $stock->macorwin }}</td>
                                <td>{{ $stock->os }}</td>
                                <td>{{ $stock->factory_reset ? 'Done' : 'Not yet' }}</td>
                                <td>{{ $stock->filevault_bitlocker ? 'Off' : 'On' }}</td>
                                <td>{{ $stock->admin_with_the_pass ? 'Not yet' : 'Ok' }}</td>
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
                        <tr class="text-nowrap"><th>Asset ID</th><th>User name</th><th>Department</th><th>Team</th><th>Mac or Win</th><th>Device Model</th><th>Chip</th><th>Memory</th><th>Storage (GB)</th><th>Serial Number</th><th>Notes</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($assetsData as $asset)
                            <tr class="text-nowrap">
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


    @vite(['resources/js/app.js'])

</body>
</html>
