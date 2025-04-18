<?php

require_once __DIR__ . '/../autoload.php';

$config = require __DIR__ . '/../config/config.php';

$bot = new TelegramBot($config);
$input = json_decode(file_get_contents('php://input'), true);
$bot->handleRequest($input);
