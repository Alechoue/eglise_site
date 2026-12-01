<?php

return [
    'name' => "Église Communautaire Lumière d'Espérance (nom fictif)",
    'short_name' => "Lumière d'Espérance",
    'tagline' => 'Une communauté ouverte à tous, au cœur de la ville.',
    'address' => "12 rue de l'Espérance (adresse fictive)",
    'city' => 'Ville-Exemple',
    'phone' => '+00 00 00 00 00',
    'email' => 'contact@exemple.org',
    'schedules' => [
        ['label' => 'Culte du dimanche', 'day' => 'Dimanche', 'time' => '9h00 – 11h30'],
        ['label' => 'Étude biblique', 'day' => 'Mercredi', 'time' => '18h30 – 20h00'],
        ['label' => 'Réunion de prière', 'day' => 'Vendredi', 'time' => '18h00 – 19h00'],
    ],
    'socials' => ['facebook' => null, 'youtube' => null],
    'donation_url' => 'https://exemple.org/don',
    'map_url' => null,
    'logo_path' => null,
    'favicon_path' => null,
    'content' => [
        'home' => [
            'hero_title' => 'Bienvenue chez nous',
            'introduction' => [
                'title' => 'Une communauté à découvrir',
                'description' => 'Que vous souhaitiez nous rendre visite, participer à une rencontre ou simplement poser une question, vous êtes les bienvenus.',
            ],
            'highlights' => [
                [
                    'title' => 'Nous rejoindre',
                    'description' => 'Retrouvez notre adresse et les informations pratiques pour venir nous rencontrer.',
                    'link_text' => 'Préparer ma visite',
                ],
                [
                    'title' => 'Nos rencontres',
                    'description' => 'Découvrez les horaires de nos cultes et de nos temps de partage.',
                    'link_text' => 'Voir les horaires',
                ],
                [
                    'title' => 'Nous contacter',
                    'description' => 'Vous avez une question ? Écrivez-nous, nous serons heureux de vous répondre.',
                    'link_text' => 'Écrire un message',
                ],
            ],
            'actions' => [
                'visit' => 'Découvrir nos horaires',
                'donate' => 'Soutenir notre communauté',
            ],
            'schedules' => [
                'title' => 'Nos rendez-vous réguliers',
                'description' => 'Nous nous retrouvons chaque semaine pour partager, prier et grandir ensemble.',
            ],
            'events' => [
                'title' => 'Événements à venir',
                'description' => 'Retrouvez-nous lors de nos prochains rendez-vous.',
                'link_text' => 'Tous les événements',
            ],
            'announcements' => [
                'title' => 'Dernières annonces',
                'description' => 'Les nouvelles de notre communauté.',
                'link_text' => 'Toutes les annonces',
            ],
        ],
        'about' => [
            'title' => 'À propos de notre communauté',
            'description' => 'Une communauté locale où chacun peut trouver sa place.',
            'paragraphs' => [
                "Notre communauté a été fondée il y a vingt ans par quelques familles du quartier, avec le désir de se retrouver et de s'entraider.",
                'Au fil des années, des personnes de tous horizons nous ont rejoints. Nous continuons à créer des occasions de rencontre, de partage et de soutien.',
                "Aujourd'hui, nous souhaitons rester un lieu ouvert, chaleureux et engagé dans la vie de notre quartier.",
            ],
            'vision' => [
                'title' => 'Notre vision',
                'values' => [
                    ['title' => 'Accueil', 'description' => 'Recevoir chaque personne avec attention et bienveillance.'],
                    ['title' => 'Prière', 'description' => 'Prendre le temps de se rassembler et de nourrir notre vie spirituelle.'],
                    ['title' => 'Service', 'description' => 'Agir ensemble et contribuer à la vie de notre quartier.'],
                ],
            ],
        ],
    ],
];
