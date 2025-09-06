@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Invitation Accepted')

@section('content')
    <h1 style="font-size: 22px; color: black;">Invitation Accepted</h1> <br>
    <p>
        Hi {{ $name }},
    </p>
    <p>
        A user has accepted your invitation to use the platform
    </p>
@endsection