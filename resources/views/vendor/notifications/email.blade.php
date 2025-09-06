@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Reset Your Password')

@section('content')
    <h1 style="font-size: 22px; color: black;">Reset Your Password</h1> <br>
    <p>
        Hello,
    </p>
    <p>
        We received a request to reset your password. Click the link below to set a new password:
    </p>

    <div style="display: flex; justify-content: center; margin: 3rem;">
        <a href="{{ $actionUrl }}" style="display: inline-block; width: 160px; height: 40px; background: #F6F6F6; border: 2px solid #007CAD; border-radius: 30px; text-align: center; line-height: 40px; font-family: 'Roboto', sans-serif; font-size: 13px; color: #000000; text-decoration: none;">
            {{ $actionText }}
        </a>
    </div>

    <p>
        If you didn’t request this, you can safely ignore this email. Your password will remain unchanged.
    </p>
@endsection