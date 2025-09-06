@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Version Approved')

@section('content')
    <h1 style="font-size: 22px; color: black;">Version Approved</h1>
    <p>
        Hello Admin,
    </p>
    <p>
        The version <strong> {{ $versionNumber }}</strong> of <strong>{{ $publicationTitle }}</strong> has been approved.
    </p>

    <div style="display: flex; justify-content: center; margin: 3rem;">
        <a href="{{ $login }}" style="display: inline-block; width: 160px; height: 40px; background: #F6F6F6; border: 2px solid #007CAD; border-radius: 30px; text-align: center; line-height: 40px; font-family: 'Roboto', sans-serif; font-size: 13px; color: #000000; text-decoration: none;">
            Login
        </a>
    </div>
@endsection