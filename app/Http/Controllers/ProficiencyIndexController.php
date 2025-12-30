<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ProficiencyIndex;

class ProficiencyIndexController extends Controller
{
    public function __construct() {
        app()->setLocale('bn');
    }
    
    public function index() {
        $items = ProficiencyIndex::get();
        
        return view('pro-index.index', compact('items'));
    }
    
    public function biIndex() {
        $items = DB::table('behaviour_indices')->get();
        
        return view('pro-index.bi-index', compact('items'));
    }

    public function biCreate() {
        return view('pro-index.bi-create');
    }
    
    
    public function create() {
        return view('pro-index.create');
    }
    
    public function biStore(Request $request) {
        $subject_ids = $request->subject_ids;
        $data = $request->except(['_token', 'subject_ids']);
    
        $bi_id = DB::table('behaviour_indices')->insertGetId($data);
        
        foreach($subject_ids as $sub_id) {
            DB::table('bi_subject')->insert([
                'behaviour_index_id' => $bi_id,
                'subject_id' => $sub_id
            ]);
        }
        
        
        return redirect()->route('backend.pro-index.bi-index.index')->with('success', __('Created successfully'));
    }
    
    public function store(Request $request) { 
        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        
        $data = $request->except('_token');
        $data['point_copy'] = $data['point'];
        $data['point'] = 'm-'.substr(str_shuffle($permitted_chars), 0, 3);
        ProficiencyIndex::create($data);
        
        return redirect()->route('backend.pro-index.index')->with('success', __('Created successfully'));
    }
    
    public function edit($id) {
        $proficiencyIndex = ProficiencyIndex::findOrFail($id);
        
        return view('pro-index.edit', compact('proficiencyIndex'));
    }
    
    public function update(Request $request, $id) {
        $proficiencyIndex = ProficiencyIndex::findOrFail($id);
        $proficiencyIndex->fill($request->all());
        $proficiencyIndex->save();
        
        return redirect()->route('backend.pro-index.index')->with('success', __('Updated successfully'));
    }
    
    public function destroy($id) {
        $proficiencyIndex = ProficiencyIndex::findOrFail($id);
        $proficiencyIndex->delete();
        
        return redirect()->route('backend.pro-index.index')->with('success', 'Deleted successfully');
    }

    public function biDestroy($id) {
        DB::table('behaviour_indices')
            ->where('id', $id)
            ->delete();
        
        return redirect()->route('backend.pro-index.bi-index.index')->with('success', 'Deleted successfully');
    }
}
