<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Models\BookingComplaint;
use App\Services\UserNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        return view('admin.complaints.index', [
            'complaints' => BookingComplaint::with(['booking.service', 'customer', 'provider'])
                ->latest()
                ->paginate(15),
            'statuses' => ComplaintStatus::cases(),
        ]);
    }

    public function update(Request $request, BookingComplaint $complaint, UserNotificationService $notifications): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:open,in_review,resolved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $complaint->update($data);

        $notifications->notify(
            $complaint->customer,
            'Status komplain diperbarui',
            'Komplain #'.$complaint->id.' sekarang berstatus '.$complaint->status->label().'.',
            route('customer.bookings.show', $complaint->booking)
        );

        return back()->with('success', 'Status komplain diperbarui.');
    }
}
