<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomizationController extends Controller
{
    public function index()
    {
        return view('kustomisasi');
    }

    public function saveDesign(Request $request)
    {
        $request->validate([
            'design_data' => 'required|json',
            'product_id' => 'required|exists:products,id',
        ]);

        // Simpan desain ke session atau database
        session(['custom_design_' . $request->product_id => $request->design_data]);

        return response()->json([
            'success' => true,
            'message' => 'Desain berhasil disimpan!'
        ]);
    }

    public function getDesign(Request $request)
    {
        $productId = $request->product_id;
        $designData = session('custom_design_' . $productId);

        return response()->json([
            'design_data' => $designData
        ]);
    }

    public function getTemplates()
    {
        $templates = [
            'classic' => [
                'name' => 'Classic',
                'description' => 'Desain klasik dengan warna hijau',
                'preview' => 'classic-preview.jpg'
            ],
            'modern' => [
                'name' => 'Modern',
                'description' => 'Desain modern dengan gradien biru',
                'preview' => 'modern-preview.jpg'
            ],
            'elegant' => [
                'name' => 'Elegant',
                'description' => 'Desain elegan dengan aksen emas',
                'preview' => 'elegant-preview.jpg'
            ],
            'islamic' => [
                'name' => 'Islamic',
                'description' => 'Desain islami dengan kaligrafi',
                'preview' => 'islamic-preview.jpg'
            ]
        ];

        return response()->json($templates);
    }
}
