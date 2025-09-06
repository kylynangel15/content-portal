@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Approved Access Request')

@section('content')
    <h1 style="font-size: 22px; color: black;">Approved Access Request</h1> <br>
    <p>
        Hi {{ $name }},
    </p>
    <p>
        An admin has approved your request to access the platform. 
        You can set up your password using the link below.
    </p>

    <div style="display: flex; justify-content: center; margin: 3rem;">
        <a href="{{ $link }}" target="_blank" style="display: inline-block; width: 160px; height: 40px; background: #F6F6F6; border: 2px solid #007CAD; border-radius: 30px; text-align: center; line-height: 40px; font-family: 'Roboto', sans-serif; font-size: 13px; color: #000000; text-decoration: none;">
            Set Up Password
        </a>
    </div>
@endsection