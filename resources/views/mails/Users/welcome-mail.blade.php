@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Welcome')

@section('content')
    <h1 style="font-size: 22px; color: black;">Welcome</h1> <br>
    <p>
        Hi {{ $name }},
    </p>
    <p>
        Welcome to the {{ config('app.name') }} family! We’re thrilled to have you join us.
    </p>

    <div style="display: flex; justify-content: center; margin: 3rem;">
        <a href="{{ $login }}" style="display: inline-block; width: 160px; height: 40px; background: #F6F6F6; border: 2px solid #007CAD; border-radius: 30px; text-align: center; line-height: 40px; font-family: 'Roboto', sans-serif; font-size: 13px; color: #000000; text-decoration: none;">
            Login
        </a>
    </div>
@endsection