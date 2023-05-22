@extends('adminlte::page')

@section('title', 'Students Management System | '.$student->nom)

@section('content')

<style>
    /* .table th:first-child,
.table td:first-child {
  position: relative;
  background-color: #f8f9fa;
} */
</style>

<div class="container">
    <div class="row justify-content-start">

        <div class="col-xs-11 col-sm-11 col-md-11 col-lg-10 col-xl-10 col-xxl-10">
            <div class="row pt-2">
                <div class="col ps-4">
                    <h1 class="display-6 mb-3">
                        <i class="bi bi-person-lines-fill"></i> Student
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{route('students.index')}}">Student List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Profile</li>
                        </ol>
                    </nav>
                    <div class="mb-4">
                        <div class="row">
                            <div class="col-sm-4 col-md-3">
                                <div class="card bg-light">
                                    <div class="px-5 pt-2">


                                        @if (isset($student->photo))
                                        <img src="{{asset('/storage'.$student->photo)}}" class="rounded-3 card-img-top" alt="Profile photo">
                                        @else
                                        <img src="{{asset('images/profil.png')}}" class="rounded-3 card-img-top" alt="Profile photo">
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{$student->nom}} {{$student->prenom}}</h5>
                                        <p class="card-text">#Apogee: {{$student->apogee}}</p>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">Genre: {{$student->genre}}</li>
                                        <li class="list-group-item">CNE: {{$student->cne}}</li>
                                        {{-- <li class="list-group-item"><a href="#">View Marks &amp; Results</a></li> --}}
                                    </ul>
                                </div>
                            </div>
                            <div class="col-sm-8 col-md-9">
                                <div class="p-3 mb-3 border rounded bg-white">
                                    <h6>Student Information</h6>
                                    <table class="table table-responsive mt-3">
                                        <tbody>
                                            <tr>
                                                <th scope="row">First Name:</th>
                                                <td>{{$student->nom}}</td>
                                                <th>Last Name:</th>
                                                <td>{{$student->prenom}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Email Personnel:</th>
                                                <td>{{$student->email_perso}}</td>
                                                <th>Pass word:</th>
                                                <td>{{$student->password}}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Email Acadimic :</th>
                                                <td>{{$student->email_academic}}</td>
                                                <th>Address:</th>
                                                <td>{{$student->address}}</td>
                                            </tr>

                                            <tr>
                                                <th>Date de naissance:</th>
                                                <td>{{$student->datenaissance}}</td>
                                                <th>Phone:</th>
                                                <td>{{$student->telephone}}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            <div class="col-md-12">

                                <a href="{{ route('students.attestationdestage', $student->id) }}" class="btn btn-primary">
                                    {{ __('Générer attestation de stage') }}
                                </a>


                                <a href="{{ route('students.relevesdenotes', $student->cne) }}" class="btn btn-danger">
                                    {{ __('Releves de notes') }}
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>































@endsection