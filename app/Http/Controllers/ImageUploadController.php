<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ImageUploadController extends Controller
{
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120'
            ]);

            if (!$request->hasFile('file')) {
                return response()->json(['error' => 'No file uploaded'], 400);
            }

            $file = $request->file('file');
            
            // Pastikan directory exists
            $uploadPath = public_path('uploads/editor-images');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Generate nama file
            $fileName = 'editor_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan file ke public directory
            $file->move($uploadPath, $fileName);
            
            // URL langsung ke public directory
            $url = asset('uploads/editor-images/' . $fileName);

            return response()->json([
                'location' => $url
            ]);

        } catch (\Exception $e) {
            \Log::error('Upload error: ' . $e->getMessage());
            return response()->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
        }
    }
}