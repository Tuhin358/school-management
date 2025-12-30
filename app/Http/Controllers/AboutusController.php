<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutusController extends Controller
{
    protected $model = About::class;

    function index() {
        $about = $this->model::first();    
        return view('containt.about',compact('about'));
    }
    function store(Request $request) {
        $about = $this->model::first();
        if ($about) {
            $about->update([
                'details' => $request->details,
            ]);
        }else{
            $this->model::create([
                'details' => $request->details,
            ]);
        }
        return back();
    }
}
