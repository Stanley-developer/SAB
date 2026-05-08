<?php
require_once __DIR__ . '/init.php';

SessionManager::destroy();
header('Location: index.html');
exit;