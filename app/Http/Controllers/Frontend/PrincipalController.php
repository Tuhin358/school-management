<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Containt\Principal;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PrincipalController extends Controller
{
    protected $model = Principal::class;

    public function index()
    {
        $principals = $this->model::get();
        return view('containt.principal.index', compact('principals'));
    }

    function create()
    {
        return view('containt.principal.create');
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
        return redirect()->route('backend.principal.index')->with('success', 'Principal Inserted successfully');
    }

    function edit($id)
    {
        $principal = $this->model::findOrFail($id);
        return view('containt.principal.edit', compact('principal'));
    }
    function update(Request $request, $id)
    {
        $principal = $this->model::findOrFail($id);

        $data = $request->except('photo');
        if ($request->hasFile('photo')) {
            $des = 'upload/authority/';
            if (Storage::exists($des,$principal->photo)) {
                Storage::delete($des,$principal->photo);
            }
            
            $file = $request->file('photo');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $file->move($des, $name);
            $data['photo'] = $name;
        }
        $principal->update($data);
        return redirect()->route('backend.principal.index')->with('success', 'Principal Updated successfully');
    }
    function destroy($id) {
        $this->model::findOrFail($id)->delete();
        return redirect()->route('backend.principal.index')->with('success', 'Principal Deleted successfully');
    }
    function active($id) {
        $principal = $this->model::get();
        foreach ($principal as $key => $item) {
            $this->model::findOrFail($item->id)->update([
                'is_active' => false,
            ]);
        }
        $this->model::findOrFail($id)->update([
            'is_active' => true,
        ]);
        return redirect()->route('backend.principal.index')->with('success', 'Principal Activated successfully');
    }
}
