@extends('adminlte::page')

@section('content')
<div class="container">
    <h1>Notifications</h1>
    <hr>


    @foreach($demandes as $demande)
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        Une nouvelle <strong>{{ $demande->intituleD }}</strong> a été introduite par <strong>{{ $demande->nom }} {{ $demande->prenom }} {{ $demande->cne }} </strong> {{ $demande->d_eta }}

        <div class="text-right">
            <a href="{{ route('students.show', ['id' => $demande->id ?? '', 'cne' => $demande->cne ?? '']) }}" class="btn btn-sm btn-primary">
                Profiel
            </a>

            <form method="POST" action="{{ route('demandeRelevetNotes.update') }}">
                @csrf
                @method('PUT')


                @if( $nb_demands == 0)
                <button type="submit" name='valider_demande' class="btn btn-success" disabled>
                    <i class="fas fa-check"></i>
                    demande deja Valider
                </button>

                <div>
                    <strong>La date de validation : {{$demande->dateValidation}}</strong>
                </div>


                @else

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i>
                    demande Valider
                </button>

                @endif
            </form>
        </div>


        <p>Number of demandes: {{ $nb_demands }}</p>

    </div>
    @endforeach

    <div>


    </div>



    <style>
        .msg_update {
            padding: 20px;
            background-color: #31afb5bd;
            color: white;
            width: 60%;
            margin: 70px;
        }
    </style>

</div>



@endsection