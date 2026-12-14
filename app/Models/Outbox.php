<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Model;

class Outbox extends Model implements HasMedia
{
    use InteractsWithMedia;
    //
    protected $guarded = ['id'];
    protected $table = 'outboxes';
    public $with = [
        'media',
    ];
}
