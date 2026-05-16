<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::latest()->get();
        return view('trainings.index', compact('trainings'));
    }

    public function create()
    {
        return view('trainings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'required|string|max:255',
            'description' => 'required|string',
            'image_main'  => 'required|image|mimes:jpeg,png,webp,jpg|max:2048',
            'image_hover' => 'required|image|mimes:jpeg,png,webp,jpg|max:2048',
            'duration'    => 'required|string',
            'path'        => 'required|string',
            'features'    => 'required|array',
            'features.*'  => 'required|string',
            'color'       => 'required|in:blue,purple,orange',
        ]);

        $data = $request->all();

        // Handle File Uploads
        if ($request->hasFile('image_main')) {
            $data['image_main'] = $request->file('image_main')->store('pelatihan', 'public');
        }
        if ($request->hasFile('image_hover')) {
            $data['image_hover'] = $request->file('image_hover')->store('pelatihan', 'public');
        }

        // Features otomatis jadi JSON karena cast di Model
        Training::create($data);

        return redirect()->route('trainings.index')->with('success', 'Program pelatihan berhasil ditambahkan.');
    }

    public function edit(Training $training)
    {
        return view('trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'required|string|max:255',
            'description' => 'required|string',
            'image_main'  => 'nullable|image|mimes:jpeg,png,webp,jpg|max:2048',
            'image_hover' => 'nullable|image|mimes:jpeg,png,webp,jpg|max:2048',
            'duration'    => 'required|string',
            'path'        => 'required|string',
            'features'    => 'required|array',
            'features.*'  => 'required|string',
            'color'       => 'required|in:blue,purple,orange',
        ]);

        $data = $request->all();

        // Handle Image Update
        if ($request->hasFile('image_main')) {
            if ($training->image_main) Storage::disk('public')->delete($training->image_main);
            $data['image_main'] = $request->file('image_main')->store('assets/pelatihan', 'public');
        }

        if ($request->hasFile('image_hover')) {
            if ($training->image_hover) Storage::disk('public')->delete($training->image_hover);
            $data['image_hover'] = $request->file('image_hover')->store('assets/pelatihan', 'public');
        }

        $training->update($data);

        return redirect()->route('trainings.index')->with('success', 'Program pelatihan berhasil diperbarui.');
    }

    public function destroy(Training $training)
    {
        if ($training->image_main) Storage::disk('public')->delete($training->image_main);
        if ($training->image_hover) Storage::disk('public')->delete($training->image_hover);
        
        $training->delete();
        return redirect()->route('trainings.index')->with('success', 'Program pelatihan dihapus.');
    }
}