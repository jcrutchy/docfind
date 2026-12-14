<?php
require_once __DIR__.'/../src/PdfExtractor.php';
try {
    (new PdfExtractor())->extract('missing.pdf');
    echo 'FAIL';
} catch (RuntimeException $e) {
    echo 'PASS';
}
