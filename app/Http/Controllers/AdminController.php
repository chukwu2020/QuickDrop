<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ShippingDetails;
use App\Models\Tracking;

class AdminController extends Controller
{
    public function admin_dashboard()
    {
        $totalUsers = User::count();
        $totalShipments = ShippingDetails::count();
        $activeTrackings = Tracking::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();

        return view('admin.index', compact(
            'totalUsers',
            'totalShipments',
            'activeTrackings'
        ));
    }
}
