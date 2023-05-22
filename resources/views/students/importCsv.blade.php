@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Dashboard</h1>
@stop

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Import Students
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">Choose file</label>
                            <input type="file" class="form-control-file" id="file" name="file">
                        </div>
                        @if(Session::has('success'))
                        <div class="alert alert-success" role="alert">
                            {{Session::get('success')}}
                        </div>
                        @endif
                        <button type="submit" class="btn btn-primary">Import</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Import Modules
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">Choose file</label>
                            <input type="file" class="form-control-file" id="file" name="file">
                        </div>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </form>
                </div>
            </div>
        </div> -->
    </div>
</div>




@stop

@section('css')

@stop

@section('js')

@stop