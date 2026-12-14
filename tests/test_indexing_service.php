<?php
require_once __DIR__.'/../src/IndexingResult.php';
require_once __DIR__.'/../src/IndexingService.php';
class FakeDiscovery {
    public function find(string $d,array $e): array {
        return [$d.'/a.txt',$d.'/b.txt'];
    }
}
class FakeIndexer {
    public int $count=0;
    public function indexFile(string $file): void { $this->count++; }
}
$service=new IndexingService(new FakeDiscovery(), new FakeIndexer());
$result=$service->indexDirectory(__DIR__.'/documents');
echo ($result->filesDiscovered===2 && $result->filesIndexed===2)?'PASS':'FAIL';
