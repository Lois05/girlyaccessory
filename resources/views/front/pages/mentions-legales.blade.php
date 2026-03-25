@extends('front.layouts.front')

@section('title', 'Mentions légales - Girly\'s Accessory')

@section('content')
<!-- En-tête -->
<div class="category-header" style="background: linear-gradient(135deg, #fff5f5 0%, #ffe9e9 100%);">
    <div class="container text-center">
        <h1 class="category-title">
            Mentions <span>légales</span>
        </h1>
        <p class="category-description">
            Informations légales concernant le site Girly's Accessory
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg p-5" style="border-radius: 30px;" data-aos="fade-up">
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">Éditeur du site</h3>
                    <p class="text-muted mb-1"><strong>Raison sociale :</strong> Girly's Accessory SARL</p>
                    <p class="text-muted mb-1"><strong>Siège social :</strong> Cotonou, Bénin</p>
                    <p class="text-muted mb-1"><strong>RCCM :</strong> BJ-ABJ-2020-B12-34567</p>
                    <p class="text-muted mb-1"><strong>Email :</strong> contact@girlys-accessory.com</p>
                    <p class="text-muted"><strong>Téléphone :</strong> +229 01 51 11 06 20</p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">Directeur de publication</h3>
                    <p class="text-muted">Madame [Nom du responsable]</p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">Hébergement</h3>
                    <p class="text-muted mb-1"><strong>Hébergeur :</strong> OVH SAS</p>
                    <p class="text-muted mb-1"><strong>Adresse :</strong> 2 rue Kellermann, 59100 Roubaix, France</p>
                    <p class="text-muted"><strong>Site web :</strong> www.ovh.com</p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">Propriété intellectuelle</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        L'ensemble du contenu du site (textes, images, logos, vidéos) est protégé par le droit d'auteur. Toute reproduction ou représentation, totale ou partielle, sans autorisation préalable est interdite.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">Protection des données</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Les informations recueillies font l'objet d'un traitement informatique destiné à la gestion des commandes et à la relation client. Conformément à la loi Informatique et Libertés, vous disposez d'un droit d'accès, de rectification et de suppression des données vous concernant.
                    </p>
                </div>
                
                <div class="mb-5">
                    <h3 class="mb-3" style="color: var(--rose);">Cookies</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        Le site utilise des cookies pour améliorer l'expérience utilisateur. En poursuivant votre navigation, vous acceptez l'utilisation de ces cookies.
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