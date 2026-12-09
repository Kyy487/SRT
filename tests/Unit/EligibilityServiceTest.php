<?php

namespace Tests\Unit;

use App\Enums\Relationship;
use App\Services\EligibilityService;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class EligibilityServiceTest extends TestCase
{
    public function test_adult_is_eligible_regardless_of_relationship(): void
    {
        $service = new EligibilityService;

        $this->assertTrue($service->isEligible(CarbonImmutable::now()->subYears(20), Relationship::Anak));
    }

    public function test_minor_is_not_eligible_unless_married(): void
    {
        $service = new EligibilityService;

        $this->assertFalse($service->isEligible(CarbonImmutable::now()->subYears(10), Relationship::Anak));
        $this->assertTrue($service->isEligible(CarbonImmutable::now()->subYears(10), Relationship::Istri));
        $this->assertTrue($service->isEligible(CarbonImmutable::now()->subYears(10), Relationship::KepalaKeluarga));
    }
}
