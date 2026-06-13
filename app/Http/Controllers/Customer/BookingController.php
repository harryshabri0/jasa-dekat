<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BookingStatus;
use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Services\UserNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        return view('customer.bookings.index', [
            'bookings' => $request->user()
                ->customerBookings()
                ->with(['service', 'provider'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        return view('customer.bookings.show', [
            'booking' => $booking->load(['service.category', 'servicePackage', 'provider.user', 'review', 'messages.user', 'complaints']),
        ]);
    }

    public function store(StoreBookingRequest $request, Service $service, UserNotificationService $notifications): RedirectResponse
    {
        $service->load(['provider', 'packages']);
        $package = $service->packages->firstWhere('id', (int) $request->validated('service_package_id'));

        abort_if($service->provider->is_blocked, 403, 'Provider sedang tidak tersedia.');
        abort_if($service->provider->user_id === $request->user()->id, 403, 'Provider tidak bisa booking layanan sendiri.');

        $booking = Booking::create([
            'customer_id' => $request->user()->id,
            'provider_id' => $service->provider_id,
            'service_id' => $service->id,
            'service_package_id' => $package?->id,
            'booking_date' => $request->date('booking_date'),
            'address' => $request->validated('address'),
            'note' => $request->validated('note'),
            'problem_description' => $request->validated('problem_description'),
            'item_type' => $request->validated('item_type'),
            'item_detail' => $request->validated('item_detail'),
            'quantity' => $request->validated('quantity') ?: 1,
            'status' => BookingStatus::Pending,
            'estimated_price' => $request->validated('estimated_price') ?: ($package?->price ?: $service->price_start),
        ]);

        $notifications->notify(
            $service->provider->user,
            'Booking baru masuk',
            $request->user()->name.' membuat booking untuk '.$service->title.'.',
            route('provider.bookings.show', $booking)
        );

        return redirect()
            ->route('customer.bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat. Provider akan meninjau permintaan Anda.');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        if (! $booking->status->canMoveTo(BookingStatus::Cancelled)) {
            return back()->with('error', 'Booking ini tidak bisa dibatalkan.');
        }

        $booking->update(['status' => BookingStatus::Cancelled]);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function requestReschedule(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        if (! in_array($booking->status, [BookingStatus::Pending, BookingStatus::Accepted], true)) {
            return back()->with('error', 'Jadwal hanya bisa diajukan ulang saat booking masih menunggu atau diterima.');
        }

        $data = $request->validate([
            'reschedule_requested_date' => ['required', 'date', 'after:now'],
            'reschedule_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $requestedDate = $request->date('reschedule_requested_date');

        if ($requestedDate && ! $booking->provider->isAvailableAt($requestedDate)) {
            return back()
                ->withErrors(['reschedule_requested_date' => 'Provider tidak tersedia pada jadwal tersebut.'])
                ->withInput();
        }

        $booking->update([
            'reschedule_requested_date' => $data['reschedule_requested_date'],
            'reschedule_requested_by' => $request->user()->id,
            'reschedule_note' => $data['reschedule_note'] ?? null,
            'reschedule_status' => 'pending',
        ]);

        $notifications->notify(
            $booking->provider->user,
            'Permintaan ubah jadwal',
            $request->user()->name.' meminta ubah jadwal booking #'.$booking->id.'.',
            route('provider.bookings.show', $booking)
        );

        return back()->with('success', 'Permintaan ubah jadwal sudah dikirim ke provider.');
    }

    public function storeMessage(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        $data = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $booking->messages()->create([
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        $notifications->notify(
            $booking->provider->user,
            'Pesan baru dari customer',
            $request->user()->name.' mengirim pesan pada booking #'.$booking->id.'.',
            route('provider.bookings.show', $booking),
            false
        );

        return back()->with('success', 'Pesan terkirim.');
    }

    public function storeComplaint(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        $complaint = $booking->complaints()->create([
            'customer_id' => $request->user()->id,
            'provider_id' => $booking->provider_id,
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => ComplaintStatus::Open,
        ]);

        $notifications->notify(
            $booking->provider->user,
            'Komplain booking diterima',
            'Customer membuat komplain untuk booking #'.$booking->id.'.',
            route('provider.bookings.show', $booking)
        );

        return back()->with('success', 'Komplain #'.$complaint->id.' sudah dikirim ke admin.');
    }
}
