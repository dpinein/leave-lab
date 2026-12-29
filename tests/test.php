<?php
$dir = is_dir('/var/www/html') && file_exists('/var/www/html/lib.php') ? '/var/www/html' : __DIR__ . '/../app';
require "$dir/lib.php";

$cases = [
    'valid request'    => [['A. Officer', '2027-02-01', '2027-02-05'], 0],
    'blank name'       => [['', '2027-02-01', '2027-02-05'], 1],
    'end before start' => [['A. Officer', '2027-02-05', '2027-02-01'], 1],
    'impossible date'  => [['A. Officer', '2027-02-30', '2027-03-01'], 1],
];
$failed = 0;
foreach ($cases as $name => [$input, $expected]) {
    $ok = count(validate_leave(...$input)) === $expected;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
    $failed += $ok ? 0 : 1;
}
exit($failed ? 1 : 0);
