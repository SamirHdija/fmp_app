@extends('layouts.app')

@section('content')


<div class="r-infoEtd">
  <h4>Releve de notes de </h4>
  <p><strong>{{$module->nom}} {{$module->prenom}}</strong></p>
  <p>apogee: <strong>{{$module->apogee}} </strong></p>
  <p>cne: <strong>{{$module->cne}} </strong></p>
</div>
<table>
  <thead>
    <tr>
      <th>Semestre</th>
      <th>Intiule de Module</th>
      <th>Note</th>
      <th>Mention</th>
      <th>Résultat</th>
    </tr>
  </thead>
  <tbody>

    <tr>
      <!-- add for ech as row -->
      <td>{{$module->niveau}}</td>
      <td>{{$module->intituleM}}</td>
      <td>{{$module->noteM}}</td>
      <td>{{$module->mentionM}}</td>
      <td>{{$module->resultat}}</td>
    </tr>

  </tbody>
</table>
<style>
  table {
    margin: 30px auto;
    border-collapse: collapse;
    width: 75%;

  }

  th,
  td {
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

  .r-infoEtd {
    display: flex;
    margin: 15px;

  }

  .r-infoEtd h4,
  p {
    padding: 15px;
    margin-right: 50px;

  }

  .r-infoEtd p {
    margin-left: 80px;

  }

  .r-infoEtd h4::after {
    content: "";
    border-right: 2px solid black;
    padding: 14px;
  }
</style>

@endsection