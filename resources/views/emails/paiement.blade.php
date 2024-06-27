<!DOCTYPE html>
<html lang="fr">
<head>
    <title>{{ $details['title'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            color: #333;
        }
        p {
            color: #666;
        }
        ul {
            list-style-type: none;
        }
        li {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<h1 style="color: #2F4F4F;">{{ $details['title'] }}</h1>
<p style="color: #696969;">{{ $details['body'] }}</p>
<h2 style="color: #2F4F4F;">Détails de la réservation</h2>
<ul>
    <li style="color: #808080;">Date de réservation: {{$reservation->date_res}}</li>
    <li style="color: #808080;">Nombre de billets: {{$reservation->nb_billets}}</li>
    <li style="color: #808080;">Montant: {{$reservation->montant}}</li>
</ul>
<h2 style="color: #2F4F4F;">Détails de l'événement</h2>
<ul>
    <li style="color: #808080;">Titre: {{$reservation->evenement->titre}}</li>
    <li style="color: #808080;">Date de l'événement: {{$reservation->evenement->date_event}}</li>
    <li style="color: #808080;">Lieu: {{$reservation->evenement->lieu->nom}}</li>
</ul>
<p style="color: #696969;">Cordialement,</p>
<p style="color: #696969;">TicketMain</p>
</body>
</html>
