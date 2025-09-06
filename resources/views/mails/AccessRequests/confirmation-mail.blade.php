@extends('mails.PDFParserMail.layouts.base')

@section('title', 'New Access Request')

@section('content')
    <h1 style="font-size: 22px; color: black;">User Access Request Confirmation</h1> <br>
    <p>
        Hello {{ $name }},
    </p>
    <p>
        Thank you for submitting your access request! Our team is currently reviewing it and will get back to you shortly.
    </p>
@endsection