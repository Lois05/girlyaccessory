<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ArticleBlog;
use Illuminate\Support\Str;

class ArticleBlogSeeder extends Seeder
{
    public function run()
    {
        $articles = [
            [
                'titre' => 'Les tendances automne-hiver 2024',
                'slug' => 'les-tendances-automne-hiver-2024',
                'contenu' => "L'automne-hiver 2024 s'annonce riche en couleurs et en matières. Découvrez les pièces incontournables de la saison : du rose poudré, du violet profond, des matières douillettes comme la laine bouillie et le velours. On vous guide pour adopter ces tendances avec style.",
                'extrait' => 'Les couleurs et matières qui feront sensation cette saison.',
                'image' => null, // Vous pourrez ajouter des images plus tard
                'est_publie' => true,
                'created_at' => now()->subDays(12),
            ],
            [
                'titre' => 'Comment accessoiriser une tenue basique',
                'slug' => 'comment-accessoiriser-une-tenue-basique',
                'contenu' => "Une tenue simple (jean, t-shirt blanc) peut devenir sophistiquée grâce aux accessoires. Ceinture, sac, bijoux, foulard… apprenez à choisir les bonnes pièces pour sublimer votre look sans effort.",
                'extrait' => 'Astuces pour sublimer vos tenues avec les bons accessoires.',
                'image' => null,
                'est_publie' => true,
                'created_at' => now()->subDays(10),
            ],
            [
                'titre' => 'Routine beauté : 5 étapes pour une peau éclatante',
                'slug' => 'routine-beaute-5-etapes',
                'contenu' => "Une peau radieuse n'est pas un luxe. Découvrez notre routine simple en 5 étapes : nettoyage doux, exfoliation, masque hydratant, sérum et crème. Des conseils pour tous les types de peau.",
                'extrait' => 'Les gestes simples pour une peau lumineuse.',
                'image' => null,
                'est_publie' => true,
                'created_at' => now()->subDays(8),
            ],
            [
                'titre' => 'Les couleurs tendance du printemps 2024',
                'slug' => 'couleurs-tendances-printemps-2024',
                'contenu' => "Du rose bonbon au vert menthe, en passant par le bleu ciel et le jaune mimosa, découvrez les couleurs qui illumineront votre garde-robe ce printemps. Nos conseils pour les associer et les porter au quotidien.",
                'extrait' => 'Les nuances à adopter cette saison.',
                'image' => null,
                'est_publie' => true,
                'created_at' => now()->subDays(5),
            ],
            [
                'titre' => 'Comment choisir le sac parfait pour chaque occasion',
                'slug' => 'choisir-sac-parfait',
                'contenu' => "Du cabas du quotidien au minaudière de soirée, le choix du sac est crucial. Taille, matière, couleur, bandoulière… on vous aide à trouver le compagnon idéal pour toutes vos sorties.",
                'extrait' => 'Le guide pour trouver le sac de vos rêves.',
                'image' => null,
                'est_publie' => true,
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($articles as $data) {
            ArticleBlog::create($data);
        }

        $this->command->info('✅ 5 articles de blog ont été créés !');
    }
}
