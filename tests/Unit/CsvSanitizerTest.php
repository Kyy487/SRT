<?php

namespace Tests\Unit;

use App\Support\CsvSanitizer;
use PHPUnit\Framework\TestCase;

class CsvSanitizerTest extends TestCase
{
    public function test_it_prefixes_formula_trigger_characters(): void
    {
        $this->assertSame("'=SUM(A1:A2)", CsvSanitizer::escape('=SUM(A1:A2)'));
        $this->assertSame("'+cmd|' /C calc'!A0", CsvSanitizer::escape("+cmd|' /C calc'!A0"));
        $this->assertSame("'-1+1", CsvSanitizer::escape('-1+1'));
        $this->assertSame("'@SUM(1+1)", CsvSanitizer::escape('@SUM(1+1)'));
        $this->assertSame("'\tformula", CsvSanitizer::escape("\tformula"));
        $this->assertSame("'\rformula", CsvSanitizer::escape("\rformula"));
    }

    public function test_it_leaves_safe_values_unchanged(): void
    {
        $this->assertSame('Budi Santoso', CsvSanitizer::escape('Budi Santoso'));
        $this->assertSame('************1234', CsvSanitizer::escape('************1234'));
        $this->assertSame('', CsvSanitizer::escape(''));
        $this->assertSame(50000, CsvSanitizer::escape(50000));
        $this->assertNull(CsvSanitizer::escape(null));

        $this->assertSame(
            ["'=1+1", 'Aman', 100],
            CsvSanitizer::escapeRow(['=1+1', 'Aman', 100]),
        );
    }
}
