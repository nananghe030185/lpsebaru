<?php

namespace App\Console\Commands;

use App\DetailTenderApp;
use App\Models\Tender;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:detail-tender')]
#[Description('perintah untuk mengambil detail tender yaang belum lengkap')]
class DetailTender extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        Tender::chunk(100, function($tenders){
            foreach($tenders as $tender){
                // echo $tender->detail . '\n';
                if($tender->detail === null)
                    {
                        $detail = new DetailTenderApp($tender);
                        $detail->getDetail();
                    }
            }
        });

    }
}
