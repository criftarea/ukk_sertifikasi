<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));  
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('kelas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'id_kelas' => 'required|unique:kelas,id_kelas',
        ]);
        $kelas = Kelas::create($request->all());
        return redirect()->route('kelas.index')->with('message', 'kelas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kelas $kelas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $kelas = Kelas::find($id);
        return view('kelas.edit', compact('kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',        
        ]);

        $kelas = Kelas::find($id);
        if (!$kelas) {
            return redirect()->route('kelas.index')->with('message', 'kelas tidak ditemukan');
        }

        $kelas->update($request->all());
        return redirect()->route('kelas.index')->with('message', 'kelas berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) {
            return redirect()->route('kelas.index')->with('message', 'kelas tidak ditemukan');
        }
        $kelas->delete();
        return redirect()->route('kelas.index')->with('message', 'kelas berhasil dihapus');
    }
}
