<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beat;

class BeatController extends Controller
{
    // 🏠 HOME (preview beats)
    public function index()
    {
        $beats = \App\Models\Beat::latest()->get();
        return view('home', compact('beats'));
    }

    // 🎧 PROJECTS (semua beats)
    public function projects()
    {
        $beats = Beat::all(); //  gak pakai latest biar aman
        $table->string('file')->nullable();
        return view('projects', compact('beats'));
    }

    // 🧠 SKILLS
    public function skills()
    {
        return view('skills');
    }

    // 💾 SIMPAN DATA
    public function create()
    {
        return view('upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'required|mimes:mp3,wav,ogg|max:10000'
        ]);

        // ⬇️ SIMPAN FILE
        $filePath = $request->file('file')->store('beats', 'public');

        // ⬇️ SIMPAN KE DATABASE
        \App\Models\Beat::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'file' => $filePath
        ]);

        return redirect('/');
    }
    // 🗑 DELETE
    public function destroy($id)
    {
        Beat::destroy($id);
        return back()->with('success', 'Beat dihapus!');
    }
}