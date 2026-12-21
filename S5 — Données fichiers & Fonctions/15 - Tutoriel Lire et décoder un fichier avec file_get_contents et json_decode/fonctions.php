<?php

function get_derniers_articles()
{
    $file = __DIR__ . '/data/articles.json';

    if (!file_exists($file)) {
        return [];
    }

    $jsonContent = file_get_contents($file);
    $articles = json_decode($jsonContent, true);

    return is_array($articles) ? $articles : [];
} 

function get_categories()
{
    $file = __DIR__ . '/data/categories.json';

    if (!file_exists($file)) {
        return [];
    }

    $jsonContent = file_get_contents($file);
    $categories = json_decode($jsonContent, true);

    return is_array($categories) ? $categories : [];
}