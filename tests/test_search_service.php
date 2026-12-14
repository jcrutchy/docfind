<?php
require_once __DIR__.'/../src/SearchService.php';
class FakeRepo {
    public function search(string $q,int $l): array {
        return [[
            'filename'=>'manual.txt',
            'location'=>'Section 1',
            'snippet'=>'pressure valve test',
            'rank'=>1.0
        ]];
    }
}
$r=(new SearchService(new FakeRepo()))->search('pressure');
echo ($r->totalResults===1)?'PASS':'FAIL';
