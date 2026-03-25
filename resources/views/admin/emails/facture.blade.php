<!DOCTYPE html>
<html>
<head>
    <title>Facture commande #{{ $commande->numero_commande }}</title>
</head>
<body>
    <h1>Merci pour votre commande !</h1>
    <p>Bonjour {{ $commande->utilisateur->prenom }},</p>
    <p>Votre commande #{{ $commande->numero_commande }} a bien été enregistrée.</p>

    <h3>Récapitulatif :</h3>
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fa;">
                <th style="padding:8px; border:1px solid #ddd;">Produit</th>
                <th style="padding:8px; border:1px solid #ddd;">Quantité</th>
                <th style="padding:8px; border:1px solid #ddd;">Prix</th>
                <th style="padding:8px; border:1px solid #ddd;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commande->articles as $article)
            <tr>
                <td style="padding:8px; border:1px solid #ddd;">{{ $article->variation->produit->nom }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ $article->quantite }}</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ number_format($article->prix_unitaire,0,',',' ') }} FCFA</td>
                <td style="padding:8px; border:1px solid #ddd;">{{ number_format($article->total_ligne,0,',',' ') }} FCFA</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="padding:8px; border:1px solid #ddd; text-align:right;">Sous-total</th>
                <th style="padding:8px; border:1px solid #ddd;">{{ number_format($commande->sous_total,0,',',' ') }} FCFA</th>
            </tr>
            <tr>
                <th colspan="3" style="padding:8px; border:1px solid #ddd; text-align:right;">Frais de livraison</th>
                <th style="padding:8px; border:1px solid #ddd;">{{ number_format($commande->frais_livraison,0,',',' ') }} FCFA</th>
            </tr>
            <tr>
                <th colspan="3" style="padding:8px; border:1px solid #ddd; text-align:right;">Taxe</th>
                <th style="padding:8px; border:1px solid #ddd;">{{ number_format($commande->taxe,0,',',' ') }} FCFA</th>
            </tr>
            <tr>
                <th colspan="3" style="padding:8px; border:1px solid #ddd; text-align:right;">TOTAL</th>
                <th style="padding:8px; border:1px solid #ddd;">{{ number_format($commande->total,0,',',' ') }} FCFA</th>
            </tr>
        </tfoot>
    </table>

    <p>Vous pouvez télécharger votre facture en PDF depuis votre espace client.</p>
    <p>À bientôt sur {{ config('app.name') }} !</p>
</body>
</html>
