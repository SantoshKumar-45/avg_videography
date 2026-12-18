<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /**
     * Show the public shoot booking & availability calendar page.
     */
    public function create(Request $request)
    {
        return view('booking', [
            'eventTypes' => Booking::EVENT_TYPES,
            'packages' => Booking::PACKAGES,
            'preselectedPackage' => $request->query('package'),
            'preselectedDate' => $request->query('date'),
            'studioUpiId' => config('services.studio.upi_id'),
            'studioUpiName' => config('services.studio.upi_name'),
        ]);
    }

    /**
     * Return booked and pending dates as JSON for the availability calendar.
     */
    public function availability(Request $request)
    {
        $month = (int) $request->query('month');
        $year = (int) $request->query('year');

        $query = Booking::query()
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_PENDING]);

        if ($month >= 1 && $month <= 12 && $year >= 2020 && $year <= 2100) {
            $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $query->whereBetween('event_date', [$start->toDateString(), $end->toDateString()]);
        } else {
            $query->whereDate('event_date', '>=', now()->startOfMonth()->toDateString());
        }

        $bookings = $query->get(['event_date', 'status']);

        $bookedDates = $bookings
            ->where('status', Booking::STATUS_CONFIRMED)
            ->map(fn ($booking) => $booking->event_date->format('Y-m-d'))
            ->unique()
            ->values()
            ->all();

        $pendingDates = $bookings
            ->where('status', Booking::STATUS_PENDING)
            ->map(fn ($booking) => $booking->event_date->format('Y-m-d'))
            ->reject(fn ($date) => in_array($date, $bookedDates, true))
            ->unique()
            ->values()
            ->all();

        return response()->json([
            'booked_dates' => $bookedDates,
            'pending_dates' => $pendingDates,
        ]);
    }

    /**
     * Store a new shoot booking request after checking date availability.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_email' => ['required', 'email', 'max:255'],
            'client_phone' => ['required', 'digits:10'],
            'event_type' => ['required', Rule::in(Booking::EVENT_TYPES)],
            'package_name' => ['required', Rule::in(array_keys(Booking::PACKAGES))],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'location_type' => ['required', Rule::in(['Ranchi', 'Outstation'])],
            'location' => ['required', 'string', 'max:255'],
            'payment_mode' => ['required', Rule::in([Booking::PAYMENT_UPI, Booking::PAYMENT_CASH])],
            'advance_amount' => ['nullable', 'integer', 'min:0'],
            'upi_reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'client_phone.digits' => 'Mobile number must be exactly 10 digits.',
            'event_date.after_or_equal' => 'Please select today or a future date for your shoot.',
        ]);

        $packageAmount = Booking::PACKAGES[$validated['package_name']]['amount'] ?? null;
        $advanceAmount = $validated['advance_amount'] ?? null;

        if ($packageAmount !== null && $advanceAmount !== null && $advanceAmount > $packageAmount) {
            return back()
                ->withInput()
                ->withErrors([
                    'advance_amount' => 'Advance amount cannot exceed the package price (₹' . number_format($packageAmount) . ').',
                ]);
        }

        if (Booking::isDateBooked($validated['event_date'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'event_date' => 'This date is already booked. Please choose another available date from the calendar.',
                ]);
        }

        $upiRef = $validated['payment_mode'] === Booking::PAYMENT_UPI
            ? ($validated['upi_reference'] ?? null)
            : null;

        $booking = Booking::create([
            'booking_code' => Booking::generateCode(),
            'booking_source' => Booking::SOURCE_ONLINE,
            'client_name' => $validated['client_name'],
            'client_email' => $validated['client_email'],
            'client_phone' => $validated['client_phone'],
            'event_type' => $validated['event_type'],
            'package_name' => $validated['package_name'],
            'event_date' => $validated['event_date'],
            'location_type' => $validated['location_type'],
            'location' => $validated['location'],
            'total_amount' => $packageAmount,
            'advance_amount' => $advanceAmount,
            'payment_mode' => $validated['payment_mode'],
            'upi_reference' => $upiRef,
            'notes' => $validated['notes'] ?? null,
            'status' => Booking::STATUS_PENDING,
        ]);

        return redirect()
            ->route('booking.create')
            ->with('booking_success', [
                'booking_code' => $booking->booking_code,
                'client_name' => $booking->client_name,
                'event_type' => $booking->event_type,
                'package_name' => $booking->package_name,
                'event_date' => $booking->event_date->format('d M Y'),
                'location' => $booking->location . ' (' . $booking->location_type . ')',
                'payment_mode' => strtoupper($booking->payment_mode),
                'total_amount' => $booking->total_amount,
                'advance_amount' => $booking->advance_amount,
                'balance_amount' => $booking->balance_amount,
                'upi_reference' => $booking->upi_reference,
            ]);
    }

    /**
     * Admin view: list bookings with filters and availability overview.
     */
    public function adminIndex(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $sourceFilter = $request->query('source', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Booking::query()->orderBy('event_date', 'asc')->orderBy('created_at', 'desc');

        if ($statusFilter !== 'all' && in_array($statusFilter, [
            Booking::STATUS_PENDING,
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_COMPLETED,
            Booking::STATUS_CANCELLED,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        if ($sourceFilter !== 'all' && in_array($sourceFilter, [
            Booking::SOURCE_ONLINE,
            Booking::SOURCE_OFFLINE,
        ], true)) {
            $query->where('booking_source', $sourceFilter);
        }

        if ($search !== '') {
            $needle = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($needle) {
                $q->whereRaw('LOWER(booking_code) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(client_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(client_phone) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(location) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(event_type) LIKE ?', [$needle]);
            });
        }

        $bookings = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
            'online' => Booking::where('booking_source', Booking::SOURCE_ONLINE)->count(),
            'offline' => Booking::where('booking_source', Booking::SOURCE_OFFLINE)->count(),
        ];

        $upcomingConfirmed = Booking::where('status', Booking::STATUS_CONFIRMED)
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc')
            ->limit(8)
            ->get();

        $eventTypes = Booking::EVENT_TYPES;
        $packages = Booking::PACKAGES;

        return view('Admin.bookings', compact(
            'bookings',
            'stats',
            'statusFilter',
            'sourceFilter',
            'search',
            'upcomingConfirmed',
            'eventTypes',
            'packages'
        ));
    }

    /**
     * Admin action: store a manual / offline booking (phone call or studio walk-in).
     */
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'digits:10'],
            'client_email' => ['nullable', 'email', 'max:255'],
            'event_type' => ['required', Rule::in(Booking::EVENT_TYPES)],
            'package_name' => ['required', Rule::in(array_keys(Booking::PACKAGES))],
            'event_date' => ['required', 'date'],
            'location_type' => ['required', Rule::in(['Ranchi', 'Outstation'])],
            'location' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in([Booking::STATUS_CONFIRMED, Booking::STATUS_PENDING])],
            'total_amount' => ['nullable', 'integer', 'min:0'],
            'advance_amount' => ['nullable', 'integer', 'min:0'],
            'payment_mode' => ['required', Rule::in([Booking::PAYMENT_UPI, Booking::PAYMENT_CASH])],
            'upi_reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'admin_remarks' => ['nullable', 'string', 'max:1000'],
        ], [
            'client_phone.digits' => 'Mobile number must be exactly 10 digits.',
        ]);

        if (
            isset($validated['total_amount'], $validated['advance_amount']) &&
            $validated['advance_amount'] > $validated['total_amount']
        ) {
            return back()
                ->withInput()
                ->with('open_offline_modal', true)
                ->with('error', 'Advance amount cannot be greater than total amount.');
        }

        if (
            $validated['status'] === Booking::STATUS_CONFIRMED &&
            Booking::isDateBooked($validated['event_date'])
        ) {
            return back()
                ->withInput()
                ->with('open_offline_modal', true)
                ->with('error', "Cannot confirm offline booking: {$validated['event_date']} is already booked for another client.");
        }

        $upiRef = $validated['payment_mode'] === Booking::PAYMENT_UPI
            ? ($validated['upi_reference'] ?? null)
            : null;

        $booking = Booking::create([
            'booking_code' => Booking::generateCode(),
            'booking_source' => Booking::SOURCE_OFFLINE,
            'client_name' => $validated['client_name'],
            'client_email' => $validated['client_email'] ?? null,
            'client_phone' => $validated['client_phone'],
            'event_type' => $validated['event_type'],
            'package_name' => $validated['package_name'],
            'event_date' => $validated['event_date'],
            'location_type' => $validated['location_type'],
            'location' => $validated['location'],
            'notes' => $validated['notes'] ?? null,
            'total_amount' => $validated['total_amount'] ?? null,
            'advance_amount' => $validated['advance_amount'] ?? null,
            'payment_mode' => $validated['payment_mode'],
            'upi_reference' => $upiRef,
            'status' => $validated['status'],
            'admin_remarks' => $validated['admin_remarks'] ?? null,
        ]);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', "Offline booking {$booking->booking_code} added for {$booking->event_date->format('d M Y')} (" . ucfirst($booking->status) . ').');
    }

    /**
     * Admin action: update booking status, payment info & remarks while preventing date clashes.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Booking::STATUS_PENDING,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_COMPLETED,
                Booking::STATUS_CANCELLED,
            ])],
            'total_amount' => ['nullable', 'integer', 'min:0'],
            'advance_amount' => ['nullable', 'integer', 'min:0'],
            'payment_mode' => ['nullable', Rule::in([Booking::PAYMENT_UPI, Booking::PAYMENT_CASH])],
            'upi_reference' => ['nullable', 'string', 'max:100'],
            'admin_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        if (
            isset($validated['total_amount'], $validated['advance_amount']) &&
            $validated['advance_amount'] > $validated['total_amount']
        ) {
            return back()->with('error', 'Advance amount cannot be greater than total amount.');
        }

        if (
            $validated['status'] === Booking::STATUS_CONFIRMED &&
            Booking::isDateBooked($booking->event_date->format('Y-m-d'), $booking->id)
        ) {
            return back()->with(
                'error',
                "Cannot confirm {$booking->booking_code}: {$booking->event_date->format('d M Y')} is already confirmed for another client."
            );
        }

        $paymentMode = $validated['payment_mode'] ?? $booking->payment_mode ?? Booking::PAYMENT_CASH;
        $upiRef = $paymentMode === Booking::PAYMENT_UPI
            ? (array_key_exists('upi_reference', $validated) ? $validated['upi_reference'] : $booking->upi_reference)
            : null;

        $booking->update([
            'status' => $validated['status'],
            'total_amount' => array_key_exists('total_amount', $validated) ? $validated['total_amount'] : $booking->total_amount,
            'advance_amount' => array_key_exists('advance_amount', $validated) ? $validated['advance_amount'] : $booking->advance_amount,
            'payment_mode' => $paymentMode,
            'upi_reference' => $upiRef,
            'admin_remarks' => array_key_exists('admin_remarks', $validated) ? $validated['admin_remarks'] : $booking->admin_remarks,
        ]);

        return back()->with('success', "Booking {$booking->booking_code} updated to " . ucfirst($validated['status']) . '.');
    }

    /**
     * Admin action: delete a booking entry.
     */
    public function destroy(Booking $booking)
    {
        $code = $booking->booking_code;
        $booking->delete();

        return back()->with('success', "Booking {$code} deleted.");
    }
}
