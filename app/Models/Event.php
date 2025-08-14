<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;



class Event extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'date',
        'time',
        'location'
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i',
        'registered_at' => 'datetime',

    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'event_registrations')
            ->withPivot('registered_at')
            ->withTimestamps()
            ->withCasts([
                'registered_at' => 'datetime'
            ]);
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->format('M d, Y');
    }

    public function getFormattedTimeAttribute()
    {
        return $this->time->format('g:i A');
    }

    public function getFormattedDateTimeAttribute()
    {
        return $this->formatted_date . ' at ' . $this->formatted_time;
    }

    public function isUpcoming()
    {
        $eventDateTime = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->time->format('H:i:s'));
        return $eventDateTime->isFuture();
    }

    public function participantCount()
    {
        return $this->registrations()->count();
    }

    public function isUserRegistered($userId)
    {
        return $this->registrations()->where('user_id', $userId)->exists();
    }

    public function scopeUpcoming($query)
    {
        return $query->whereRaw("CONCAT(date, ' ', time) > NOW()")
            ->orderBy('date')
            ->orderBy('time');
    }

    public function scopePast($query)
    {
        return $query->whereRaw("CONCAT(date, ' ', time) < NOW()")
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc');
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        }
        return null;
    }

    protected static function booted()
    {
        static::deleted(function ($event) {
            if ($event->image) {
                Storage::delete($event->image);
            }
        });
    }
}
