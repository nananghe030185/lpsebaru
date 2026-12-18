<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\Lelang;
use App\Models\Tender;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap as SpatieSitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;

#[Signature('app:sitemap')]
#[Description('Sitemap Generator')]
class Sitemap extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // sitemap index
        $sitemapindex = SitemapIndex::create()
            ->add('/static_sitemap.xml')
            ->add('/blog_sitemap.xml')
            ->add('/tender_sitemap1.xml')
            ->add('/tender_sitemap2.xml')
            ->add('/tender_sitemap3.xml')
            ->add('/tender_sitemap4.xml')
            ->add('/tender_sitemap5.xml')
            ->add('/tender_sitemap6.xml')
            ->add('/tender_sitemap7.xml')
            ->add('/tender_sitemap9.xml')
            ->add('/tender_sitemap10.xml')
            ->add('/tender_sitemap11.xml')
            ->add('/tender_sitemap12.xml')
            ->add('/tender_sitemap13.xml')
            ->add('/tender_sitemap14.xml')
            ->add('/tender_sitemap15.xml')
            ->add('/tender_sitemap16.xml')
            ->add('/tender_sitemap17.xml')
            ->add('/tender_sitemap18.xml')
            ->add('/tender_sitemap19.xml')
            ->add('/tender_sitemap20.xml')
            ->add('/tender_sitemap21.xml')
            ->add('/tender_sitemap22.xml')
            ->add('/tender_sitemap23.xml')
            ->add('/tender_sitemap24.xml')
            ->add('/tender_sitemap25.xml')
            ->add('/tender_sitemap26.xml')
            ->add('/tender_sitemap27.xml')
            ->add('/tender_sitemap28.xml')
            ->add('/tender_sitemap29.xml')
            ->add('/tender_sitemap30.xml')
            ->add('/tender_sitemap31.xml')
            ->add('/tender_sitemap31.xml')
            ->add('/tender_sitemap32.xml')
            ->add('/tender_sitemap33.xml')
            ->add('/tender_sitemap34.xml')
            ->add('/tender_sitemap35.xml')
            ->add('/tender_sitemap36.xml')
            ->add('/tender_sitemap37.xml')
            ->add('/tender_sitemap38.xml')
            ->add('/tender_sitemap39.xml')
            ->add('/tender_sitemap40.xml')
            ->add('/tender_sitemap41.xml')
            ->add('/tender_sitemap42.xml')
            ->add('/tender_sitemap43.xml')
            ->add('/tender_sitemap44.xml')
            ->add('/tender_sitemap45.xml')
            ->add('/tender_sitemap46.xml')
            ->add('/tender_sitemap47.xml')
            ->add('/tender_sitemap48.xml')
            ->add('/tender_sitemap49.xml')
            ->add('/tender_sitemap50.xml')
            // ->add('/lelang_sitemap.xml')
            ->writeToFile(
                env('PUBLIC_PATH') . 'sitemap.xml'
            );
        //
        $sitemap = SpatieSitemap::create();
        $sitemap->add(
            Url::create('/')
            ->setPriority(1.0)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
        );

        $sitemap->add(
            Url::create(route('frontend.blog.termofuse'))
        );

        $sitemap->add(
            Url::create(route('frontend.blog.privacypolicy'))
        );

        $sitemap->writeToFile(
            env('PUBLIC_PATH') . 'static_sitemap.xml'
        );

        // Blog Sitemap
        $blogSitemap = SpatieSitemap::create();
        // blog sitemap
        Blog::query()
            ->select(['id', 'slug', 'updated_at'])
            ->chunkById(1000, function ($blogs) use ($blogSitemap) {
                foreach ($blogs as $blog) {
                    $blogSitemap->add(
                        Url::create(route('frontend.blog.detail', $blog->slug))
                            ->setLastModificationDate($blog->updated_at)
                    );
                }
            });
        
        $blogSitemap->writeToFile(
            env('PUBLIC_PATH') . 'blog_sitemap.xml'
        );

        // Tender sitemap 1
        $tendersitemap1 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '<' , 20000)
            ->chunkById(1000, function ($tenders) use ($tendersitemap1) {
                foreach ($tenders as $tender) {
                    $tendersitemap1->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tendersitemap1->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap1.xml'
        );

        // Tender sitemap 2
        $tenderSitemap2 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 20000)
            ->where('id', '<' , 40000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap2) {
                foreach ($tenders as $tender) {
                    $tenderSitemap2->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap2->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap2.xml'
        );

        // Tender sitemap 3
        $tenderSitemap3 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 40000)
            ->where('id', '<' , 60000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap3) {
                foreach ($tenders as $tender) {
                    $tenderSitemap3->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap3->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap3.xml'
        );

        // Tender sitemap 4
        $tenderSitemap4 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 60000)
            ->where('id', '<' , 80000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap4) {
                foreach ($tenders as $tender) {
                    $tenderSitemap4->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap4->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap4.xml'
        );

        // Tender sitemap 5
        $tenderSitemap5 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 80000)
            ->where('id', '<' , 100000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap5) {
                foreach ($tenders as $tender) {
                    $tenderSitemap5->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap5->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap5.xml'
        );

        // Tender sitemap 6
        $tenderSitemap6 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 100000)
            ->where('id', '<' , 120000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap6) {
                foreach ($tenders as $tender) {
                    $tenderSitemap6->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap6->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap6.xml'
        );

        // Tender sitemap 7
        $tenderSitemap7 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 120000)
            ->where('id', '<' , 140000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap7) {
                foreach ($tenders as $tender) {
                    $tenderSitemap7->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap7->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap7.xml'
        );

        // Tender sitemap 4
        $tenderSitemap8 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 140000)
            ->where('id', '<' , 160000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap8) {
                foreach ($tenders as $tender) {
                    $tenderSitemap8->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap8->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap8.xml'
        );

        // Tender sitemap 9
        $tenderSitemap9 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 160000)
            ->where('id', '<' , 180000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap9) {
                foreach ($tenders as $tender) {
                    $tenderSitemap9->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap9->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap9.xml'
        );

        // Tender sitemap 10
        $tenderSitemap10 = SpatieSitemap::create();
        Tender::query()
            ->select(['id', 'slug', 'updated_at'])
            ->where('id', '>=' , 180000)
            ->where('id', '<' , 200000)
            ->chunkById(1000, function ($tenders) use ($tenderSitemap10) {
                foreach ($tenders as $tender) {
                    $tenderSitemap10->add(
                        Url::create(route('frontend.tender.detail', $tender->slug))
                            ->setLastModificationDate($tender->updated_at)
                    );
                }
            });
        
        $tenderSitemap10->writeToFile(
            env('PUBLIC_PATH') . 'tender_sitemap10.xml'
        );
        // // lelang sitemap
        // $lelangSitemap = SpatieSitemap::create();
        // Lelang::query()
        //     ->select(['id', 'slug', 'updated_at'])
        //     ->chunkById(1000, function ($lelangs) use ($lelangSitemap) {
                
        //         foreach ($lelangs as $lelang) {
        //             $lelangSitemap->add(
        //                 Url::create(route('frontend.lelang.detail', $lelang->slug))
        //                     ->setLastModificationDate($lelang->updated_at)
        //             );
        //         }
        //     });
        
        // $lelangSitemap->writeToFile(
        //     env('PUBLIC_PATH') . 'lelang_sitemap.xml'
        // );
    }
}
