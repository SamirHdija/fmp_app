@extends('adminlte::page')

@section('title', 'students Management System | Update')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="row my-5">
                <div class="col-md-6 mx-auto">
                @include('layouts.alert')
                </div>
            </div>
            <div class="card my-5">
                <div class="card-header bg-white text-center p-3">
                    <h3 class="text-dark">
                        Update student
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST" class="mt-3" action="{{ route('students.update',$student->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="fullname" class="form-label fw-bold">Full Name</label>
                            <input type="text" name="nom" value="{{old("nom",$student->nom)}}" placeholder="Full Name" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="apogee">Apogee</label>
                            <input type="text" name="apogee" value="{{old("apogee",$student->apogee)}}"  placeholder="Apogee" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="niveau">Niveau</label>
                            <input type="text" class="form-control" value="{{old("niveau",$student->niveau)}}"  name="niveau" placeholder="Niveau">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="genre">Genre</label>
                            <input type="text" class="form-control" value="{{old("genre",$student->genre)}}"  name="genre" placeholder="Genre">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="datenaissance">Datenaissance</label>
                            <input type="date" class="form-control" value="{{old("datenaissance",$student->datenaissance)}}"  placeholder="Hiring Date" name="datenaissance">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="telephone">Phone</label>
                            <input type="text" class="form-control" value="{{old("telephone",$student->telephone)}}"  placeholder="Phone" name="telephone">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="address">Address</label>
                            <input type="text" class="form-control" value="{{old("address",$student->address)}}"  placeholder="Address"
 name="address">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="email_perso">Email Personnrl</label>
                            <input type="text" class="form-control" value="{{old("email_perso",$student->email_perso)}}"  placeholder="Email Perso" name="email_perso">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="email_academic">Email Academic</label>
                            <input type="text" class="form-control" value="{{old("email_academic",$student->email_academic)}}"  placeholder="Email Academic" name="email_academic">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold" for="password">Password</label>
                            <input type="text" class="form-control" value="{{old("password",$student->password)}}"  placeholder="Password" name="password">
                        </div>
                        
                        <div class="form-group row mb-0">
                            <div class="col-md-8">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Update') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
                                       
                                                