<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    protected $guarded = ['id'];
    protected $with = ['lpse','detail'];

    public function lpse()
    {
        return $this->belongsTo(Lpse::class, 'lpse_id');
    }

    public function detail()
    {
        return $this->belongsTo(TenderDetail::class,'tender_id','tender_id');
    }
}
