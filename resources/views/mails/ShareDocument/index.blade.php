@extends('mails.PDFParserMail.layouts.base')

@section('title', $title)

@section('content')
    <h1 style="text-align: left; font-size: 22px; color: black;">{{ $title }}</h1>
    <p style="text-align: left">
        {{ $body }}
    </p>
    <a href="{{ $url }}" style="background-color: #002F6C; border: none; border-radius: 20px; color: white; padding: 15px 32px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px;"> View Document </a>
@endsection