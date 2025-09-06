@extends('mails.PDFParserMail.layouts.base')

@section('title', 'New Feedback Submitted')

@section('content')
    <h1 style="font-size: 22px; color: black;">New Feedback Submitted</h1>

    <p><strong>Name:</strong> {{ $data['first_name'] . " " . $data['last_name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $data['details'] }}</p>
@endsection