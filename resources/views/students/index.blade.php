@extends('adminlte::page')


<!-- @section('plugins.Datatables', true) -->

@section('title', 'Dashboard')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
<div class="row">
        <div class="col-md-10 mx-auto">
            <div class="row my-5">
                <div class="col-md-6 mx-auto">
                    @include('layouts.alert')
                </div>
            </div>
            <div class="card my-3">
                <div class="card-header">
                    <h3 class="text-center text-uppercase">
                        students
                    </h3>
                </div>
                <div class="card-body">
                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom et Prenom</th>
                                <th>Niveau</th>
                                <th>Apogee</th>
                                <th>Genre</th>                                                                
                                <th></th>
                            </tr>
                        </thead>
                         <tbody>
                               @foreach ($students as $key => $student)
                                <tr>
                                    <td>{{$key+=1}}</td>
                                    <td>{{$student->nom}}</td>
                                    <td>{{$student->niveau}}</td>
                                    <td>{{$student->apogee}}</td>
                                    <td>{{$student->genre}}</td> 
                                    
                                     <td class="d-flex justify-content-center align-items-center">
                                        
                                        <a href="{{route('students.edit',$student->id)}}"
                                            class="btn btn-sm mx-2">
                                            <i class="fas fa-edit"></i>
                                        </a>          
                                    
                                        <a href="{{ route('students.show', ['id' => $student->id ?? '', 'cne' => $student->cne ?? '']) }}"
                                            class="btn btn-sm btn-primary">
                                            <!-- <i class="fas fa-eye"></i> -->Profiel
                                        </a>


                                    </td>
                                </tr>
                            @endforeach
                        </tbody>  
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

<script>
        $(document).ready( function () {
            $('#myTable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'excel', 'csv', 'pdf', 'print', 'colvis'
                ]
            });
        });
 </script>
 


@if(session()->has("success"))
<script>
Swal.fire({
title: '{{session()->get("success")}}',
showClass: {
popup: 'animate__animated animate__fadeInDown'
},
hideClass: {
popup: 'animate__animated animate__fadeOutUp'
}
})
</script>
@endif
@stop
                                                        
                                                    