<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingDetails extends Model
{
    use HasFactory;
    protected $guarded = [];


    protected $casts = [
        'client_luggage_items' => 'array',
    ];

    
public function tracking()
{
    
    return $this->hasone(\App\Models\Tracking::class, 'shipping_detail_id');
}

}
