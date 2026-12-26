<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formatur;
use Illuminate\Support\Facades\Storage;

class FormaturController extends Controller
{
    public function index()
    {
        $formaturs = Formatur::orderBy('nomor')->get();

        return view('admin.formatur.index', compact('formaturs'));
    }

    public function create()
    {
        return view('admin.formatur.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor' => 'required|integer|min:1|max:50',
            'nama' => 'required|string|max:255',
            'nomor_ktna' => 'required|integer|digits_between:1,10',
            'image' => 'required|image|mimes:jpg,png,webp,jpeg',
        ]);

        if($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('formaturs', 'public');
        }

        Formatur::create($validated);

        return redirect()->route('formatur.index')
            ->with('success', 'Data formatur berhasil ditambahkan.');
    }

    public function edit(Formatur $formatur)
    {
        return view('admin.formatur.edit', compact('formatur'));
    }

    public function update(Request $request, Formatur $formatur)
    {
        $validated = $request->validate([
            'nomor' => 'required|integer|min:1|max:50',
            'nama' => 'required|string|max:255',
            'nomor_ktna' => 'required|integer|digits_between:1,10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        if($request->hasFile('image')) {
            if($formatur->image) {
                Storage::disk('public')->delete($formatur->image);
            }
            $validated['image'] = $request->file('image')->store('formaturs', 'public');
        }

        $formatur->update($validated);

        return redirect()->route('formatur.index')
            ->with('success', 'Data formatur berhasil diperbarui.');
    }

    public function destroy(Formatur $formatur)
    {
        if($formatur->image) {
            Storage::disk('public')->delete($formatur->image);
        }

        $formatur->delete();

        return redirect()->route('formatur.index')
            ->with('success', 'Data formatur berhasil dihapus.');
    }
}

