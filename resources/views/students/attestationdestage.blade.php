@extends('adminlte::page')

@section('title', 'Attestation de stage | '.$student->nom)

@section('content')

<style>
    /* button print */
    .custom-print-btn {
    background-color: #4CAF50;  
    border: none;
    color: white;
    padding: 8px 16px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin-bottom: 10px;
}

</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card my-5">
                <div class="card-header bg-white text-center p-3">
                <img src="{{ asset('images/Logo FMP.png') }}" alt="No Image" class="img-fluid" style="max-width: 15%">
                    <h3 class="text-dark">
                    Attestation de stage 
                    </h3>
                </div>
              
                <div class="card-body">
                   
                    <p>Attestation de stage</p>
                    <p>Nom et Prénom : {{ $student->nom }}  {{ $student->prenom }}</p>
                    <p>Date de début : {{ $student->date_debut }}</p>
                    <p>Date de fin : {{ $student->date_debut }}</p>                    
                    <p>Description des tâches :  Developpeur informatique </p>                     
                    <div style="text-align: right">
                    <img src="{{ asset('images/siniateure.jpg') }}" alt="No Image"  class="img-fluid" style="max-width: 15% ">
                    </div>

                    <a href="#" id="printPageButton" class="btn btn-sm btn-primary mb-3 custom-print-btn" onclick="document.getElementById('printPageButton').style.display = 'none';window.print();">
                    <i class="fas fa-print"></i> Print
                    </a>

                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
                                                        
                                                    