<?php

function get_derniers_articles()
{
    return [
        [
            'id' => 1,
            'titre' => 'How to Structure UI Components with Atomic Design',
            'contenu' => 'Learn the basic concepts for creating modular UI components.',
            'image' => 'article-example.png',
            'date_creation' => '2026-02-14',
            'categorie_libelle' => 'Development',
            'categorie_couleur' => 'blue'
        ],
        [
            'id' => 2,
            'titre' => 'Understanding UX Micro-Interactions',
            'contenu' => 'Learn how small interactions can improve the user experience.',
            'image' => 'article-example.png',
            'date_creation' => '2026-02-10',
            'categorie_libelle' => 'UI/UX Design',
            'categorie_couleur' => 'pink'
        ]
    ];
}

function get_categories()
{
    return [
        [
            'id' => 1,
            'libelle' => 'Development'
        ],
        [
            'id' => 2,
            'libelle' => 'UI/UX Design'
        ]
    ];
}