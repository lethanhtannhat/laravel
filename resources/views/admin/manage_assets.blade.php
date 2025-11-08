@extends('layouts.app')

@section('title', 'Manage Assets')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Manage Assets</h2>

    <div class="mb-4">
        <a href="{{ route('admin.assets.add') }}" class="btn btn-success">
            + Add New Asset
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div id="adminNotificationBox" style="display:none;"></div>
    
    <table class="table table-bordered " id="assetsTable">
    <thead class="table-dark">
        <tr class="text-nowrap">
            <th>Laptop Asset ID</th>
            <th>Mac or Win</th>
            <th>Device Model</th>
            <th>Chip</th>
            <th>Memory</th>
            <th>Storage (GB)</th>
            <th>Serial Number</th>
            <th>Name</th>
            <th>Department</th>
            <th>Team</th>
            <th>Email</th>
            <th>OS</th>
            <th>Available Storage</th>
            <th>Google Auth</th>
            <th>Microsoft Auth</th>
            <th>Speedometer</th>
            <th>Apple ID/ Microsoft account</th>
            <th>User Type</th>
            <th>Factory Reset/th>
            <th>FileVault / BitLocker</th>
            <th>Admin with the new password</th>
            <th>Chatwork</th>
            <th>ms</th>
            <th>ms2</th>
            <th>Delete</th>
        </tr>
    </thead>
        <tbody>
            @foreach($assets as $asset)
                <tr class="text-nowrap" id="row-{{ $asset->laptop_asset_id }}">
                    <td>{{ $asset->laptop_asset_id }}</td>
                    <td>{{ $asset->mac_or_win }}</td>
                    <td>{{ $asset->device_model }}</td>
                    <td>{{ $asset->chip }}</td>
                    <td>{{ $asset->memory }}</td>
                    <td>{{ $asset->storage_gb }}</td>
                    <td>{{ $asset->SerialNumber }}</td>
                    <td>
                        @php
                            // Determine the current model and status value
                            $targetModel = $asset->user_name ? 'User' : 'Stock';
                            $displayValue = $asset->user_name ?? ($asset->stock_name ?? 'STOCK'); 
                        @endphp

                        <input type="text" 
                            value="{{ $displayValue }}" 
                            data-asset-id="{{ $asset->laptop_asset_id }}" 
                            data-column="name" 
                            data-model="{{ $targetModel }}" 
                            onblur="handleUpdate(this)"
                             
                            >
                    </td>
                    <td>
                        @php
                            
                            if ($asset->user_department) {
                                $targetModel = 'User';
                                $displayValue = $asset->user_department;
                            } else {
                                
                                $targetModel = 'Stock';
                                
                                $displayValue = $asset->stock_department ?? 'STOCK'; 
                            }
                        @endphp

                        <input type="text" 
                            value="{{ $displayValue }}" 
                            data-asset-id="{{ $asset->laptop_asset_id }}" 
                            data-column="department" 
                            data-model="{{ $targetModel }}" onblur="handleUpdate(this)" 
                            >
                    </td>

                    <td>
                        @php
                            
                            $stockKeywords = ['STOCK', 'Stock', 'IN STOCK', 'Stock in'];
                            
                            $isStock = false;
                            $currentDepartment = $asset->stock_department ?? $asset->user_department ?? '';
                            
                            foreach ($stockKeywords as $keyword) {
                                if (str_contains($currentDepartment, $keyword)) {
                                    $isStock = true;
                                    break;
                                }
                            }
                            
                            $isDisabled = $isStock ? 'disabled' : '';
                        @endphp

                        <input type="text" 
                            value="{{ $asset->user_team ?? '' }}" 
                            data-asset-id="{{ $asset->laptop_asset_id }}" 
                            data-column="team" 
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}>
                    </td>
                    <td>
                        @php
                            
                            $stockKeywords = ['STOCK', 'Stock', 'IN STOCK', 'Stock in'];
                            
                            $isStock = false;
                            $currentDepartment = $asset->stock_department ?? $asset->user_department ?? '';
                            
                            foreach ($stockKeywords as $keyword) {
                                if (str_contains($currentDepartment, $keyword)) {
                                    $isStock = true;
                                    break;
                                }
                            }
                            
                            $isDisabled = $isStock ? 'disabled' : '';
                        @endphp
                        <input type="text"
                            value="{{ $asset->user_email?? '' }}"
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="email"
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}
                            >
                    </td>
                    <td>
                        @php
                            
                            if ($asset->user_os) {
                                $targetModel = 'User';
                                $displayValue = $asset->user_os;
                            } else {
                                
                                $targetModel = 'Stock';
                                
                                $displayValue = $asset->stock_os ?? 'STOCK'; 
                            }
                        @endphp

                        <input type="text" 
                            value="{{ $displayValue }}" 
                            data-asset-id="{{ $asset->laptop_asset_id }}" 
                            data-column="os" 
                            data-model="{{ $targetModel }}" onblur="handleUpdate(this)" 
                            >
                    </td>
                    <td>
                        
                        <input type="text"
                            value="{{ $asset->user_available_storage_gb?? '' }}"
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="available_storage_gb" 
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}
                            >
                    </td>
                    <td>
                        
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="GoogleAuth"
                            data-model="User"
                            onchange="handleUpdate(this)"
                            {{ $isDisabled }}
                        >
                            <option 
                                value="1" 
                                @selected(old('GoogleAuth', $asset->user_GoogleAuth) == 1)>
                                True / On
                            </option>
                            <option 
                                value="0" 
                                @selected(old('GoogleAuth', $asset->user_GoogleAuth) == 0)>
                                False / Off
                            </option>
                        </select>
                    </td>
                    <td>
                        
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="MicrosoftAuth"
                            data-model="User"
                            onchange="handleUpdate(this)"
                            {{ $isDisabled }}
                        >
                            <option 
                                value="1" 
                                @selected(old('MicrosoftAuth', $asset->user_MicrosoftAuth) == 1)>
                                1
                            </option>
                            <option 
                                value="0" 
                                @selected(old('MicrosoftAuth', $asset->user_MicrosoftAuth) == 0)>
                                0
                            </option>
                        </select>
                    </td>
                    <td>
                        
                        <input type="text"
                            value="{{ $asset->user_Speedometer?? '' }}"
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="Speedometer"
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}
                            >
                    </td>
                    <td>
                        
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="Apple_ID_Microsoft_account"
                            data-model="User"
                            onchange="handleUpdate(this)"
                            {{ $isDisabled }}
                        >
                            <option 
                                value="1" 
                                @selected(old('Apple_ID_Microsoft_account', $asset->user_Apple_ID_Microsoft_account) == 1)>
                                Sign in
                            </option>
                            <option 
                                value="0" 
                                @selected(old('Apple_ID_Microsoft_account', $asset->user_Apple_ID_Microsoft_account) == 0)>
                                Sign out
                            </option>
                        </select>
                    </td>
                    <td>
                        
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="User_Type"
                            data-model="User"
                            onchange="handleUpdate(this)"
                            {{ $isDisabled }}
                        >
                            <option 
                                value="1" 
                                @selected(old('User_Type', $asset->user_User_Type) == 1)>
                                Standadard
                            </option>
                            <option 
                                value="0" 
                                @selected(old('User_Type', $asset->user_User_Type) == 0)>
                                Admin
                            </option>
                        </select>
                    </td>
                    <td>
                        @php
                            
                            $stockKeywords = ['STOCK', 'Stock', 'IN STOCK', 'Stock in'];
                            
                            $isStock = True;
                            $currentDepartment = $asset->stock_department ?? $asset->user_department ?? '';
                            
                            foreach ($stockKeywords as $keyword) {
                                if (str_contains($currentDepartment, $keyword)) {
                                    $isStock = false;
                                    break;
                                }
                            }
                            
                            $isDisabled = $isStock ? 'disabled' : '';
                        @endphp
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="factory_reset"
                            data-model="Stock"
                            onchange="handleUpdate(this)"
                            {{ $isDisabled }}
                        >
                            <option 
                                value="1" 
                                @selected(old('factory_reset', $asset->stock_factory_reset) == 1)>
                                Done
                            </option>
                            <option 
                                value="0" 
                                @selected(old('factory_reset', $asset->stock_factory_reset) == 0)>
                                Not yet
                            </option>
                        </select>
                    </td>
                    <td>
                        @php
                            
                            if ($asset->user_filevault_bitlocker !== null) {
                                $targetModel = 'User';
                                $currentStatusValue = $asset->user_filevault_bitlocker;
                            } else {
                                
                                $targetModel = 'Stock';
                                $currentStatusValue = $asset->stock_filevault_bitlocker; 
                            }
                        @endphp
                        
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="filevault_bitlocker"
                            data-model="{{ $targetModel }}"
                            onchange="handleUpdate(this)"
                            
                        >
                            <option 
                                value="1" 
                                @selected(old('filevault_bitlocker', $currentStatusValue) == 1)>
                                On
                            </option>
                            <option 
                                value="0" 
                                @selected(old('filevault_bitlocker', $currentStatusValue) == 0)>
                                Off
                            </option>
                        </select>
                    </td>
                    <td>
                        @php
                            
                            if ($asset->user_Admin_with_the_new_password !== null) {
                                $targetModel = 'User';
                                $currentStatusValue = $asset->user_Admin_with_the_new_password;
                            } else {
                                
                                $targetModel = 'Stock';
                                $currentStatusValue = $asset->stock_Admin_with_the_new_password; 
                            }
                        @endphp
                        
                        <select 
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="Admin_with_the_new_password"
                            data-model="{{ $targetModel }}"
                            onchange="handleUpdate(this)"
                            
                        >
                            <option 
                                value="1" 
                                @selected(old('Admin_with_the_new_password', $currentStatusValue) == 1)>
                                OK
                            </option>
                            <option 
                                value="0" 
                                @selected(old('Admin_with_the_new_password', $currentStatusValue) == 0)>
                                Not yet
                            </option>
                        </select>
                    </td>
                    <td>
                        @php
                            
                            $stockKeywords = ['STOCK', 'Stock', 'IN STOCK', 'Stock in'];
                            
                            $isStock = false;
                            $currentDepartment = $asset->stock_department ?? $asset->user_department ?? '';
                            
                            foreach ($stockKeywords as $keyword) {
                                if (str_contains($currentDepartment, $keyword)) {
                                    $isStock = true;
                                    break;
                                }
                            }
                            
                            $isDisabled = $isStock ? 'disabled' : '';
                        @endphp
                        <input type="text"
                            value="{{ $asset->user_ChatworkAuth?? '' }}"
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="ChatworkAuth" 
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}
                            >
                    </td>
                    <td>
                        <input type="text"
                            value="{{ $asset->user_ms?? '' }}"
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="ms" 
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}
                            >
                    </td>
                    <td>
                        <input type="text"
                            value="{{ $asset->user_ms2?? '' }}"
                            data-asset-id="{{ $asset->laptop_asset_id }}"
                            data-column="ms2" 
                            data-model="User"
                            onblur="handleUpdate(this)"
                            {{ $isDisabled }}
                            >
                    </td>


                    <td>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $asset->laptop_asset_id }}">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

          
</div>

<!-- CSRF token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">

@vite(['resources/js/app.js']) 

