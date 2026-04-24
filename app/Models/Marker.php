<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marker extends Model
{
    protected $fillable = ['latitude', 'longitude', 'label'];

    public static function storeMarker(array $data): self
    {
        return self::create([
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'label' => $data['label'],
        ]);
    }
}