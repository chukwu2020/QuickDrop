<?php

namespace App\Http\Controllers;

use App\Models\ShippingDetails;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\PackageShippedMail;
use App\Mail\LocationUpdatedMail;
use Illuminate\Support\Facades\Mail;

class TrackingController extends Controller
{
    public function index()
    {
        $trackings = Tracking::with('shippingDetail')->oldest()->get();
        return view('admin.tracking.index', compact('trackings'));
    }

    public function create()
    {
        $shippingDetails = ShippingDetails::all();
        return view('admin.tracking.create_tracking', compact('shippingDetails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_detail_id' => 'required|exists:shipping_details,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        // Prevent duplicate tracking codes
        $existing = Tracking::where('shipping_detail_id', $request->shipping_detail_id)->first();
        if ($existing) {
            return back()->with('error', 'User already has a tracking code.')->withInput();
        }

        // Generate unique tracking code

        do {
            $code = strtoupper(Str::random(6) . mt_rand(100, 999)); // 6 letters + 3 digits = 9 characters
        } while (Tracking::where('tracking_code', $code)->exists());

        Tracking::create([
            'shipping_detail_id' => $request->shipping_detail_id,
            'tracking_code' => $code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('trackings.index')->with('success', 'Tracking code created.');
    }

    public function editLocation($id)
    {
        $tracking = Tracking::findOrFail($id);
        return view('admin.tracking.edit_location', compact('tracking'));
    }

    public function updateLocation(Request $request, $id)
{
    $request->validate([
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'location_text' => 'nullable|string|max:255',
    ]);

    $tracking = Tracking::findOrFail($id);
    $tracking->location_text = $request->location_text;
    $tracking->latitude = $request->latitude;
    $tracking->longitude = $request->longitude;
    $tracking->save();

    try {
        // ✅ Send location update email
        Mail::to($tracking->shippingDetail->client_email)
            ->send(new LocationUpdatedMail($tracking, $tracking->location_text));

        // ✅ Flash success message to session
        return redirect()
            ->route('trackings.editLocation', $id)
            ->with('success', '✅ Location updated successfully and email sent to client!');
            
    } catch (\Exception $e) {
        // ✅ Flash warning if email fails
        return redirect()
            ->route('trackings.editLocation', $id)
            ->with('warning', '⚠️ Location updated but email failed: ' . $e->getMessage());
    }
}

    public function showLocation()
    {
        $trackings = Tracking::with('shippingDetail')->latest()->get();
        return view('admin.tracking.show_location', compact('trackings'));
    }

    public function notifyShipped($id)
    {
        $tracking = Tracking::with('shippingDetail')->findOrFail($id);

        Mail::to($tracking->shippingDetail->client_email)
            ->send(new PackageShippedMail($tracking));

        return back()->with('success', 'Package shipped email sent.');
    }
}
