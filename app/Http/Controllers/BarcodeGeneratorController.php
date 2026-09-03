<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarcodeGeneratorController extends Controller
{
    public function index()
    {
        return view('admin.barcode-generator.index');
    }
}
