<?php
$db=new PDO('sqlite::memory:');
$db->exec("CREATE TABLE documents(id INTEGER PRIMARY KEY,path TEXT UNIQUE,filename TEXT,type TEXT,indexed_at INTEGER)");
$db->exec("CREATE TABLE sections(id INTEGER PRIMARY KEY,document_id INTEGER,location TEXT,sort_order INTEGER,content TEXT)");
$db->exec("CREATE VIRTUAL TABLE sections_fts USING fts5(content,section_id UNINDEXED)");

require_once __DIR__.'/../../txt-extractor-v1/src/TxtExtractor.php';
require_once __DIR__.'/../../repository-v1/src/Entity/DocumentSection.php';
require_once __DIR__.'/../../repository-v1/src/Repository/DocumentRepository.php';
require_once __DIR__.'/../../repository-v1/src/Repository/SectionRepository.php';
require_once __DIR__.'/../../repository-v1/src/Repository/SearchRepository.php';
require_once __DIR__.'/../src/DocumentIndexer.php';

$indexer=new DocumentIndexer(new TxtExtractor(),new DocumentRepository($db),new SectionRepository($db));
$indexer->indexFile(__DIR__.'/sample.txt');
$r=(new SearchRepository($db))->search('pressure');
echo count($r)>0 ? 'PASS' : 'FAIL';
