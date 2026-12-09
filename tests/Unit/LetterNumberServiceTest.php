<?php

namespace Tests\Unit;

use App\Enums\LetterType;
use App\Services\LetterNumberService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterNumberServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_sequential_roman_month_numbers(): void
    {
        $service = app(LetterNumberService::class);
        $at = CarbonImmutable::create(2026, 12, 5);

        $first = $service->next(LetterType::Domisili, $at);
        $second = $service->next(LetterType::Skck, $at);

        $this->assertSame('001/RT01-RW10/XII/2026', $first);
        $this->assertSame('002/RT01-RW10/XII/2026', $second);
    }
}
