<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\CategoryDataTable;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Str;

// use App\Http\Requests\Admin\CreateCategoryRequest;
// use App\Http\Requests\Admin\UpdateCategoryRequest;

class CategoryController extends Controller
{

   /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(CategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $this->repository->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
        ]);

        // buat slug
        if($request->slug === ''){
            $request->input('slug', Str::slug($request->name)) ;
        }

        # Update the category
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status' => $request->has('status')
        ]);
        // Handle file upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $category->addMedia($request->file('image'))->toMediaCollection('image');
        }
        Alert::toast('Category berhasil diupdate')->success()->flash();
        return redirect()->route('admin.category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        // delete image if exists
        $image = $category->getFirstMedia('image');
        if ($image) {
            $image->delete();
        }
        Alert::toast('Category berhasil dihapus')->success()->flash();
        return redirect()->route('admin.category.index');
        // return $this->repository->destroy($category->id);
    }

    public function updateOrders(Request $request)
    {
    //    return $this->repository->updateOrders($request->all());
    }

    public function status(int $id, Request $request)
    {
        $model = Category::findOrFail($id);
        $model->update(['status' => $request->status]);
    }

    public function removeImage(int $id)
    {
        $media = Media::find($id);
        $media->delete();
        Alert::toast('Gambar berhasil di hapus')->success()->flash();
        return redirect()->back();
    }
}
