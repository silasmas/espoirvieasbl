@extends('emails.layout')

@section('content')
    <h1 style="color: #0172b8; font-size: 22px;">Nouveau message de contact</h1>

    <p>Un visiteur a envoyé un message via le formulaire du site.</p>

    <div style="background: #f5f8fa; padding: 16px; border-radius: 8px; margin: 20px 0;">
        <p style="margin: 0;"><strong>Nom :</strong> {{ $contactMessage->name }}</p>
        <p style="margin: 8px 0 0 0;"><strong>E-mail :</strong> <a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a></p>
        <p style="margin: 8px 0 0 0;"><strong>Sujet :</strong> {{ $contactMessage->subject }}</p>
        <p style="margin: 8px 0 0 0;"><strong>Date :</strong> {{ $contactMessage->created_at->format('d/m/Y à H:i') }}</p>
        @if($contactMessage->ip_address)
            <p style="margin: 8px 0 0 0;"><strong>IP :</strong> {{ $contactMessage->ip_address }}</p>
        @endif
    </div>

    <p><strong>Message :</strong></p>
    <p style="white-space: pre-wrap; background: #fff; border: 1px solid #e5e7eb; padding: 12px; border-radius: 6px;">{{ $contactMessage->message }}</p>

    <p style="margin-top: 24px;">Consultez l’administration Filament pour répondre et marquer le message comme traité.</p>
@endsection