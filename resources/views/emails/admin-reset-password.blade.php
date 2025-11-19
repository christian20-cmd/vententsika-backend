<!DOCTYPE html>
<html>
<head>
    <title>Réinitialisation de mot de passe</title>
</head>
<body>
    <h2>Réinitialisation de votre mot de passe administrateur</h2>
    <p>Bonjour {{ $nom_complet }},</p>
    <p>Vous avez demandé la réinitialisation de votre mot de passe administrateur.</p>
    
    <p><strong>Votre code de réinitialisation :</strong></p>
    <div style="font-size: 24px; font-weight: bold; color: #007bff; padding: 10px; background-color: #f8f9fa; border-radius: 5px; text-align: center; margin: 20px 0;">
        {{ $code }}
    </div>
    
    <p>Utilisez ce code dans l'application pour réinitialiser votre mot de passe.</p>
    <p>Ce code expirera dans {{ $expiration_minutes }} minutes.</p>
    
    <p>Si vous n'avez pas demandé cette réinitialisation, ignorez simplement cet email.</p>
</body>
</html>