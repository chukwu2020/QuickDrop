<?php

namespace App\Http\Controllers;

use App\Models\Tracking;
use Illuminate\Http\Request;

class UsertrackingCcontroller extends Controller
{
    //

    public function track($trackingCode)
    {
        $tracking = \App\Models\Tracking::with('shippingDetail')
            ->where('tracking_code', $trackingCode)
            ->first();
    
        if (!$tracking) {
            return view('snippets.tracking-result')->with('error', 'Tracking code not found.');
        }
    
        return view('snippets.usertrackingview', compact('tracking'));
    }
    
    
}
