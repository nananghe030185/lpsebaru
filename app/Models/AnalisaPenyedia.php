<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalisaPenyedia extends Model
{
    //
    protected $guarded = [];
    protected $with = ['tender','penyedia'];

    public function tender():BelongsTo
    {
        return $this->belongsTo(Tender::class,'tender_id','tender_id');
    }

    public function penyedia():BelongsTo
    {
        return $this->belongsTo(Penyedia::class,'penyedia_id','id');
    }
}
