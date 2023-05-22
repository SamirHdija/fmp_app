

@extends('layouts.app')

@section('content')


 <div class="container">

 <div class="r-infoEtd">
  <h4>Releve de notes de </h4>
  <p><strong>{{$student->nom}} {{$student->prenom}}</strong></p>
  <p>apogee: <strong>{{$student->apogee}} </strong></p>
  <p>cne: <strong>{{$student->cne}} </strong></p>
</div>

@foreach ($notifications as $notification)
    <div class='msg_update'>
        <strong>{{ $notification->dateValidation }}</strong> {{ $notification->d_description }}
    </div>
@endforeach


<style>
		table {
            margin: 30px auto;
			border-collapse: collapse;
			width: 75%;

		}
		th, td {
			text-align: center;
			padding: 8px;
			border: 1px solid black;
		}
		th {
			background-color: #ddd;
		}
		tr:nth-child(even) {
			background-color: #f2f2f2;
		}
        .r-infoEtd{
    display: flex;
    margin: 15px;

}
.r-infoEtd h4,p{
    padding: 15px;
    margin-right:50px;

}
.r-infoEtd p{
    margin-left:80px;
    
}
.r-infoEtd h4::after{
    content:"";
    border-right: 2px solid black;
    padding:14px;
}
.msg_update{
    padding: 20px;
  background-color: #31afb5bd;
  color: white;
  width:60%;
  margin:70px;
}
	</style>

</div>
@endsection