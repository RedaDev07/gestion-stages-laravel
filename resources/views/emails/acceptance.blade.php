<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceptation de votre demande de stage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header mb-4">
            <!-- <img src="https://via.placeholder.com/150x50?text=Logo+Entreprise" alt="Logo de l'entreprise" class="mb-3"> -->
            <h4>Service des Stages et Carrières</h4>
        </div>

        <div class="content mb-4">
            <p>Bonjour {{ $name }},</p>
            
            <p>Nous avons le plaisir de vous informer que votre demande de stage a été acceptée au sein de notre entreprise.</p>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Informations importantes</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Lieu :</strong> Bureau des stages - 123 Rue de l'Entreprise, Oujda</li>
                        <li class="list-group-item"><strong>Date :</strong> 02/06/2025</li>
                        <li class="list-group-item"><strong>Heure :</strong> 10h00 matin</li>
                        <li class="list-group-item"><strong>Contact :</strong> eStageia@gmail.com - 05 23 45 67 89</li>
                    </ul>
                </div>
            </div>

            <p><strong>Documents à apporter :</strong></p>
            <ol>
                <li>Votre CV à jour</li>
                <li>Votre lettre de motivation</li>
                <li>Une pièce d'identité</li>
                <li>Votre convention de stage (si applicable)</li>
            </ol>

            <p>Pour confirmer votre présence ou pour toute question, vous pouvez répondre directement à cet email ou contacter notre bureau des stages.</p>

            <div class="d-grid gap-2 col-md-6 mx-auto mb-4">
                <a href="mailto:stages@entreprise.com" class="btn btn-primary">Contacter le bureau des stages</a>
            </div>

            <p>Nous vous remercions pour l'intérêt que vous portez à notre entreprise et nous nous réjouissons de vous accueillir prochainement.</p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} [Nom de l'entreprise]. Tous droits réservés.</p>
            <p>
                <a href="[Lien vers les mentions légales]" style="color: #6c757d; text-decoration: none;">Mentions légales</a> | 
                <a href="[Lien vers la politique de confidentialité]" style="color: #6c757d; text-decoration: none;">Politique de confidentialité</a>
            </p>
        </div>
    </div>
</body>
</html>