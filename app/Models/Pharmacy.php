<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pharmacy extends Model
{
    protected $fillable = [
        'name', 'planning_name', 'address', 'city', 'phone',
        'latitude', 'longitude', 'open_time', 'close_time', 'guard_type',
    ];

    protected $appends = ['is_open', 'horaires', 'quartier'];

    public function getIsOpenAttribute(): bool
    {
        $now   = Carbon::now();
        $open  = Carbon::createFromTimeString($this->open_time);
        $close = Carbon::createFromTimeString($this->close_time);

        if ($this->guard_type === '24h') return true;

        if ($open > $close) {
            return $now >= $open || $now <= $close;
        }
        return $now >= $open && $now <= $close;
    }

    public function getHorairesAttribute(): string
    {
        if ($this->guard_type === '24h') return '24h/24';
        return substr($this->open_time, 0, 5) . ' - ' . substr($this->close_time, 0, 5);
    }

    public function getQuartierAttribute(): string
    {
        $parts = explode(',', $this->address);
        return trim(end($parts));
    }

    public function scopeGarde($query)
    {
        return $query->whereIn('guard_type', ['nuit', '24h']);
    }

    public function scopeOpenNow($query)
    {
        return $query->get()->filter(fn($p) => $p->is_open);
    }
}
