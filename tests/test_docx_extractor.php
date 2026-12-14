<?php
require_once __DIR__.'/../src/DocxExtractor.php';

try {
    (new DocxExtractor())->extract('missing.docx');
    echo 'FAIL';
} catch (RuntimeException $e) {
    echo 'PASS';
}
