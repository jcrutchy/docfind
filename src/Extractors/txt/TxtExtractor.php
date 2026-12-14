<?php
declare(strict_types=1);
namespace DocFind\Extractors\txt;
use DocFind\DocumentSection;

final class TxtExtractor {
    public function __construct(private int $chunkSize=2500) {}
    public function extract(string $file): ExtractionResult {
        if (!is_file($file)) {
            throw new RuntimeException('File not found: '.$file);
        }
        $text=file_get_contents($file);
        if ($text===false) {
            throw new RuntimeException('Unable to read file');
        }
        $chunks=TextChunker::chunk($text,$this->chunkSize);
        $sections=[];
        foreach($chunks as $i=>$chunk) {
            $sections[] = new DocumentSection('Section '.($i+1),$i+1,$chunk);
        }
        return new ExtractionResult($sections);
    }
}
