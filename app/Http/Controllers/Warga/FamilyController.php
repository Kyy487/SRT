<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Services\AgeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FamilyController extends Controller
{
    public function show(Request $request, AgeCategory $ageCategory): View
    {
        $family = $request->user()->family;
        Gate::authorize('view', $family);

        $members = $family->members()->orderBy('birth_date')->get();

        return view('warga.keluarga', [
            'family' => $family,
            'members' => $members,
            'ageCategory' => $ageCategory,
        ]);
    }
}
