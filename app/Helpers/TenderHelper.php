<?php

namespace App\Helpers;

use App\Models\Tender;
use Illuminate\Support\Str;
use DOMDocument;
use DOMXPath;

class TenderHelper
{
    protected $tender;
    /**
     * Create a new class instance.
     */
    public function __construct(Tender $tender)
    {
        $this->tender = $tender;
    }

    public function getNamaPaket()
    {
        return $this->tender->nama_paket . "\n" .
            'Kode Tender - ' . $this->tender->tender_id . "\n" .
            'HPS - ' . $this->tender->hps . "\n" .
            'Nama LPSE - ' . $this->tender->nama_lpse . "\n";
    }

    public static function nominal(string $data)
    {
        if(Str::endsWith($data, 'Jt')){
            $data = Str::replace(' Jt', '', $data);
            $data = (float) Str::replace(',','.',$data) * 1000000;
            return $data;
        }elseif(Str::endsWith($data, 'M')){
            $data = Str::replace(' M', '', $data);
            $data = (float) Str::replace(',','.',$data) * 1000000000;
            return $data;
        }elseif(Str::endsWith($data, 'T')){
            $data = Str::replace(' T', '', $data);
            $data = (float) Str::replace(',','.',$data) * 1000000000000;
            return $data;
        }else{
            $data = Str::replace('Rp. ', '', $data);
            $data = Str::replace(',00','',$data);
            $data = (float) Str::replace('.','',$data);
            return $data;
        }
    }

    public static function extractTableValues(string $html): array
    {
        $document = new DOMDocument();
        $previousValue = libxml_use_internal_errors(true);

        $document->loadHTML(
            '<?xml encoding="UTF-8">' . $html,
            LIBXML_NOERROR | LIBXML_NOWARNING
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousValue);

        $xpath = new DOMXPath($document);
        $tables = $xpath->query('//table');
        $result = [];

        foreach ($tables as $tableIndex => $table) {
            $rows = $xpath->query('./tr | ./thead/tr | ./tbody/tr | ./tfoot/tr', $table);
            $tableRows = [];

            foreach ($rows as $row) {
                $cells = $xpath->query('./th | ./td', $row);
                $tableCells = [];

                foreach ($cells as $cell) {
                    $tableCells[] = static::getCellText($cell);
                }

                $tableRows[] = $tableCells;
            }

            $result[] = [
                'table' => $tableIndex + 1,
                'rows' => $tableRows,
            ];
        }

        return $result;
    }

    protected static function getCellText(\DOMNode $cell): string
    {
        $clone = $cell->cloneNode(true);
        $xpath = new DOMXPath($clone->ownerDocument);

        foreach ($xpath->query('.//table', $clone) as $nestedTable) {
            $nestedTable->parentNode?->removeChild($nestedTable);
        }

        foreach ($xpath->query('.//script | .//style', $clone) as $node) {
            $node->parentNode?->removeChild($node);
        }

        return static::normalizeText($clone->textContent);
    }

    protected static function normalizeText(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }


}
