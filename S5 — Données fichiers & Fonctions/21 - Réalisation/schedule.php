<?php
require_once 'functions.php';

$pageTitle = 'Schedule';
$rows = get_data('schedule');

require 'gate-template.php';
