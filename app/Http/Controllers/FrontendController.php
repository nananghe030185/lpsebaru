<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Lelang;
use App\Models\Tender;
use App\Models\Category;

class FrontendController extends Controller
{
    //
    public function home()
    {
        $title = 'LPSE Indonesia';
        $description = 'LPSE Indonesia';
        return view('frontend.home', compact('title','description'));
    }

    public function tender()
    {
        $title = 'Tender terbaru dari seluruh Indonesia';
        $tenders = Tender::take(5)->get();
        $description = 'Paket tender yang baru tayang di LPSE, kami kabarkan kepada anda ';
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.tender', compact('title','tenders', 'description', 'categories', 'popularpost'));
    }

    public function tenderdetail(Tender $tender)
    {
        $title = 'LPSE Indonesia : ' . $tender->nama_paket;
        $description = 'ini descriptioannya';
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.tenderdetail', compact('title','tender', 'description', 'categories', 'popularpost'));
    }

    public function lelang()
    {
        $title = 'LPSE Indonesia : Lelang Sirup';
        $lelangs = Lelang::take(5)->get();
        $description = 'ini deskription lelang';
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.lelang', compact('title','lelangs', 'description', 'categories', 'popularpost'));
    }

    public function lelangdetail(Lelang $lelang)
    {
        $title = 'LPSE Indonesia : ' . $lelang->nama_paket;
        $description = 'ini deskription lelang';
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.lelangdetail', compact('title','lelang', 'description', 'categories', 'popularpost'));
    }

    public function harga()
    {
        $title = 'LPSE Indonesia : Harga';
        $description = 'ini deskription harga';
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.harga', compact('title','description', 'categories', 'popularpost'));
    }

    public function blog()
    {
        $title = 'LPSE Indonesia : Blog';
        $description = 'ini deskription blog';
        $blogs = Blog::take(3)->get();
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.blog', compact('title','description','blogs', 'categories', 'popularpost'));
    }

    public function blogdetail(Blog $blog)
    {
        $title = $blog->title;
        $description = $blog->description;
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        $media = $blog->getFirstMedia('images');
        return view('frontend.blogdetail', compact('title','description','blog', 'categories', 'popularpost','media'));
    }

    public function termofuse(Blog $blog)
    {
        $title = 'LPSE Indonesia : Term of Use';
        $description = $blog->description;
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
         $media = $blog->getFirstMedia('thumbnail');
        return view('frontend.tou', compact('title','description','blog', 'categories', 'popularpost','media'));
    }

    public function privacypolicy(Blog $blog)
    {
        $title = $blog->title;
        $description = $blog->description;
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
         $media = $blog->getFirstMedia('thumbnail');
        return view('frontend.privacypolicy', compact('title','description','blog', 'categories', 'popularpost','media'));
    }

    public function tentangkami()
    {
        $title = 'Tentang Kami';
        $description = 'Satu Platform untuk Mengakses Informasi Pengadaan Barang dan Jasa Pemerintah di Seluruh Indonesia.';
        $categories = Category::all();
        $popularpost = Blog::take(3)->get();
        return view('frontend.tentangkami', compact('title','description', 'popularpost','categories'));
    }
}
