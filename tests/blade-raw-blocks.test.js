import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync, readdirSync} from 'node:fs';
import {join} from 'node:path';

// Blade's storePhpBlocks preprocessor takes the first @php through @endphp,
// including an inline @php(...) that accidentally precedes a block.
function rawBlocks(source) {
    return [...source.matchAll(/(?<!@)@php([\s\S]*?)@endphp/g)].map(match => match[1]);
}
function files(dir) {
    return readdirSync(dir, {withFileTypes: true}).flatMap(entry =>
        entry.isDirectory() ? files(join(dir, entry.name)) : [join(dir, entry.name)]);
}

test('recognises the inline-before-block Blade parse failure from the preview log', () => {
    const broken = '@php($photo = "photo.webp")\n@if($photo)<img>@endif\n@php\n$groups = [];\n@endphp';
    assert.match(rawBlocks(broken)[0], /@if/);
    const fixed = '@php\n$photo = "photo.webp";\n@endphp\n@if($photo)<img>@endif\n@php\n$groups = [];\n@endphp';
    assert.equal(rawBlocks(fixed).some(block => /@(if|endif|php)\b/.test(block)), false);
});

test('application PHP blocks never swallow intervening Blade directives', () => {
    for (const file of files(new URL('../resources/views', import.meta.url).pathname).filter(path => path.endsWith('.blade.php'))) {
        for (const block of rawBlocks(readFileSync(file, 'utf8'))) {
            assert.doesNotMatch(block, /@(if|else|endif|foreach|endforeach|include|php)\b/, file);
        }
    }
});
