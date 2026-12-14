<?php
declare(strict_types=1);
namespace DocFind\Extractors\txt;
final class TextChunker {
    public static function chunk(string $text,int $chunkSize=2500): array {
        if ($text === '') return [];
        $parts=[];
        $offset=0;
        while($offset < strlen($text)) {
            $parts[] = substr($text,$offset,$chunkSize);
            $offset += $chunkSize;
        }
        return $parts;
    }
}
