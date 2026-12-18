<?php
// Dùng: php public-mode.php on|off
// on: thiết lập an toàn khi mở web ra Internet. off: trở lại thiết lập chạy trên máy.
$mode = $argv[1] ?? '';
$file = __DIR__.'/cvstudio/.env';

if (! in_array($mode, ['on', 'off'], true) || ! is_file($file)) {
    fwrite(STDERR, "Dung: php public-mode.php on|off (can chay CHAY.bat truoc)\n");
    exit(1);
}

$on = $mode === 'on';
$set = [
    'APP_DEBUG' => $on ? 'false' : 'true',
    'FORCE_HTTPS' => $on ? 'true' : 'false',
    'SESSION_SECURE_COOKIE' => $on ? 'true' : 'false',
];

$env = file_get_contents($file);
foreach ($set as $key => $value) {
    $env = preg_match("/^$key=.*/m", $env)
        ? preg_replace("/^$key=.*/m", "$key=$value", $env)
        : rtrim($env)."\n$key=$value\n";
}
file_put_contents($file, $env);
