<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesawat;


class PesawatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tbpesawat = Pesawat::all();
        return view('tbpesawat.listpesawat', compact('tbpesawat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('tbpesawat.inputpesawat');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'brand' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'stock' => 'required|string|max:255',
        ]);

        Pesawat::create([
            'brand' => $request->brand,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('tbpesawat.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $tbpesawat = Pesawat::findOrFail($id);
        return view('tbpesawat.detailpesawat', compact('tbpesawat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $tbpesawat = Pesawat::findOrFail($id);
        return view('tbpesawat.editpesawat', compact('tbpesawat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'brand' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'stock' => 'required|string|max:255',
        ]);

        Pesawat::where('id', $id)->update($request->except(['_token', '_method']));

        $tbpesawat = Pesawat::findOrFail($id);
        $tbpesawat->update([
            'brand' => $request->brand,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('tbpesawat.index')->with('success', 'Data Diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $tbpesawat = Pesawat::findOrFail($id);
        $tbpesawat->delete();

        return redirect()->route('tbpesawat.index')->with('success', 'Data Berhasil Dihapus');
    }
}
