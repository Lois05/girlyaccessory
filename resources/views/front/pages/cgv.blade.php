@extends('front.layouts.front')

@section('title', 'CGV - Girly\'s Accessory')

@section('content')
<!-- En-tête -->
<div class="category-header" style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);">
    <div class="container text-center">
        <h1 class="category-title">
            Conditions Générales <span>de Vente</span>
        </h1>
        <p class="category-description">
            Les présentes conditions régissent les ventes en ligne sur Girly's Accessory
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg p-5" style="border-radius: 30px;" data-aos="fade-up">
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">1. Objet</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Les présentes conditions générales de vente ont pour objet de définir les droits et obligations des parties dans le cadre de la vente en ligne de produits proposés par Girly's Accessory aux clients, sur le site www.girlys-accessory.com.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">2. Produits</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Les produits proposés à la vente sont ceux figurant sur le site, dans la limite des stocks disponibles. Les photographies des produits sont les plus fidèles possibles mais ne peuvent assurer une similitude parfaite avec le produit réel.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">3. Prix</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Les prix sont indiqués en FCFA et sont valables sur l'ensemble du territoire ivoirien. La TVA n'est pas applicable (article 293B du CGI). Les frais de livraison sont indiqués avant la validation de la commande.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">4. Commandes</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Le client passe commande sur le site et valide son panier. La commande est confirmée après paiement. Girly's Accessory se réserve le droit d'annuler toute commande d'un client avec lequel existerait un litige relatif au paiement d'une commande antérieure.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">5. Paiement</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Le paiement s'effectue en ligne par carte bancaire, Orange Money ou MTN Money. Les transactions sont sécurisées et les informations bancaires ne transitent pas sur nos serveurs.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">6. Livraison</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Les produits sont livrés à l'adresse indiquée par le client, sous 24h à 48h dans les grandes villes, et sous 72h dans les autres localités. Les frais de livraison sont offerts à partir de 50 000 FCFA d'achat.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">7. Droit de rétractation</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Conformément à la réglementation en vigueur, le client dispose d'un délai de 30 jours à compter de la réception du produit pour exercer son droit de rétractation, sans avoir à justifier de motifs.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">8. Service client</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Pour toute question ou réclamation, le client peut contacter le service client par email à contact@girlys-accessory.com ou par téléphone au +229 01 51 11 06 20 .
                    </p>
                </div>
                
                <div class="text-muted small mt-5">
                    <p>Dernière mise à jour : {{ now()->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection