<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //

      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index')->with([
            'students' => $students
        ]);      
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    $file = $request->file('csv_file');
    $csvData = file_get_contents($file);
    $rows = array_map('str_getcsv', explode("\n", $csvData));
    $header = array_shift($rows);

    foreach ($rows as $row) {
        $data = array_combine($header, $row);
        Student::create($data);
    }

    return redirect()->back();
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
        $student = Student::where('id', $id)->first();
        return view("students.show")->with([
            "student" => $student
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $student = Student::where('id', $id)->first();
        return view("students.edit")->with([
            "student" => $student
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $student = Student::where('id', $id)->first();
        $this->validate($request, [
            'nom' => 'required',
            'apogee' => 'required',
            'niveau' => 'required',
            'genre' => 'required',
            'datenaissance' => 'required',
            'telephone' => 'required|numeric',
            'address' => 'required',
            'email_perso' => 'required',
            'email_academic' => 'required',
            'password' => 'required',                        
        ]);
        $data = $request->except(['_token', '_method']);
        $student->update($data);
        return redirect()->route('students.index')->with([
            "success" => "Student updated successfully"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
      /*   $student = Student::where('id', $id)->first();
        $student->delete();
        return redirect()->route("students.index")->with([
            "success" => "Student deleted successfully"
        ]); */
    }
}
