<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\testnihbang;

class testnihbangcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'data' => testnihbang::latest()->get(),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
        ]);

        $testnihbgvar = testnihbang::create($validated);

        return response()->json([
            'message' => 'Test nih bangs tulisan berhasil dibuat',
            'data'    => $testnihbgvar,
        ], 201);
    }

    public function show(string $id)
    {
        $testnihbgvar = testnihbang::find($id);

        if (! $testnihbgvar) {
            return response()->json(['message' => 'Test nih bangs tulisan tidak ditemukan'], 404);
        }

        return response()->json(['data' => $testnihbgvar], 200);
    }

    public function update(Request $request, string $id)
    {
        $testnihbgvar = testnihbang::find($id);

        if (! $testnihbgvar) {
            return response()->json(['message' => 'Test nih bangs tulisan tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'title'   => ['sometimes', 'required', 'string', 'max:150'],
            'content' => ['sometimes', 'required', 'string'],
        ]);

        $testnihbgvar->update($validated);

        return response()->json([
            'message' => 'Test nih bangs tulisan berhasil diperbarui',
            'data'    => $testnihbgvar->fresh(),
        ], 200);
    }

    public function destroy(string $id)
    {
        $testnihbgvar = testnihbang::find($id);

        if (! $testnihbgvar) {
            return response()->json(['message' => 'Test nih bangs tulisan tidak ditemukan'], 404);
        }

        $testnihbgvar->delete();

        return response()->json(['message' => 'Test nih bangs tulisan berhasil dihapus'], 200);
    }
}
