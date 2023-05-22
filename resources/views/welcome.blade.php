@extends('layouts.main')

@section('title')
FMP
@endsection

@section('content')

@guest
<!-- <div class="logoimg"><img src="assets/imgs/logofmpm.png" alt=""></div> -->
<div  class="logoimg  text-center p-2" ><img src="{{asset('images/logofmpm.png')}}"  style="max-width: 16%" alt="Profile photo"></div>

<div class="main-home">
    <div class="header">
        <h3>Service Scolarité Pharmacie</h3>
        <p> Pour soumettre une demande de documents officiels de scolarité en ligne, une authentification via votre compte gmail académique sera demandé. </p>
        <p> Une plateforme est créée et elle est mise à votre disposition pour vous "rappeler" le compte académique :<a href="http://e-student.uca.ma">http://e-student.uca.ma</a>.</p>

        <button class="auth"><a href="{{route('login')}}">>Accéder au service de scolarité en ligne</a> </button>
       <!--  <a href="{{route('register')}}" class="btn btn-outline-info">register</a> -->
    </div>
    <div class="footer">
        <h4>Lien utiles</h4>
        <ul>
            <li><a href="http://www.fmpm.uca.ma/">Site de la faculte</a></li>
            <li><a href="http://www.fmpm.uca.ma/?page_id=369">Planning des cours</a></li>
            <li><a href="http://www.fmpm.uca.ma/?page_id=2458">Plateforme E-campus</a></li>
        </ul>
    </div>
    <br>
</div>

@endguest



@auth

<div class="container my-5 p-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-3">
                <!-- <h2>Welcome Back </h2>
                <hr> -->
                <!--  @guest
                 <a href="{{route('login')}}" class="btn btn-outline-info">Login</a>
                    <a href="{{route('register')}}" class="btn btn-outline-info">register</a>

                @endguest -->
                <!-- @auth -->
                <div class="d-flex justify-content-center align-items-center">
                    <div class="logout_link">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-outline-danger mx-3">
                                    {{ __('Logout') }}
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="home_page_link">
                        <a href="{{route('students.index')}}" class="btn btn-outline-primary">Home</a>
                    </div>
                </div>
               <!--  @endauth -->
            </div>
        </div>
    </div>
</div>


 @endauth




<style>
    .main-home {
        margin: auto;
        background-color: rgb(217, 237, 237);
        width: 80%;
        height: 100%;
    }

    .main-home .header {
        display: flex;
        flex-direction: column;
    }

    .main-home .header h3 {
        text-align: center;
        margin-top: 11px;
    }

    .main-home .header p {
        padding: 10px;
        max-width: 88%;
        margin-left: 28px;
        font-weight: 500;
    }

    .main-home .header p::before {
        content: ".";
        font-weight: 900;
        font-size: xx-large;
    }

    .auth {
        border-radius: 20px;
        background-color: burlywood;
        padding: 8px;
        font-family: serif;
        font-size: large;
        width: 40%;
        margin-left: 40%;
        margin-top: 4%;
    }

    .auth:hover {
        background-color: lightslategray;
        transition: 0.5s;
        border: none;
    }

    .footer {
        margin: 50px;

    }

    .footer ul {
        display: flex;
        flex-direction: row;

    }

    .footer li {
        margin: 40px;
        list-style-type: none;
    }

    .footer li::before {
        content: "|";
        font-weight: bolder;
        font-size: x-large;
    }

    .footer li a {
        margin: 4px;
        text-decoration: none;
        font-weight: 600;
        color: black;
    }

    .footer li a:hover {
        background-color: #fff;
        padding: 10px;
        transition: 1s;
    }
</style>
@endsection