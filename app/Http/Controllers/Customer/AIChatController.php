<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreAIChatMessageRequest;
use App\Models\AIChatSession;
use App\Models\Service;
use App\Services\AI\AIChatService;
use App\Support\IndonesiaCities;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AIChatController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = AIChatSession::where('user_id', $request->user()->id)
            ->with('messages')
            ->latest()
            ->get();

        $activeSession = $request->boolean('new')
            ? null
            : ($request->filled('session')
            ? $sessions->firstWhere('id', (int) $request->query('session'))
            : $sessions->first());

        return view('customer.ai-chat.index', [
            'sessions' => $sessions,
            'activeSession' => $activeSession,
            'availableCities' => IndonesiaCities::availableForCustomers(),
        ]);
    }

    public function store(StoreAIChatMessageRequest $request, AIChatService $chatService): RedirectResponse
    {
        $result = $chatService->send(
            $request->user(),
            $request->validated('message'),
            $request->validated('session_id')
        );

        return redirect()
            ->route('customer.ai-chat.index', ['session' => $result['session']->id])
            ->with('success', 'CS AI sudah membalas.');
    }

    public function recommend(Request $request, AIChatService $chatService): RedirectResponse
    {
        $data = $request->validate([
            'need' => ['required', 'string', 'min:3', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'schedule' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'session_id' => [
                'nullable',
                'integer',
                Rule::exists('ai_chat_sessions', 'id')
                    ->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
        ]);

        $message = collect([
            'Bantu rekomendasikan kategori dan langkah booking di JasaDekat.',
            'Kebutuhan: '.$data['need'],
            filled($data['city'] ?? null) ? 'Kota: '.$data['city'] : null,
            filled($data['schedule'] ?? null) ? 'Jadwal: '.$data['schedule'] : null,
            filled($data['budget'] ?? null) ? 'Budget: Rp '.number_format((float) $data['budget'], 0, ',', '.') : null,
            $this->availableServiceContext($data['need'], $data['city'] ?? null),
            'Jawab dengan kategori yang paling cocok, alasan singkat, dan langkah berikutnya.',
            'Jika tidak ada layanan tersedia yang cocok, jangan mengarang layanan. Minta user memilih kota atau kata kunci lain.',
        ])->filter()->implode("\n");

        $result = $chatService->send(
            $request->user(),
            $message,
            $data['session_id'] ?? null
        );

        return redirect()
            ->route('customer.ai-chat.index', ['session' => $result['session']->id])
            ->with('success', 'Rekomendasi CS AI sudah dibuat.');
    }

    public function destroy(Request $request, AIChatSession $session): RedirectResponse
    {
        abort_unless($session->user_id === $request->user()->id, 403);

        $session->delete();

        return redirect()
            ->route('customer.ai-chat.index', ['new' => 1])
            ->with('success', 'Riwayat CS AI berhasil dihapus.');
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        AIChatSession::where('user_id', $request->user()->id)->delete();

        return redirect()
            ->route('customer.ai-chat.index', ['new' => 1])
            ->with('success', 'Semua riwayat CS AI berhasil dihapus.');
    }

    private function availableServiceContext(string $need, ?string $city): string
    {
        $tokens = collect(preg_split('/[^a-z0-9]+/i', strtolower($need)) ?: [])
            ->map(fn (string $token): string => trim($token))
            ->filter(fn (string $token): bool => strlen($token) >= 3 || $token === 'ac')
            ->take(6)
            ->values();

        $services = Service::active()
            ->with(['category', 'provider'])
            ->whereHas('provider', fn (Builder $query) => $query->where('is_blocked', false))
            ->when(filled($city), function (Builder $query) use ($city): void {
                $query->where(function (Builder $cityQuery) use ($city): void {
                    $cityQuery->where('location_area', $city)
                        ->orWhereHas('provider', fn (Builder $providerQuery) => $providerQuery->where('city', $city));
                });
            })
            ->when($tokens->isNotEmpty(), function (Builder $query) use ($tokens): void {
                $query->where(function (Builder $searchQuery) use ($tokens): void {
                    foreach ($tokens as $token) {
                        $like = '%'.$token.'%';
                        $searchQuery->orWhere('title', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('name', 'like', $like));
                    }
                });
            })
            ->latest()
            ->take(5)
            ->get();

        if ($services->isEmpty()) {
            return 'Layanan tersedia yang cocok saat ini: belum ditemukan dari data aktif.';
        }

        return 'Layanan tersedia yang cocok saat ini: '.$services
            ->map(fn (Service $service): string => $service->category->name.' di '.($service->location_area ?: $service->provider->city).' - '.$service->title)
            ->implode('; ');
    }
}
