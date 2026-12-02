<?php

namespace Tests\Feature;

use PhpToken;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class BladeSyntaxTest extends TestCase
{
    public function test_all_blade_views_compile_to_valid_php(): void
    {
        $compiler = app('blade.compiler');
        $count = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('views'))) as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            try {
                PhpToken::tokenize($compiler->compileString(file_get_contents($file->getPathname())), TOKEN_PARSE);
            } catch (\Throwable $error) {
                $this->fail($file->getPathname().': '.$error->getMessage());
            }
            $count++;
        }
        $this->assertGreaterThan(0, $count);
    }
}
