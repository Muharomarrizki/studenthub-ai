<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skills = Skill::where('user_id', Auth::id())->get();
        return view('portfolio.skills.index', compact('skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('portfolio.skills.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'skill_name' => 'required|string|max:255',
            'level' => 'required|in:Beginner,Intermediate,Advanced,Expert',
        ]);

        Skill::create([
            'user_id' => Auth::id(),
            'skill_name' => $request->skill_name,
            'level' => $request->level,
        ]);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill)
    {
        $this->authorize('view', $skill);
        return view('portfolio.skills.show', compact('skill'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        $this->authorize('update', $skill);
        return view('portfolio.skills.edit', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skill $skill)
    {
        $this->authorize('update', $skill);

        $request->validate([
            'skill_name' => 'required|string|max:255',
            'level' => 'required|in:Beginner,Intermediate,Advanced,Expert',
        ]);

        $skill->update($request->only(['skill_name', 'level']));

        return redirect()->route('skills.index')->with('success', 'Skill berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        $this->authorize('delete', $skill);

        $skill->delete();

        return redirect()->route('skills.index')->with('success', 'Skill berhasil dihapus!');
    }
}
