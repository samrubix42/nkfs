<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Image uploads from the TinyMCE editor (toolbar, drag & drop and paste).
 * Responds with the { location } JSON TinyMCE expects.
 */
class EditorImageController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $path = $request->file('file')->store('editor', 'public');

        return response()->json(['location' => Storage::disk('public')->url($path)]);
    }
}
