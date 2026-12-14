<?php
declare(strict_types=1);
namespace DocFind\Extractors\pdf;

final class PdfExtractor {
    public function extract(string $file): PdfExtractionResult {
        if (!is_file($file)) {
            throw new RuntimeException('File not found: '.$file);
        }

        $pages = $this->getPageCount($file);
        $result = [];

        for ($page=1; $page<=$pages; $page++) {
            $cmd = sprintf(
                'pdftotext -f %d -l %d %s - 2>/dev/null',
                $page,
                $page,
                escapeshellarg($file)
            );

            $text = shell_exec($cmd);
            if ($text === null) {
                $text = '';
            }

            $result[] = new PdfPage($page, trim($text));
        }

        return new PdfExtractionResult($result);
    }

    private function getPageCount(string $file): int {
        $output = shell_exec('pdfinfo '.escapeshellarg($file).' 2>/dev/null');

        if (!$output) {
            throw new RuntimeException('Unable to read PDF metadata');
        }

        if (preg_match('/Pages:\s+(\d+)/', $output, $m)) {
            return (int)$m[1];
        }

        throw new RuntimeException('Unable to determine page count');
    }
}
