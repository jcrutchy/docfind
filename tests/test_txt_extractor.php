<?php
require_once __DIR__.'/../src/TxtExtractor.php';
$e=new TxtExtractor();
$r=$e->extract(__DIR__.'/test_extract.txt');
echo count($r->sections)>0 ? 'PASS' : 'FAIL';
