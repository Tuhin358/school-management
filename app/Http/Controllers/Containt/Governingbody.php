<?php

namespace App\Http\Controllers\Containt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Containt\GoverningBody;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GoverningbodyController extends Controller
{
    protected $model = GoverningBody::class;

    public function index()
    {
        $chairmans = $this->model::where('is_active',1)->get();
        return view('containt.chairman.index', compact('chairmans'));
    }

    function create()
    {
        return view('containt.chairman.create');
    }

    function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'contact' => 'required',
            'address' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $data = $request->except('photo');
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $name = time() . '.' . $file->getClientOriginalExtension();
                $des = 'upload/authority/';
                $file->move($des, $name);
                $data['photo'] = $name;
            }
            $this->model::create($data);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            dd($e->getMessage());
        }
        return redirect()->route('backend.chairman.index')->with('success', 'Chairman Inserted successfully');
    }

    function edit($id)
    {
        $chairman = $this->model::findOrFail($id);
        return view('containt.chairman.edit', compact('chairman'));
    }
    function update(Request $request, $id)
    {
        $chairman = $this->model::findOrFail($id);

        $data = $request->except('photo');
        if ($request->hasFile('photo')) {
            $des = 'upload/authority/';
            if (Storage::exists($des,$chairman->photo)) {
                Storage::delete($des,$chairman->photo);
            }
            
            $file = $request->file('photo');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move($des, $name);
            $data['photo'] = $name;
        }
        $chairman->update($data);
        return redirect()->route('backend.chairman.index')->with('success', 'Chairman Updated successfully');
    }
    function destroy($id) {
        $this->model::findOrFail($id)->delete();
        return redirect()->route('backend.chairman.index')->with('success', 'Chairman Deleted successfully');
    }
    function active($id) {
        $chairman = $this->model::get();
        foreach ($chairman as $key => $item) {
            $this->model::findOrFail($item->id)->update([
                'is_active' => false,
            ]);
        }
        $this->model::findOrFail($id)->update([
            'is_active' => true,
        ]);
        return redirect()->route('backend.chairman.index')->with('success', 'Chairman Activated successfully');
    }
}
