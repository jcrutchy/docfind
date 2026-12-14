<?php
require_once __DIR__.'/../src/XlsxExtractor.php';
try {
 (new XlsxExtractor())->extract('missing.xlsx');
 echo 'FAIL';
} catch (RuntimeException $e) {
 echo 'PASS';
}
