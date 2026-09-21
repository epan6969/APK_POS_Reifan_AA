<?php

namespace Tests\Unit;

use App\Services\LaporanPenjualanService;
use PHPUnit\Framework\TestCase;

class LaporanPenjualanServiceTest extends TestCase
{
    public function test_it_builds_transaction_calendar_for_a_month(): void
    {
        $service = new LaporanPenjualanService();

        $calendar = $service->kalenderTransaksi('2026-09');

        $this->assertArrayHasKey('weeks', $calendar);
        $this->assertArrayHasKey('month_label', $calendar);
        $this->assertSame('September 2026', $calendar['month_label']);
        $this->assertCount(5, $calendar['weeks']);
        $this->assertCount(7, $calendar['weeks'][0]);
    }
}
