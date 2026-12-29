<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\AnalisaPenyediaDataTable;
use App\Http\Controllers\Controller;
use App\Models\AnalisaPenyedia;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class AnalisaPenyediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(AnalisaPenyediaDataTable $dataTable)
    {
        return $dataTable->render('admin.analisapenyedia.index');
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
    public function show(AnalisaPenyedia $analisaPenyedia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AnalisaPenyedia $analisaPenyedia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AnalisaPenyedia $analisaPenyedia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AnalisaPenyedia $analisa_penyedia)
    {
        $analisa_penyedia->delete();
        Alert::toast('Data berhasil dihapus')->success()->flash();
        return redirect()->route('admin.analisa-penyedia.index');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            AnalisaPenyedia::whereIn('id', $ids)->delete();
            return response()->json(['message' => 'Data berhasil dihapus.']);
        }
        return response()->json(['message' => 'Tidak ada data yang dipilih.'], 400);
    }
}
