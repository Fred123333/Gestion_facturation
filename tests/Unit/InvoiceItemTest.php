<?php

namespace Tests\Unit;

use App\Models\InvoiceItem;
use PHPUnit\Framework\TestCase;

class InvoiceItemTest extends TestCase
{
    public function test_calcul_d_une_ligne_avec_tva_et_remise(): void
    {
        // 2 × 100 000 = 200 000 ; remise 10 % => 180 000 HT ; TVA 19,25 % => 34 650 ; TTC 214 650
        $amounts = InvoiceItem::compute(2, 100000, 19.25, 10);

        $this->assertEquals(180000, $amounts['line_subtotal']);
        $this->assertEquals(214650, $amounts['line_total']);
    }
}
