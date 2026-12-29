<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\PenyediaDataTable;
use App\Http\Controllers\Controller;
use App\Models\Penyedia;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PenyediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PenyediaDataTable $dataTable)
    {
        return $dataTable->render('admin.penyedia.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Penyedia $penyedia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penyedia $penyedia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penyedia $penyedia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penyedia $penyedium)
    {
        $penyedium->delete();

        Alert::toast('Data berhasil dihapus')->success()->flash();
        return redirect()->route('admin.penyedia.index');
    }
}
