<?php

function get_projects() {
    $file = __DIR__ . '/data/projects.json';

    if (!file_exists($file)) {
        return [];
    }

    $projects = json_decode(file_get_contents($file), true);

    if (is_array($projects)) {
        return $projects;
    }

    return [];
}
