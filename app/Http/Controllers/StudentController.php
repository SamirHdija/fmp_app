<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Module;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MyExcelImport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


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

    public function import(Request $request)
    {

        $request->validate(['excel_file' => 'require|mimes:xlsx']);
        $file = $request->file('file');

        Excel::import(new MyExcelImport(), $file);

        return redirect()->back()->with('success', 'Import successful.');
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
            "student" => $student,
        ]);
    }


  /*   public function toShowReleveNotes($cne)
    {
        $student = Student::where('cne', $cne)->first();
        $modules = Module::where('codeEtd', $student->cne)->get();
        return view("students.show")->with([
            
            "student" => $student,
            
        ]);
    } */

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

    public function getattestationdestage($id)
    {
        $student = Student::where('id', $id)->first();
        return view("students.attestationdestage")->with([
            "student" => $student
        ]);
    }

    public function getrelevesdenotes($cne)
    {                 
        $student = Student::where('cne', $cne)->first();
        $modules = Module::where('codeEtd', $student->cne)->get();
        
        return view("students.relevesdenotes")->with([
            "modules" => $modules,
            "student" => $student
        ]);
    }
    /***********************Student*********************/
    public function showStudent()
    {
        /*  $email = auth()->user()->email;
        $student = Student::where('email_academic', $email)->first();
        return view("users.home")->with([
            "student" => $student
        ]); */

        $user_email = auth()->user()->email;


        $student = DB::table('students')
            ->join('users', 'students.email_academic', '=', 'users.email')
            ->join('modules', 'students.cne', '=', 'modules.codeEtd')
            ->select('students.*', 'users.name', 'modules.*')
            ->where('users.email', '=', $user_email)
            ->first();
        return view('users.home', compact('student'));
    }
}
