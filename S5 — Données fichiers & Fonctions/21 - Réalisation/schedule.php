<?php
require_once 'functions.php';

$pageTitle = 'Schedule';
$rows = get_data('schedule');
$groups = get_data('groups');

require 'gate-template.php';
