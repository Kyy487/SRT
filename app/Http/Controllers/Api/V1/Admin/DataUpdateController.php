<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\ChangeType;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\DataUpdateRequest;
use Illuminate\Support\Facades\Gate;

class DataUpdateController extends ApiController
{
    public function document(DataUpdateRequest $perubahan)
    {
        Gate::authorize('manage', DataUpdateRequest::class);
        abort_if($perubahan->change_type === ChangeType::Verifikasi, 404);
        Gate::authorize('view', $perubahan);
        abort_unless($perubahan->supporting_doc_path, 404);

        return $this->fileResponse($perubahan->supporting_doc_path);
    }
}
