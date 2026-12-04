<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventGallery extends Model
{
    protected $table = 'event_gallery';

    protected $fillable = [
        'new_event_id',
        'path',
        'caption',
    ];

    public function event()
    {
        return $this->belongsTo(NewEvent::class, 'new_event_id');
    }
}
