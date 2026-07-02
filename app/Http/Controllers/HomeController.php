<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $directory = public_path('images/gallery/');
        $files = [];
        
        if (File::isDirectory($directory)) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            
            $files = collect(File::files($directory))
                ->filter(function ($file) use ($allowedExtensions) {
                    return in_array(
                        strtolower($file->getExtension()),
                        $allowedExtensions
                    );
                })
                ->map(function ($file) {
                    return $file->getFilename();
                })
                ->values()
                ->toArray();
        }
        
        return view('home', compact('files'));
    }
}
