<?php
declare(strict_types=1);
namespace DocFind;
final class SearchService {
    public function __construct(private object $repository) {}
    public function search(string $query,int $limit=25): SearchResponse {
        $rows=$this->repository->search($query,$limit);
        $results=[];
        foreach($rows as $row){
            $results[]=new SearchResult(
                $row['filename'] ?? $row['path'] ?? 'unknown',
                $row['location'] ?? '',
                $row['snippet'] ?? '',
                (float)($row['rank'] ?? 0)
            );
        }
        return new SearchResponse($results,count($results));
    }
}
