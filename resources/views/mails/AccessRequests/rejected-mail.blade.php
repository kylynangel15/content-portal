@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Rejected Access Request')

@section('content')
    <h1 style="font-size: 22px; color: black;">Rejected Access Request</h1> <br>
    <p>
        Hi {{ $name }},
    </p>
    <p>
        An admin has rejected your request for access on our platform. 
        Here's the admin's message:
    </p>
    <p style="color: gray; font-size: 14px;">
        {{ $message }}
    </p>
@endsection