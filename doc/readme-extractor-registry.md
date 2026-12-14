# extractor-registry-v1

Registers extractors by file extension and resolves the correct extractor for a file.

Example:

$registry->register('txt', $txtExtractor);
$extractor = $registry->getForFile('manual.txt');
