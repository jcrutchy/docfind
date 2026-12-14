<?php
declare(strict_types=1);
namespace DocFind;

use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use FilesystemIterator;

final class FileDiscovery {
    public function find(string $root,array $extensions): array {
        $results=[];
        $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root,FilesystemIterator::SKIP_DOTS));
        foreach($it as $file){
            if(!$file->isFile()) continue;
            if(in_array(strtolower($file->getExtension()),$extensions,true)){
                $results[]=$file->getPathname();
            }
        }
        sort($results);
        return $results;
    }
}
