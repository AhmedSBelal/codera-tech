#!/usr/bin/env php
<?php

$projectPath = __DIR__;

// التحقق من أن الـ terminals مش شغالة بالفعل
$running = shell_exec("pgrep -f 'php artisan'");
if ($running) {
    echo "⚠️  Warning: Some artisan processes are already running.\n";
    echo "   Kill them first with: ./kill-dev.php\n\n";
}

$commands = [
    ['title' => '🟢 Server', 'cmd' => 'php artisan serve --port=8000'],
    ['title' => '🔵 Schedule', 'cmd' => 'php artisan schedule:work'],
    ['title' => '🟡 Queue', 'cmd' => 'php artisan queue:work --verbose'],
    ['title' => '🟣 Restore Queue', 'cmd' => 'php artisan queue:work restore --queue=restores --verbose'],
];

echo "🚀 Opening development terminals...\n\n";

foreach ($commands as $item) {
    $terminalCmd = sprintf(
        'gnome-terminal --title="%s" -- bash -c "cd %s && %s; exec bash" > /dev/null 2>&1 &',
        $item['title'],
        escapeshellarg($projectPath),
        $item['cmd']
    );
    
    exec($terminalCmd);
    echo "✅ {$item['title']} terminal opened\n";
}

echo "\n💡 Tip: Run ./kill-dev.php to close all terminals.\n";