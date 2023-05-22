<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class demandeDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $user_email = auth()->user()->email;

        $student = DB::table('students')
            ->where('email_academic', $user_email)
            ->first();
        $cne = $student->cne;
        return view("users.demandeDocument", compact('cne'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $user_email = auth()->user()->email;

        $student = DB::table('students')
            ->where('email_academic', $user_email)
            ->first();

        $request->validate([
            
            'g-recaptcha-response' => 'required|recaptcha',
        ]);

        DB::table('demandes')->insert([
            'intituleD' => $request->input('intituleD'),
            'dateDemande' => now(),
            'd_eta' => 'Nouveau',
            'codeEtd' => $student->cne,
        ]);
        return redirect("/demande-documents");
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
