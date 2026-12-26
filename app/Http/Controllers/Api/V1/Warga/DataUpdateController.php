<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Enums\ChangeType;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\DataUpdateRequest;

class DataUpdateController extends ApiController
{
    public function document(DataUpdateRequest $perubahan)
    {
        abort_if($perubahan->change_type === ChangeType::Verifikasi, 404);
        $this->authorize('view', $perubahan);
        abort_unless($perubahan->supporting_doc_path, 404);

        return $this->fileResponse($perubahan->supporting_doc_path);
    }
}
