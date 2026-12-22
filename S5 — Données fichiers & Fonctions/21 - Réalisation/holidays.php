<?php
require_once 'functions.php';

$pageTitle = 'Holidays';
$rows = get_data('holidays');

require 'gate-template.php';
