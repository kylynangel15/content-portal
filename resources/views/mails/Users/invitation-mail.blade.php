@extends('mails.PDFParserMail.layouts.base')

@section('title', 'Invitation - Intelsat Technical Publications Portal')

@section('content')
    <p> Hello, </p>
    <p>
        You have been invited to access the Intelsat Technical Publications Portal. 
        Please click on the link to create a password for access. 
    </p>
    <p>
        If you have any questions, please feel fee to contact the Technical Publications Administrator at (<a href="mailto:TechPubsAdmin@intelsat.com">TechPubsAdmin@intelsat.com</a>).
    </p>

    <div style="display: flex; justify-content: center; margin: 3rem;">
        <a href="{{ $link }}" target="_blank" style="display: inline-block; width: 160px; height: 40px; background: #F6F6F6; border: 2px solid #007CAD; border-radius: 30px; text-align: center; line-height: 40px; font-family: 'Roboto', sans-serif; font-size: 13px; color: #000000; text-decoration: none;">
            Set Up Password
        </a>
    </div>

    <p>
        Regards, <br>
        Intelsat Technical Publications
    </p>
@endsection