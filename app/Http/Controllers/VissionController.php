<?php

namespace App\Http\Controllers;

use App\Models\Vission;
use Illuminate\Http\Request;

class VissionController extends Controller
{
    protected $model = Vission::class;

    function index() {
        $about = $this->model::findOrFail(1);    
        return view('containt.vission',compact('about'));
    }
    function store(Request $request) {
        $about = $this->model::findOrFail(1);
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
    function club() {
        $about = $this->model::findOrFail(2);    
        return view('containt.club',compact('about'));
    }
    function clubStore(Request $request) {
        $about = $this->model::findOrFail(2);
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
    function bncc() {
        $about = $this->model::findOrFail(3);    
        return view('containt.bncc',compact('about'));
    }
    function bnccStore(Request $request) {
        $about = $this->model::findOrFail(3);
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
    function debate() {
        $about = $this->model::findOrFail(4);    
        return view('containt.debate',compact('about'));
    }
    function debateStore(Request $request) {
        $about = $this->model::findOrFail(4);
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
