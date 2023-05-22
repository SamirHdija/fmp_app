@extends('layouts.app')

@section('content')




<div class="student-profile py-4">
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-header bg-transparent text-center">
          <img src="{{asset('images/profil.png')}}" class="rounded-3 card-img-top" alt="Profile photo" style="max-width: 50%">
          </div>
          <div class="card-body" style="background-color: #b4e792; text-align: center;">
            <p class="mb-0"><strong class="pr-1">Niveau : </strong>niveau </p>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header bg-transparent border-0">
            <h3 class="mb-0"><i class="far fa-clone pr-1"></i>Generale Information</h3>
          </div>
          <div class="card-body pt-0">
            <table class="table table-bordered">
              <tr>
                <th width="30%">Apogee</th>
                <td width="2%">:</td>
                <td>{{$student->apogee}}</td>
              </tr>
              <tr>
                <th width="30%">CNE</th>
                <td width="2%">:</td>
                <td>{{$student->cne}} </td>
              </tr>
              <tr>
                <th width="30%">Email academique</th>
                <td width="2%">:</td>
                <td>{{$student->email_academic}} </td>
              </tr>
              <tr>
                <th width="30%">Prenom </th>
                <td width="2%">:</td>
                <td> {{$student->prenom}} </td>
              </tr>
              <tr>
                <th width="30%">Nom </th>
                <td width="2%">:</td>
                <td>{{$student->nom}} </td>
              </tr>
              <tr>
                <th width="30%">genre</th>
                <td width="2%">:</td>
                <td>{{$student->genre}} </td>
              </tr>
              <tr>
                <th width="30%">Email personel</th>
                <td width="2%">:</td>
                <td>{{$student->email_perso}}</td>
              </tr>
              <tr>
                <th width="30%">Telephone</th>
                <td width="2%">:</td>
                <td>{{$student->telephone}} </td>
              </tr>
              <tr>
                <th width="30%">Date de Naissance</th>
                <td width="2%">:</td>
                <td>{{$student->datenaissance}}</td>
              </tr>
              <tr>
                <th width="30%">Adress</th>
                <td width="2%">:</td>
                <td>{{$student->address}}</td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



<style>
  /* Profile d'etudiant */

  .student-profile {
    margin: 20px;
    border: 2px solid black;
  }

  .student-profile .card {
    border-radius: 10px;
  }

  .student-profile .card .card-header .profile_img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    margin: 10px auto;
    border: 10px solid #ccc;
    border-radius: 50%;
  }

  .student-profile .card h3 {
    font-size: 20px;
    font-weight: 700;
  }

  .student-profile .card p {
    font-size: 16px;
    color: #000;
  }

  .student-profile .table th,
  .student-profile .table td {
    font-size: 14px;
    padding: 5px 10px;
    color: #000;
  }
</style>
@endsection