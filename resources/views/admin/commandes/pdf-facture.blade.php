<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture #{{ $commande->numero_commande }}</title>
    <style>
        /* Reset et styles de base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            background: #f5f6fa;
            padding: 40px;
            color: #1e2b4f;
        }

        /* Carte principale */
        .invoice-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        /* En-tête avec dégradé */
        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 50px;
            color: white;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .invoice-title h1 {
            font-size: 42px;
            font-weight: 800;
            margin: 0;
            letter-spacing: 2px;
        }

        .invoice-title p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 16px;
        }

        .invoice-logo {
            text-align: right;
        }

        .invoice-logo h2 {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .invoice-logo small {
            opacity: 0.8;
            font-size: 14px;
        }

        /* Informations client */
        .info-section {
            padding: 40px 50px;
            background: #f8fafc;
            border-bottom: 1px solid #e9ecef;
        }

        .info-grid {
            display: flex;
            gap: 40px;
        }

        .info-box {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            border: 1px solid #e9ecef;
        }

        .info-box h3 {
            color: #667eea;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f2f5;
        }

        .info-row {
            display: flex;
            margin-bottom: 12px;
        }

        .info-label {
            width: 120px;
            font-weight: 600;
            color: #4a5b73;
        }

        .info-value {
            flex: 1;
            color: #1e2b4f;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-success {
            background: #e3fcef;
            color: #0b4b31;
        }

        .badge-warning {
            background: #fff3d8;
            color: #7a5d00;
        }

        .badge-info {
            background: #e1f0fa;
            color: #1a5c8c;
        }

        /* Section des articles */
        .articles-section {
            padding: 0 50px 40px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e2b4f;
            margin-bottom: 25px;
            position: relative;
            padding-left: 15px;
        }

        .section-title:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
        }

        .articles-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .articles-table th {
            padding: 15px 20px;
            background: #f8fafc;
            color: #4a5b73;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 10px;
        }

        .articles-table td {
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            border: 1px solid #e9ecef;
        }

        .product-name {
            font-weight: 700;
            color: #1e2b4f;
            font-size: 16px;
        }

        .product-sku {
            color: #8392a5;
            font-size: 13px;
            margin-top: 5px;
        }

        .variation-badge {
            display: inline-block;
            padding: 4px 10px;
            background: #f0f5ff;
            color: #1a5c8c;
            border-radius: 20px;
            font-size: 12px;
            margin-right: 5px;
        }

        .amount {
            font-weight: 700;
            color: #1e2b4f;
        }

        .amount-primary {
            color: #667eea;
            font-size: 18px;
        }

        /* Récapitulatif des totaux */
        .totals-section {
            padding: 30px 50px;
            background: linear-gradient(135deg, #f8fafc 0%, #f0f2f5 100%);
            border-top: 1px solid #e9ecef;
        }

        .totals-grid {
            max-width: 400px;
            margin-left: auto;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed #d0d7e5;
        }

        .total-row:last-child {
            border-bottom: none;
        }

        .total-label {
            font-weight: 600;
            color: #4a5b73;
        }

        .total-value {
            font-weight: 700;
            color: #1e2b4f;
        }

        .grand-total {
            margin-top: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }

        .grand-total .total-label,
        .grand-total .total-value {
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        /* Pied de page */
        .invoice-footer {
            padding: 30px 50px;
            background: #1e2b4f;
            color: white;
            text-align: center;
        }

        .footer-text {
            opacity: 0.8;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .footer-contact {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 15px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            opacity: 0.9;
        }

        /* Message de remerciement */
        .thank-you {
            text-align: center;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            margin: 30px 50px 0;
        }

        .thank-you h3 {
            color: #667eea;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .thank-you p {
            color: #4a5b73;
            font-size: 16px;
        }

        /* Cachet/Stamp */
        .paid-stamp {
            position: relative;
            margin-top: 20px;
            text-align: right;
        }

        .stamp {
            display: inline-block;
            padding: 10px 30px;
            border: 3px solid #0b4b31;
            color: #0b4b31;
            font-weight: 800;
            font-size: 24px;
            text-transform: uppercase;
            border-radius: 50px;
            opacity: 0.8;
            transform: rotate(-5deg);
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- En-tête -->
        <div class="invoice-header">
            <div class="header-content">
                <div class="invoice-title">
                    <h1>FACTURE</h1>
                    <p>Document officiel</p>
                </div>
                <div class="invoice-logo">
                    <h2>{{ config('app.name') }}</h2>
                    <small>Boutique en ligne</small>
                </div>
            </div>
        </div>

        <!-- Informations client et commande -->
        <div class="info-section">
            <div class="info-grid">
                <!-- Informations facture -->
                <div class="info-box">
                    <h3>Informations facture</h3>
                    <div class="info-row">
                        <span class="info-label">N° facture :</span>
                        <span class="info-value"><strong>#{{ $commande->numero_commande }}</strong></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date :</span>
                        <span class="info-value">{{ $commande->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Statut :</span>
                        <span class="info-value">
                            @php
                                $statusClass = match($commande->statut) {
                                    'livrée' => 'badge-success',
                                    'expédiée' => 'badge-info',
                                    'en_attente' => 'badge-warning',
                                    default => 'badge-warning'
                                };
                            @endphp
                            <span class="badge-status {{ $statusClass }}">{{ strtoupper($commande->statut) }}</span>
                        </span>
                    </div>
                </div>

                <!-- Informations client -->
                <div class="info-box">
                    <h3>Client</h3>
                    <div class="info-row">
                        <span class="info-label">Nom :</span>
                        <span class="info-value"><strong>{{ $commande->utilisateur->prenom }} {{ $commande->utilisateur->nom }}</strong></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email :</span>
                        <span class="info-value">{{ $commande->utilisateur->email }}</span>
                    </div>
                    @if($commande->utilisateur->telephone)
                    <div class="info-row">
                        <span class="info-label">Tél :</span>
                        <span class="info-value">{{ $commande->utilisateur->telephone }}</span>
                    </div>
                    @endif
                </div>

                <!-- Adresse livraison -->
                @if($commande->adresseLivraison)
                <div class="info-box">
                    <h3>Adresse de livraison</h3>
                    <div class="info-row">
                        <span class="info-label">Adresse :</span>
                        <span class="info-value">
                            {{ $commande->adresseLivraison->adresse_ligne1 }}<br>
                            @if($commande->adresseLivraison->adresse_ligne2)
                                {{ $commande->adresseLivraison->adresse_ligne2 }}<br>
                            @endif
                            {{ $commande->adresseLivraison->code_postal }} {{ $commande->adresseLivraison->ville }}<br>
                            {{ $commande->adresseLivraison->pays }}
                        </span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Articles commandés -->
        <div class="articles-section">
            <h3 class="section-title">Détails de la commande</h3>

            <table class="articles-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Référence</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commande->articles as $article)
                    <tr>
                        <td>
                            <div class="product-name">{{ $article->variation->produit->nom }}</div>
                            @if($article->variation && $article->variation->valeursAttribut->count() > 0)
                            <div style="margin-top: 8px;">
                                @foreach($article->variation->valeursAttribut as $valeur)
                                    <span class="variation-badge">{{ $valeur->valeur }}</span>
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td>
                            <div class="product-sku">{{ $article->variation->produit->sku }}</div>
                        </td>
                        <td class="amount">{{ $article->quantite }}</td>
                        <td class="amount">{{ number_format($article->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                        <td class="amount amount-primary">{{ number_format($article->total_ligne, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totaux et cachet -->
        <div class="totals-section">
            <div class="totals-grid">
                <div class="total-row">
                    <span class="total-label">Sous-total :</span>
                    <span class="total-value">{{ number_format($commande->sous_total, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Frais de livraison :</span>
                    <span class="total-value">{{ number_format($commande->frais_livraison, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Taxe (TVA) :</span>
                    <span class="total-value">{{ number_format($commande->taxe, 0, ',', ' ') }} FCFA</span>
                </div>

                <div class="grand-total">
                    <div class="total-row">
                        <span class="total-label">TOTAL TTC :</span>
                        <span class="total-value">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Cachet PAYÉ -->
            @if($commande->statut_paiement === 'payé')
            <div class="paid-stamp">
                <div class="stamp">PAYÉ</div>
            </div>
            @endif
        </div>

        <!-- Message de remerciement -->
        <div class="thank-you">
            <h3>Merci pour votre confiance !</h3>
            <p>Nous vous remercions pour votre achat et espérons vous revoir bientôt.</p>
        </div>

        <!-- Pied de page -->
        <div class="invoice-footer">
            <div class="footer-text">
                {{ config('app.name') }} - Votre partenaire shopping de confiance
            </div>
            <div class="footer-contact">
                <span class="contact-item">
                    <span>📞</span> {{ $parametres['telephone'] ?? '+225 01 23 45 67' }}
                </span>
                <span class="contact-item">
                    <span>✉️</span> {{ $parametres['email_contact'] ?? 'contact@maboutique.com' }}
                </span>
                <span class="contact-item">
                    <span>📍</span> {{ $parametres['adresse'] ?? 'Abidjan, Côte d\'Ivoire' }}
                </span>
            </div>
            <div style="margin-top: 20px; font-size: 11px; opacity: 0.5;">
                Document généré le {{ now()->format('d/m/Y H:i:s') }} - Facture n°{{ $commande->numero_commande }}
            </div>
        </div>
    </div>
</body>
</html>
