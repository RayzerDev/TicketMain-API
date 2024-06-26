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
<ul>
    <li style="color: #808080;">Nom prénom: {{$client->nom . " " . $client->prenom}}</li>
    <li style="color: #808080;">Email: {{$email}}</li>
    <li style="color: #808080;">Adresse: {{$client->adresse}}</li>
    <li style="color: #808080;">Ville: {{$client->code_postal}} {{$client->ville}}</li>
    <li style="color: #808080;">Date de la création: {{\App\Models\User::findOrFail($client->user_id)->created_at}}</li>
</ul>
<p style="color: #696969;">Cordialement,</p>
<p style="color: #696969;">TicketMain</p>
</body>
</html>
