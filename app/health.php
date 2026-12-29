<?php
require __DIR__ . '/lib.php';
db()->query('SELECT 1 FROM leave_requests LIMIT 1');
echo 'OK';
