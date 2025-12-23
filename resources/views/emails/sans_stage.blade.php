@component('mail::message')
# Bonjour {{ $demande->first_name }} {{ $demande->last_name }},

Nous vous informons que votre demande de stage n’a pas encore été attribuée. Voici un résumé de votre demande :

- **Email** : {{ $demande->email }}
- **Téléphone** : {{ $demande->telephone }}
- **Ville** : {{ $demande->city }}
- **Date de soumission** : {{ $demande->date_soumission }}

@component('mail::button', ['url' => route('admin.dashboard')])
Voir les détails
@endcomponent

Merci,<br>
{{ config('app.name') }}
@endcomponent
