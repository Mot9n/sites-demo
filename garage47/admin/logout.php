<?php
require __DIR__ . '/../inc/bootstrap.php';
log_event('info', 'Выход из панели');
session_destroy();
redirect('../index.php');
