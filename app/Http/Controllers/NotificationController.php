<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use Illuminate\Support\Carbon;
use App\Models\Demande;

class NotificationController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //for display notifications valide
        $user_email = auth()->user()->email;
        $student = DB::table('students')
            ->join('users', 'students.email_academic', '=', 'users.email')
            ->join('modules', 'students.cne', '=', 'modules.codeEtd')
            ->select('students.*', 'users.name', 'modules.*')
            ->where('users.email', '=', $user_email)
            ->first();

        $notifications = DB::table('demandes')
            ->where('codeEtd', '=', $student->cne)
            ->whereNotNull('dateValidation')
            ->get();

        return view('users.notifications', compact('student', 'notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function NotifiAttestatioNStage()
    {
        //for display NotifiAttestatioNStage
        $nb_demands = DB::table('demandes')
            ->join('students', 'demandes.codeEtd', '=', 'students.cne')
            ->where('demandes.intituleD', '=', 'Demande attestation de stage')
            ->whereNull('dateValidation')
            ->count();


        $demandes = DB::table('demandes')
            ->join('students', 'demandes.codeEtd', '=', 'students.cne')
            ->where('demandes.intituleD', '=', 'Demande attestation de stage')
            ->get();

        return view('students.notificationAttestations', compact('demandes', 'nb_demands'));
    }


    public function NotifiReleveNotes(Request $request)
    {
        //for display NotifiReleveNotes
        $nb_demands = DB::table('demandes')
            ->join('students', 'demandes.codeEtd', '=', 'students.cne')
            ->where('demandes.intituleD', '=', 'Demande de releve de notes')
            ->whereNull('dateValidation')
            ->count();


        $demandes = DB::table('demandes')
            ->join('students', 'demandes.codeEtd', '=', 'students.cne')
            ->where('demandes.intituleD', '=', 'Demande de releve de notes')
            ->get();




        return view('students.notificationReleveNotes', compact('demandes', 'nb_demands'));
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
    public function updateAttestationDemande()
    {
        $update_demande = DB::table('demandes')
            ->join('students', 'demandes.codeEtd', '=', 'students.cne')
            ->where('demandes.intituleD', 'demande attestation de stage')
            ->update(['d_eta' => 'valider', 'dateValidation' => NOW(), 'd_description' => 'Une demande de Attestation de stage a été validée']);

        return redirect()->back();
    }


    public function updateReleveteDemande()
    {
        $update_demande = DB::table('demandes')
            ->join('students', 'demandes.codeEtd', '=', 'students.cne')
            ->where('demandes.intituleD', 'Demande de releve de notes')
            ->update(['d_eta' => 'valider', 'dateValidation' => NOW(), 'd_description' => 'Une demande de relevé de notes a été validée']);

        /* if ($request->input('nb_demands') == 0) {
            $notification = new Notification([
                'cne_std' => $request->input('n_cne'),
                'descriptionN' => 'Une demande de relevé de notes a été validée.',
                'dateNotification' => Carbon::now()
            ]);
            $notification->save();
        } */

        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
