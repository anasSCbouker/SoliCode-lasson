<?php

function get_features() {
    $file = __DIR__ . '/data/features.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $features = json_decode($json, true);

    if (is_array($features)) {
        return $features;
    }

    return [];
}

function get_schedule() {
    $file = __DIR__ . '/data/schedule.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $schedule = json_decode($json, true);

    if (is_array($schedule)) {
        return $schedule;
    }

    return [];
}

function get_holidays() {
    $file = __DIR__ . '/data/holidays.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $holidays = json_decode($json, true);

    if (is_array($holidays)) {
        return $holidays;
    }

    return [];
}

function get_faqs() {
    $file = __DIR__ . '/data/faq.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $faqs = json_decode($json, true);

    if (is_array($faqs)) {
        return $faqs;
    }

    return [];
}

function get_guide() {
    $file = __DIR__ . '/data/guide.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);
    $guide = json_decode($json, true);

    if (is_array($guide)) {
        return $guide;
    }

    return [];
}
