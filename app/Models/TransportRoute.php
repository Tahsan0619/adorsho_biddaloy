<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportRoute extends Model
{
    protected $fillable = ['route_name', 'vehicle_number', 'driver_name', 'driver_phone', 'monthly_fee', 'stops'];

    protected function casts(): array
    {
        return ['monthly_fee' => 'decimal:2', 'stops' => 'array'];
    }

    public function studentTransports() { return $this->hasMany(StudentTransport::class, 'route_id'); }
}
