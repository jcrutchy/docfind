<?php
declare(strict_types=1);
namespace DocFind\Extractors\xlsx;

final class XlsxExtractor {
    public function extract(string $file): XlsxExtractionResult {
        if (!is_file($file)) {
            throw new RuntimeException('File not found: '.$file);
        }

        $zip = new ZipArchive();
        if ($zip->open($file) !== true) {
            throw new RuntimeException('Invalid XLSX file');
        }

        $sharedStrings = [];
        $sst = $zip->getFromName('xl/sharedStrings.xml');
        if ($sst !== false) {
            $xml = simplexml_load_string($sst);
            if ($xml) {
                foreach ($xml->si as $si) {
                    $sharedStrings[] = trim((string)$si->t);
                }
            }
        }

        $workbook = $zip->getFromName('xl/workbook.xml');
        if ($workbook === false) {
            throw new RuntimeException('Missing workbook.xml');
        }

        $wb = simplexml_load_string($workbook);
        $wb->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');

        $sections=[];
        $i=1;
        foreach ($wb->xpath('//x:sheet') as $sheet) {
            $name=(string)$sheet['name'];
            $sheetXml=$zip->getFromName('xl/worksheets/sheet'.$i.'.xml');
            if ($sheetXml===false) { $i++; continue; }

            $sx=simplexml_load_string($sheetXml);
            $sx->registerXPathNamespace('x','http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $lines=[];
            foreach ($sx->xpath('//x:c') as $cell) {
                $value=(string)$cell->v;
                if ((string)$cell['t']==='s' && isset($sharedStrings[(int)$value])) {
                    $value=$sharedStrings[(int)$value];
                }
                if ($value!=='') $lines[]=$value;
            }

            $sections[] = new WorksheetSection(
                'Worksheet: '.$name,
                $i,
                implode("
",$lines)
            );
            $i++;
        }
        $zip->close();
        return new XlsxExtractionResult($sections);
    }
}
