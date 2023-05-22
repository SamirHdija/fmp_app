<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showReleveNotes()
    {
        $user_email = auth()->user()->email;


        $module = DB::table('students')
            ->join('users', 'students.email_academic', '=', 'users.email')
            ->join('modules', 'students.cne', '=', 'modules.codeEtd')
            ->select('students.*', 'users.name', 'modules.*')
            ->where('users.email', '=', $user_email)
            ->first();
        
        return view('users.relevDeNotes', compact('module'));


    }
    public function index()
    {
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
