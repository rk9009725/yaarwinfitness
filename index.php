<?php

require_once __DIR__ . '/inc/BotDetector.php';

$detector = new BotDetector();

$visitor = $detector->detect();

$type = $visitor['type'];

if ($type === 'BOT' || $type === 'SEARCH_CRAWLER' || $type === 'AD_CRAWLER' || $type === 'SUSPICIOUS') {
    include('original.php');
}else{
    include('yaarwin.php');
}