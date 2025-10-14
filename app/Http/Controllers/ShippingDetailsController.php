<?php

namespace App\Http\Controllers;

use App\Models\ShippingDetails;
use App\Models\User;
use App\Models\Tracking;
use App\Mail\PackageShippedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ShippingDetailsController extends Controller
{
    public function create()
    {
        $shippingDetails = ShippingDetails::all(); 
        return view('admin.users.create_user', compact('shippingDetails'));
    }
   
    public function store(Request $request)
    {
        $request->validate([
    'sender_name'     => 'required|string|max:255',
    'client_name'     => 'required|string|max:255',
    'client_email'    => 'required|email|unique:shipping_details,client_email',
    'client_phone'    => 'required|string|max:20',
    'client_address'  => 'required|string|max:500',
    'origin'          => 'required|string|max:255',
    'agent_name'      => 'required|string|max:255',
    'agent_whatsapp'  => 'required|string|max:20',
    'luggage_items'   => 'required|array',
    'luggage_items.*.type' => 'required|string|max:255',
    'luggage_items.*.quantity' => 'required|integer|min:1',
    'luggage_items.*.weight' => 'nullable|numeric|min:0',
]);

$shippingDetail = ShippingDetails::create([
    'sender_name'          => $request->sender_name,
    'client_name'          => $request->client_name,
    'client_email'         => $request->client_email,
    'client_phone'         => $request->client_phone,
    'client_address'       => $request->client_address,
    'origin'               => $request->origin,
    'agent_name'           => $request->agent_name,
    'agent_whatsapp'       => $request->agent_whatsapp,
    'client_luggage_items' => $request->luggage_items,
]);

        // Create a temporary tracking record for the email
        $tracking = new Tracking([
            'tracking_code' => 'TEMP-' . uniqid(), // Temporary code
            'shipping_detail_id' => $shippingDetail->id,
            'status' => 'pending',
        ]);

        try {
            // Send email to user
            Mail::to($request->client_email)->send(new PackageShippedMail($tracking));
            
            return redirect()->route('trackings.create')
                ->with('message', 'Shipping details created successfully and email sent to user. Now create tracking code.');
                
        } catch (\Exception $e) {
            // If email fails, still redirect but with a warning
            return redirect()->route('trackings.create')
                ->with('warning', 'Shipping details created but email failed to send: ' . $e->getMessage());
        }
    }
    
    public function users(){
        $shippingDetails = ShippingDetails::all();
        return view('admin.users.users_list', compact('shippingDetails'));
    }

   


       public function hiddenusers(){
        $shippingDetails = ShippingDetails::all();
        return view('admin.users.usershidden', compact('shippingDetails'));
    }

    public function destroy($id)
    {
        $shippingDetail = ShippingDetails::findOrFail($id);
        $shippingDetail->delete();

        return redirect()->route('users.list')->with('message', 'User deleted successfully.');
    }
}