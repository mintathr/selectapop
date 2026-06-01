<?php

namespace App\Models\Audience;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'phone_number',
        'audience_name',
        'qty',
        'payment_status',
        'performance_name',
        'ticket_price',
        'show_date',
        'show_time',
        'user_id',
        'checkin_status',
        'booked_code',
        'tgl_checkin',
    ];

    public function scopeFilter($query, array $filters)
    {
        /* if (isset($filters['search']) ? $filters['search'] : false) {
            return $query->where('ticket_number', 'like', '%' . $filters['search'] . '%')
                ->orWhere('phone_number', 'like', '%' . $filters['search'] . '%');
        } */

        /* bisa dgn cara begini - pengganti if else -> when */
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('ticket_number', 'like', '%' . $search . '%')
                ->orWhere('phone_number', 'like', '%' . $search . '%');
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'none',
        ]);
    }
}
