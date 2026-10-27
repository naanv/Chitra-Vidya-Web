<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create a valid fake image file without requiring the GD extension.
     */
    protected function fakeImage(string $name = 'test.png'): UploadedFile
    {
        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $png1x1);
    }

    /**
     * Create a valid fake PDF file with real %PDF- magic bytes and page structure.
     */
    protected function fakePdf(string $name = 'majalah.pdf', int $pages = 3): UploadedFile
    {
        $pdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count {$pages}/Kids[";
        for ($i = 1; $i <= $pages; $i++) {
            $pdfContent .= ($i + 2).' 0 R ';
        }
        $pdfContent .= "]>>endobj\n";
        for ($i = 1; $i <= $pages; $i++) {
            $objNum = $i + 2;
            $pdfContent .= "{$objNum} 0 obj<</Type/Page/Parent 2 0 R>>endobj\n";
        }
        $pdfContent .= "xref\n0 1\n0000000000 65535 f \ntrailer<</Size ".($pages + 3)."/Root 1 0 R>>\nstartxref\n999\n%%EOF\n";

        return UploadedFile::fake()->createWithContent($name, $pdfContent);
    }
}
