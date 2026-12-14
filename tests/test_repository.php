<?php
$db=new PDO('sqlite::memory:');
$db->exec("CREATE TABLE documents(id INTEGER PRIMARY KEY,path TEXT UNIQUE,filename TEXT,type TEXT,indexed_at INTEGER)");
$db->exec("CREATE TABLE sections(id INTEGER PRIMARY KEY,document_id INTEGER,location TEXT,sort_order INTEGER,content TEXT)");
$db->exec("CREATE VIRTUAL TABLE sections_fts USING fts5(content,section_id UNINDEXED)");
require_once __DIR__.'/../src/Entity/DocumentSection.php';
require_once __DIR__.'/../src/Repository/DocumentRepository.php';
require_once __DIR__.'/../src/Repository/SectionRepository.php';
require_once __DIR__.'/../src/Repository/SearchRepository.php';
$docs=new DocumentRepository($db);
$id=$docs->upsert('a.pdf','a.pdf','pdf');
$sections=new SectionRepository($db);
$sections->replaceSections($id,[new DocumentSection('Page 1',1,'pressure valve test')]);
$search=new SearchRepository($db);
$r=$search->search('pressure');
echo count($r)>0 ? 'PASS' : 'FAIL';
