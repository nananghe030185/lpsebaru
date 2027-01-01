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
        return view('admin.penyedia.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required',
            'jumlah_pekerjaan' => 'numeric',
            'email' => 'email',
            'telepon' => 'numeric',
            'handphone' => 'numeric|starts_with:62'
        ]);

        Penyedia::create([
            'nama_perusahaan'=> $request->nama_perusahaan,
            'alamat'=> $request->alamat,
            'npwp'=> $request->npwp,
            'website'=> $request->website,
            'email'=> $request->email,
            'telepon'=> $request->telepon,
            'handphone'=> $request->handphone,
            'jumlah_pekerjaan'=> $request->jumlah_pekerjaan,
        ]);

        Alert::toast('Data telah berhasil disimpan')->success()->flash();
        return redirect()->route('admin.penyedia.index');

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
    public function edit(Penyedia $penyedium)
    {
        return view('admin.penyedia.edit', compact('penyedium'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penyedia $penyedium)
    {
        $request->validate([
            'nama_perusahaan' => 'required',
            'jumlah_pekerjaan' => 'numeric',
            'email' => 'email',
            'telepon' => 'numeric',
            'handphone' => 'numeric|starts_with:62'
        ]);

        $penyedium->update([
            'nama_perusahaan'=> $request->nama_perusahaan,
            'alamat'=> $request->alamat,
            'npwp'=> $request->npwp,
            'website'=> $request->website,
            'email'=> $request->email,
            'telepon'=> $request->telepon,
            'handphone'=> $request->handphone,
            'jumlah_pekerjaan'=> $request->jumlah_pekerjaan,
        ]);

        Alert::toast('Data telah berhasil diupdate')->success()->flash();
        return redirect()->route('admin.penyedia.index');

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

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            Penyedia::whereIn('id', $ids)->delete();
            return response()->json(['message' => 'Data berhasil dihapus.']);
        }
        return response()->json(['message' => 'Tidak ada data yang dipilih.'], 400);
    }
}
