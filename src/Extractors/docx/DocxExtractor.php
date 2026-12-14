<?php
declare(strict_types=1);
namespace DocFind\Extractors\docx;

final class DocxExtractor {
    public function extract(string $file): DocxExtractionResult {
        if (!is_file($file)) {
            throw new RuntimeException('File not found: '.$file);
        }

        $zip = new ZipArchive();
        if ($zip->open($file) !== true) {
            throw new RuntimeException('Invalid DOCX file');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            throw new RuntimeException('Missing word/document.xml');
        }

        $dom = new DOMDocument();
        $dom->loadXML($xml);

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w','http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $sections = [];
        $index = 1;

        foreach ($xpath->query('//w:p') as $paragraph) {
            $parts = [];
            foreach ($xpath->query('.//w:t', $paragraph) as $textNode) {
                $parts[] = $textNode->textContent;
            }

            $text = trim(implode('', $parts));
            if ($text === '') {
                continue;
            }

            $sections[] = new DocxSection(
                'Paragraph '.$index,
                $index,
                $text
            );
            $index++;
        }

        return new DocxExtractionResult($sections);
    }
}
