<?php

namespace App\Http\Controllers\Provider;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\UserNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $provider = $request->user()->providerProfile()->firstOrFail();

        return view('provider.bookings.index', [
            'bookings' => $provider->bookings()->with(['customer', 'service'])->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, Booking $booking): View
    {
        $this->authorizeProviderBooking($request, $booking);

        return view('provider.bookings.show', [
            'booking' => $booking->load(['customer', 'service.category', 'servicePackage', 'review', 'messages.user', 'complaints']),
        ]);
    }

    public function accept(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        return $this->move($request, $booking, BookingStatus::Accepted, 'Booking diterima.', $notifications);
    }

    public function reject(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        return $this->move($request, $booking, BookingStatus::Rejected, 'Booking ditolak.', $notifications);
    }

    public function markInProgress(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        return $this->move($request, $booking, BookingStatus::InProgress, 'Status diubah menjadi dikerjakan.', $notifications);
    }

    public function markCompleted(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        return $this->move($request, $booking, BookingStatus::Completed, 'Pekerjaan ditandai selesai.', $notifications);
    }

    public function approveReschedule(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        $this->authorizeProviderBooking($request, $booking);

        if ($booking->reschedule_status !== 'pending' || ! $booking->reschedule_requested_date) {
            return back()->with('error', 'Tidak ada permintaan ubah jadwal yang perlu diproses.');
        }

        $booking->update([
            'booking_date' => $booking->reschedule_requested_date,
            'reschedule_status' => 'accepted',
        ]);

        $notifications->notify(
            $booking->customer,
            'Ubah jadwal disetujui',
            'Provider menyetujui jadwal baru untuk booking #'.$booking->id.'.',
            route('customer.bookings.show', $booking)
        );

        return back()->with('success', 'Jadwal baru sudah disetujui.');
    }

    public function rejectReschedule(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        $this->authorizeProviderBooking($request, $booking);

        if ($booking->reschedule_status !== 'pending') {
            return back()->with('error', 'Tidak ada permintaan ubah jadwal yang perlu diproses.');
        }

        $booking->update(['reschedule_status' => 'rejected']);

        $notifications->notify(
            $booking->customer,
            'Ubah jadwal ditolak',
            'Provider belum bisa menerima jadwal baru untuk booking #'.$booking->id.'.',
            route('customer.bookings.show', $booking)
        );

        return back()->with('success', 'Permintaan jadwal baru ditolak.');
    }

    public function storeMessage(Request $request, Booking $booking, UserNotificationService $notifications): RedirectResponse
    {
        $this->authorizeProviderBooking($request, $booking);

        $data = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $booking->messages()->create([
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        $notifications->notify(
            $booking->customer,
            'Pesan baru dari provider',
            $request->user()->providerProfile->business_name.' mengirim pesan pada booking #'.$booking->id.'.',
            route('customer.bookings.show', $booking),
            false
        );

        return back()->with('success', 'Pesan terkirim.');
    }

    private function move(Request $request, Booking $booking, BookingStatus $target, string $message, UserNotificationService $notifications): RedirectResponse
    {
        $this->authorizeProviderBooking($request, $booking);

        if (! $booking->status->canMoveTo($target)) {
            return back()->with('error', 'Perubahan status tidak valid untuk booking ini.');
        }

        $booking->update(['status' => $target]);

        $notifications->notify(
            $booking->customer,
            'Status booking berubah',
            'Booking #'.$booking->id.' sekarang berstatus '.$target->label().'.',
            route('customer.bookings.show', $booking)
        );

        return back()->with('success', $message);
    }

    private function authorizeProviderBooking(Request $request, Booking $booking): void
    {
        abort_unless($booking->provider_id === $request->user()->providerProfile?->id, 403);
    }
}
