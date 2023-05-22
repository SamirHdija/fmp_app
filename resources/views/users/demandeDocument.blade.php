@extends('layouts.app')

@section('content')

@if( \App\Models\Demande::where('codeEtd', $cne)->where('intituleD', 'Demande attestation de stage')->count() == 0)
<div class="card">
    <h4>Demande attestation de stage</h4>
    <span>Une seule demande par annee</span>
    <div class="captcha-container">
        <span>Demande_S2023 :</span>
        <form action="{{ route('demande')}}" method="post">
            @csrf        
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            <input type='hidden' name='intituleD' value='Demande attestation de stage' />
            <input type="submit" name="" value="Demander">
        </form>
    </div>
</div>


@else

<div class="card" id="myDiv">
    <h4>Demande Attestation de stage</h4>
    <div class="captcha-container">
        <span>vous avez deja fait une demande <strong>Attestation de stage</strong> le <strong></strong></span>
    </div>
    <p>Vous pouvez obtenir votre papier après 3 jours</p>
</div>
@endif






@if( \App\Models\Demande::where('codeEtd', $cne)->where('intituleD', 'Demande de releve de notes')->count() == 0)
<div class="card">
    <h4>Demande de releve de notes</h4>
    <span>Une seule demande par annee</span>
    <div class="captcha-container">
        <span>Demande_S2023 :</span>
        <form action="{{ route('demande')}}" method="post">
            @csrf
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            <input type='hidden' name='intituleD' value='Demande de releve de notes' />
            <input type="submit" name="" value="Demander">
        </form>
    </div>
</div>
@else

<div class="card" id="myDiv">
    <h4>Demande de releve de notes</h4>
    <div class="captcha-container">
        <span>vous avez deja fait une demande <strong>Releve de notes</strong> le <strong></strong></span>
    </div>
    <p>Vous pouvez obtenir votre papier après 3 jours</p>
</div>
@endif

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<style>
    .card {
        background-color: #f0f0f0;
        border: 1px solid #ccc;
        padding: 20px;
        text-align: center;
        max-width: 500px;
        margin: 50px auto;
    }

    .captcha-container {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
    }

    .captcha-container img {
        margin-right: 10px;
    }

    .popup {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    .popup-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #fff;
        padding: 20px;
        text-align: center;
        max-width: 500px;
    }

    .popup h4 {
        margin-bottom: 10px;
    }

    #popup-btn {
        background-color: #ddd;
        border: none;
        padding: 10px 15px;
        font-size: 16px;
        cursor: pointer;
    }

    #popup-btn {
        background-color: #ddd;
        border: black 1px solid;
        padding: 5px 7px;
        font-size: 15px;
        cursor: pointer;
        width: 100px;
        margin-left: 330px;

    }
</style>
@endsection