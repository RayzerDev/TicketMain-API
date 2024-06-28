<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Les billets</title>
</head>
<body>
<h1>#{{ $reservation->id }}</h1>
<h2>Le titulaire</h2>
<p>Titulaire: {{ $reservation->client->nom }} {{ $reservation->client->prenom }}</p>
<p>Adresse: {{$reservation->client->adresse}} {{$reservation->client->code_postal}} {{$reservation->client->ville}}</p>
<h2>Les billets</h2>
<p>Nombre de billets total: {{ $reservation->nb_billets }}</p>
@foreach($reservation->billets as $billet)
    <p>Categorie: {{ $billet->categorie }} - Nombre de billets: {{ $billet->pivot ? $billet->pivot->quantite : 0 }}</p>
@endforeach
<p>Prix total: {{ $reservation->montant }} €</p>
<h2>L'événement</h2>
<p>Nom de l'événement: {{ $reservation->evenement->titre }}</p>
<p>Type de l'événement: {{ $reservation->evenement->type }}</p>
<p>Date de l'événement: {{ $reservation->evenement->date_event }}</p>
</body>
</html>
