<?php

namespace App\Http\Controllers\Warga;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDataUpdateRequest;
use App\Models\DataUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataUpdateRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = $request->user()->dataUpdateRequests()
            ->where('change_type', '!=', ChangeType::Verifikasi)
            ->latest()
            ->paginate(15);

        return view('warga.perubahan.index', compact('requests'));
    }

    public function create(Request $request): View
    {
        return view('warga.perubahan.create', [
            'members' => $request->user()->family->members()->orderBy('full_name')->get(),
            'changeTypes' => ChangeType::memberChangeOptions(),
        ]);
    }

    public function store(StoreDataUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $doc = $request->file('supporting_doc')->store("change-requests/{$user->family_id}", 'local');

        $payload = ['description' => $request->string('description')];
        $type = ChangeType::from($request->input('change_type'));

        if ($type === ChangeType::Kelahiran) {
            $payload['member'] = $request->input('member');
        } else {
            $payload['member_id'] = $request->integer('member_id');
            if ($type === ChangeType::UbahData) {
                $payload['changes'] = array_filter(
                    $request->input('changes', []),
                    fn ($v) => $v !== null && $v !== ''
                );
            }
        }

        DataUpdateRequest::create([
            'family_id' => $user->family_id,
            'requested_by' => $user->id,
            'change_type' => $type,
            'payload' => $payload,
            'supporting_doc_path' => $doc,
            'status' => RequestStatus::Pending,
        ]);

        return redirect()->route('perubahan.index')
            ->with('status', 'Pengajuan perubahan data terkirim. Menunggu validasi pengurus.');
    }
}
