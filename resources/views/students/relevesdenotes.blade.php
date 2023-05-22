@extends('adminlte::page')

@section('title', 'Releves de notes')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-8 ">
            <h1>Releves de notes</h1>
            <p><strong>Name:</strong> {{ $student->nom }} {{ $student->prenom }} </p>
            <p><strong>ID:</strong> {{ $student->cne }} </p>
            <table class="table table-striped text-center">
                <thead>
                    <tr>
                        <th></th>
                        <th>codeM</th>
                        <th>Intitule</th>
                        <th>Not</th>
                        <th>Resultat</th>

                    </tr>
                </thead>
                <tbody >
                    @foreach ($modules as $key =>$module)
                    <tr>
                        <td>{{$key+=1}}</td>
                        <td>{{ $module->codeM }}</td>
                        <td>{{ $module->intituleM }}</td>
                        <td>{{ $module->mentionM }}</td>
                        <td>{{ $module->resultat }}</td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="#" id="printPageButton" class="btn btn-sm btn-primary mb-3 custom-print-btn" onclick="document.getElementById('printPageButton').style.display = 'none';window.print();">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
    </div>
</div>

@endsection