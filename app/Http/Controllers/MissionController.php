<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    protected $model = Mission::class;

    function index() {
        $about = $this->model::first();    
        return view('containt.mission',compact('about'));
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
