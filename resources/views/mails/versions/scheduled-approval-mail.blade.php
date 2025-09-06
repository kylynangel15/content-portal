@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Scheduled Version Approval')

@section('content')
    <h1 style="font-size: 22px; color: black;">Scheduled Version Approval</h1>
    <p>
        Hello,
    </p>
    <p>
        The following item has been scheduled for approval: <br><br>

        <strong>Publication:</strong> {{ $publication }} <br>
        <strong>Version:</strong> {{ $versionNumber }} <br>
        <strong>Approval Date:</strong> {{ $approvalDate }}
    </p>
    <p>
    If this was not intended, please review immediately.
    </p>

    <div style="display: flex; justify-content: center; margin: 3rem;">
        <a href="{{ $login }}" style="display: inline-block; width: 160px; height: 40px; background: #F6F6F6; border: 2px solid #007CAD; border-radius: 30px; text-align: center; line-height: 40px; font-family: 'Roboto', sans-serif; font-size: 13px; color: #000000; text-decoration: none;">
            View Publication
        </a>
    </div>
@endsection