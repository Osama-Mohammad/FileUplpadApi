<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileController extends Controller
{
    public function FileUpload(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|max:2048|mimes:png,jpg,jpg,pdf'
        ]);

        $path = $validated['file']->store('uploads', 'public');

        return response()->json([
            'success' => 'File Uploaded Successfully',
            'path' => $path,
            'url' => asset('storage/' . $path)
        ], 201);
    }
}
