<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SmartMatchService;
use App\Support\IndonesiaCities;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class DiagnosisController extends Controller
{
    public function __invoke(Request $request, SmartMatchService $smartMatch): View
    {
        $data = $request->validate([
            'need' => ['nullable', 'string', 'min:3', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100', Rule::in(IndonesiaCities::availableForCustomers())],
            'urgency' => ['nullable', Rule::in(['normal', 'today', 'emergency'])],
            'budget' => ['nullable', 'numeric', 'min:0'],
        ]);

        $result = filled($data['need'] ?? null)
            ? $smartMatch->diagnose(
                $data['need'],
                $data['city'] ?? null,
                $data['urgency'] ?? 'normal',
                filled($data['budget'] ?? null) ? (float) $data['budget'] : null
            )
            : null;

        return view('public.diagnosis.index', [
            'availableCities' => IndonesiaCities::availableForCustomers(),
            'result' => $result,
        ]);
    }
}
