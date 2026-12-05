<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'email', 'phone_country_code', 'phone_number', 'check_in', 'check_out', 'travel_dates', 'guests', 'package_interest', 'message', 'is_read'];

    protected function casts(): array
    {
        return ['check_in' => 'date', 'check_out' => 'date', 'guests' => 'integer', 'is_read' => 'boolean'];
    }
}
