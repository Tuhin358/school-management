<?php

namespace App\Http\Controllers\Academic;

use Illuminate\Http\Request;
use App\Models\Academic\Classes;
use App\Models\Routine;
use App\Models\Academic\Section;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RoutineController extends Controller
{
  public function print($class_id, $section_id = null) {
    return view('components.academic.print-routine', compact('class_id', 'section_id'));
  }
  public function apiRoutineStore(Request $request)
  {
    $data = json_decode($request->getContent(), true);

    $allClassId = $data[0]['class_id'];
    $allSecitonId = $data[0]['section_id'];

    Routine::where([
      'class_id' => $allClassId,
      'section_id' => $allSecitonId
    ])->delete();

    foreach ($data as $item) {
      $dayId = $item['day_id'];
      $subjectId = $item['subject_id'];
      $teacherId = $item['teacher_id'];
      $startTime = $item['start_time'];
      $endTime = $item['end_time'];
      $roomId = $item['room_id'];

      $routine = new Routine;
      $routine->day_id = $dayId;
      $routine->class_id = $allClassId;
      $routine->section_id = $allSecitonId;
      $routine->subject_id = $subjectId;
      $routine->teacher_id = $teacherId;
      $routine->start_time = $startTime;
      $routine->end_time = $endTime;
      $routine->room_id = $roomId;
      $routine->save();
    }

    return response()->json(['message' => 'Routine saved successfully'], 200);
  }


  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    if (!userHasPermission('routine-index')) {
      hasNotPermission();
    }
    $class = Classes::all();
    $sections = Section::all();
    $class_id = $request->class_id ?? '';
    $section_id = $request->section_id ?? '';
    return view('components.academic.routine', compact('class', 'class_id', 'section_id', 'sections'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
  }

  public function store(Request $request)
  {
    if (userHasPermission('routine-store')) {

    } else {
      hasNotPermission();
    }
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $data = Routine::find($id);
    return response()->json($data);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request)
  {
    if (userHasPermission('routine-update')) {
      $request->validate([
        'name' => 'required'
      ]);
      Routine::find($request->update_id)->update([
        'name' => $request->name,
      ]);
      return redirect()->route('backend.routine.index')->with('success', 'Routine Updated Successfull');
    } else {
      hasNotPermission();
    }
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    if (userHasPermission('routine-delete')) {
      Routine::find($id)->delete();
      return redirect()->route('backend.routine.index')->with('success', 'Routine Deleted Successfull');
    } else {
      hasNotPermission();
    }
  }

  public function getSection($id)
  {
    $section = Classes::join('class_section_assigns', 'classes.id', 'class_section_assigns.class_id')
      ->join('sections', 'sections.id', 'class_section_assigns.section_id')
      ->where('classes.id', $id)
      ->select('sections.*')
      ->get();
    return response()->json($section);
  }
}
