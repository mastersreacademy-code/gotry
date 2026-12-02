<?php

// View caching alone writes compiled PHP without checking its syntax.
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$compiler = $app->make('blade.compiler');
$count = 0;
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('views'))) as $file) {
    if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
        continue;
    }
    try {
        PhpToken::tokenize($compiler->compileString(file_get_contents($file->getPathname())), TOKEN_PARSE);
    } catch (Throwable $error) {
        fwrite(STDERR, $file->getPathname().': '.$error->getMessage().PHP_EOL);
        exit(1);
    }
    $count++;
}
echo "Blade syntax verified for {$count} views.".PHP_EOL;
