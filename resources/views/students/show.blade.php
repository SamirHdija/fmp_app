@extends('adminlte::page')

@section('title', 'Students Management System | '.$student->nom)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card my-5">
                <div class="card-header bg-white text-center p-3">
                    <h3 class="text-dark">
                        Profile : {{$student->nom}}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group row mb-0">
                        <div class="col-md-12">
                        <!-- this is place route certifacate -->
                            <a href=""
                                class="btn btn-outline-dark">
                                {{ __(' Attestation de stage') }}
                            </a>    
                    
                            <a href=""
                                class="btn btn-outline-danger">
                                {{ __('Releves de notes') }}
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group mb-3">
                        <label for="nom" class="form-label fw-bold">Full Name</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->nom}}
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="apogee" class="form-label fw-bold">Apogee</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->apogee}}
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="niveau" class="form-label fw-bold">Niveau</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->niveau}}
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="genre" class="form-label fw-bold">Genre</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->genre}}
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="datenaissance" class="form-label fw-bold">Date de naissance</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->datenaissance}}
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="telephone" class="form-label fw-bold">Telephone</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->telephone}}
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="address" class="form-label fw-bold">Address</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->address}}
                        </div>


                        <div class="form-group mb-3">
                        <label for="email_perso" class="form-label fw-bold">Email personne</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->email_perso}}
                        </div>
                        <div class="form-group mb-3">
                        <label for="email_academic" class="form-label fw-bold">Email academic</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->email_academic}}
                        </div>
                        <div class="form-group mb-3">
                        <label for="password" class="form-label fw-bold">Password</label>
                        <div class="border border-secondary rounded p-2">
                            {{$student->password}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
                                                        
                                                    