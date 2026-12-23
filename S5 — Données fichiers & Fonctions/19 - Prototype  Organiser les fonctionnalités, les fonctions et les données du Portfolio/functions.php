<?php

function get_projects() {
    $file = __DIR__ . '/data/projects.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $projects = json_decode($json, true);

    if (is_array($projects)) {
        return $projects;
    }

    return [];
}
