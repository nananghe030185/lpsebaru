<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\DataTables\Admin\BlogDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
   
    
    /**
     * Display a listing of the resource.
    */
    public function index(BlogDataTable $dataTable)
    {
        return $dataTable->render('admin.blog.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = [];
        return view('admin.blog.create', compact('categories','tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $blog = Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->meta_description,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status' => $request->has('status'),
            'created_by_id' => Auth::user()->id,
            'category_id' => $request->category_id,
        ]);
        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $blog->addMedia($request->file('thumbnail'))->toMediaCollection('thumbnail');
        }

        if ($request->hasFile('images') && $request->file('images')) {
            foreach ($request->file('images') as $file) {
                if($file->isValid()){
                    $blog->addMedia($file)->toMediaCollection('images');
                }
            }
        }

        if ($request->hasFile('meta_image') && $request->file('meta_image')->isValid()) {
            $blog->addMedia($request->file('meta_image'))->toMediaCollection('meta_image');
        }
        Alert::toast('Artikel berhasil disimpan')->success()->flash();
        return redirect()->route('admin.blog.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.blog.edit', compact('blog', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {

        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'slug' => 'required'
        ]);

        $blog->update([
            'title' => $request->title,
            'slug' => $request->slug ? Str::slug($request->slug) : Str::slug($request->title),
            'description' => $request->meta_description,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status' => $request->has('status'),
            'category_id' => 1,
        ]);

        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $blog->addMedia($request->file('thumbnail'))->toMediaCollection('thumbnail');
        }

        if ($request->hasFile('images') && $request->file('images')) {
            foreach ($request->file('images') as $file) {
                if($file->isValid()){
                    $blog->addMedia($file)->toMediaCollection('images');
                }
            }
        }

        if ($request->hasFile('meta_image') && $request->file('meta_image')->isValid()) {
            $blog->addMedia($request->file('meta_image'))->toMediaCollection('meta_image');
        }
        Alert::toast('Artikel berhasil diupdate')->success()->flash();
        return redirect()->route('admin.blog.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();

        // delete image if exists
        // $image = $blog->getFirstMedia('thumbnail');
        // if ($image) {
        //     $image->delete();
        // }

        // $images = $blog->getMedia('images');
        // foreach ($images as $image) {
        //     $image->delete();
        // }

        // $metaImage = $blog->getFirstMedia('meta_image');
        // if ($metaImage) {
        //     $metaImage->delete();
        // }

        Alert::toast('Artikel berhasil dihapus')->success()->flash();
        return redirect()->route('admin.blog.index');
    }

    /**
     * Bulk delete the specified resources from storage.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json(['message' => 'No IDs provided.'], 400);
        }

        Blog::whereIn('id', $ids)->delete();

        // Delete related Fokus records

        return response()->json(['message' => 'Selected rows deleted successfully.']);
    }

    /**
     * Update the status of a blog post.
     */
    public function status(int $id, Request $request)
    {
        $model = Blog::findOrFail($id);
        $model->update(['state' => $request->status]);
    }

    /**
     * Remove an image from a blog post.
     */
    public function removeImage(int $id)
    {
        $media = Media::find($id);
        $media->delete();
        Alert::toast('Gambar berhasil dihapus')->success()->flash();
        return redirect()->back();
    }
}
