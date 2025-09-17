<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth'); // لازم تسجيل دخول
    }

    public function index()
    {
        return view('pdf-upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'pdf_file' => 'required|mimes:pdf|max:20480', // max 20MB
        ]);

        $path = $request->file('pdf_file')->store('uploads', 'public');

        return view('pdf-upload', [
            'pdfPath' => $path
        ]);
    }
}