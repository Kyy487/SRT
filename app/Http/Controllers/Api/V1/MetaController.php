<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\AnnouncementPriority;
use App\Enums\ComplaintCategory;
use App\Enums\Gender;
use App\Enums\LetterType;
use App\Enums\OccupancyStatus;
use App\Enums\Relationship;

class MetaController extends ApiController
{
    public function __invoke()
    {
        return $this->ok([
            'letter_types' => LetterType::options(),
            'complaint_categories' => ComplaintCategory::options(),
            'genders' => Gender::options(),
            'relationships' => Relationship::options(),
            'occupancy_statuses' => OccupancyStatus::options(),
            'announcement_priorities' => AnnouncementPriority::options(),
            'app' => [
                'name' => config('app.name', 'SRT Digital'),
                'rt' => (string) config('srt.rt'),
                'rw' => (string) config('srt.rw'),
                'kelurahan' => (string) config('srt.kelurahan'),
                'kecamatan' => (string) config('srt.kecamatan'),
                'city' => (string) config('srt.city'),
            ],
            'public_api' => [
                'name' => (string) config('srt.public_api.weather_name'),
                'url' => (string) config('srt.public_api.weather_url'),
                'source' => (string) config('srt.public_api.weather_source'),
            ],
            'geo' => [
                'rt_office_lat' => (float) config('srt.geo.rt_office_lat'),
                'rt_office_lng' => (float) config('srt.geo.rt_office_lng'),
            ],
            'sla' => [
                'target_days' => (int) config('srt.sla.target_days', 2),
                'guest_report_hours' => (int) config('srt.sla.guest_report_hours', 24),
            ],
        ]);
    }
}
