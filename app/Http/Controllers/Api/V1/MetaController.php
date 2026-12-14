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
        ]);
    }
}
