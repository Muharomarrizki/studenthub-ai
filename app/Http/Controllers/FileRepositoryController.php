<?php

namespace App\Http\Controllers;

use App\Models\FileRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileRepositoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $files = FileRepository::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('files.index', compact('files'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('files.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'semester' => 'required|integer|min:1|max:8',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $filePath = $request->file('file')->store('files', 'public');

        FileRepository::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'semester' => $request->semester,
            'file_path' => $filePath,
        ]);

        return redirect()->route('files.index')->with('success', 'File berhasil diupload!');
    }

    /**
     * Display the specified resource.
     */
    public function show(FileRepository $file)
    {
        $this->authorize('view', $file);
        $fileRepository = $file;
        return view('files.show', compact('fileRepository'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FileRepository $file)
    {
        $this->authorize('update', $file);
        $fileRepository = $file;
        return view('files.edit', compact('fileRepository'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FileRepository $file)
    {
        $this->authorize('update', $file);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'semester' => 'required|integer|min:1|max:8',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($file->file_path);
            $file->file_path = $request->file('file')->store('files', 'public');
        }

        $file->update([
            'title' => $request->title,
            'category' => $request->category,
            'semester' => $request->semester,
            'file_path' => $file->file_path,
        ]);

        return redirect()->route('files.index')->with('success', 'File berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FileRepository $file)
    {
        $this->authorize('delete', $file);

        Storage::disk('public')->delete($file->file_path);
        $file->delete();

        return redirect()->route('files.index')->with('success', 'File berhasil dihapus!');
    }
}
