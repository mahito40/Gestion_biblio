<h2>Rappel de retour</h2>

<p>Bonjour {{ $emprunt->user->name }},</p>

<p>
Vous avez emprunté le livre <strong>{{ $emprunt->livre->titre }}</strong>
et la date de retour prévue est dépassée.
</p>

<p>Merci de le retourner dès que possible.</p>