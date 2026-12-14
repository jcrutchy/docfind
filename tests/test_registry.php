<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/ExtractorRegistry.php';

class DummyExtractor {}

$registry = new ExtractorRegistry();
$registry->register('txt', new DummyExtractor());
$registry->register('pdf', new DummyExtractor());

assert($registry->has('txt'));
assert($registry->has('pdf'));
assert(!$registry->has('docx'));
assert($registry->getByExtension('txt') instanceof DummyExtractor);
assert($registry->getForFile('manual.pdf') instanceof DummyExtractor);
assert($registry->supportedExtensions() === ['pdf', 'txt']);

try {
    $registry->getByExtension('docx');
    echo "FAIL\n";
} catch (RuntimeException) {
    echo "PASS\n";
}
