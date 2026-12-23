<?php

function get_data($name) {
    $file = __DIR__ . '/data/' . $name . '.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $records = json_decode($json, true);

    if (is_array($records)) {
        return $records;
    }

    return [];
}