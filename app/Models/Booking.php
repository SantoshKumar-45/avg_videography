<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const SOURCE_ONLINE = 'online';
    public const SOURCE_OFFLINE = 'offline';

    public const PAYMENT_UPI = 'upi';
    public const PAYMENT_CASH = 'cash';

    public const EVENT_TYPES = [
        'Wedding',
        'Pre-Wedding',
        'Engagement',
        'Birthday',
        'Commercial',
        'Music Video',
        'Other',
    ];

    public const PACKAGES = [
        'Silver Essential' => [
            'price' => '₹15,000',
            'amount' => 15000,
            'tagline' => '1 Videographer + Full Event HD Coverage + Highlight Reel',
        ],
        'Gold Cinematic' => [
            'price' => '₹35,000',
            'amount' => 35000,
            'tagline' => '2 Cameras + Candid Photos + 4K Cinematic Teaser + Full Film',
        ],
        'Royal Wedding + Drone' => [
            'price' => '₹65,000',
            'amount' => 65000,
            'tagline' => '4K Multi-Cam + Drone Aerials + Pre-Wedding + Same-Day Edit',
        ],
        'Commercial / Custom' => [
            'price' => 'Custom Quote',
            'amount' => null,
            'tagline' => 'Brand Films, Music Videos, Corporate Events & Reels',
        ],
    ];

    protected $fillable = [
        'booking_code',
        'booking_source',
        'client_name',
        'client_email',
        'client_phone',
        'event_type',
        'package_name',
        'event_date',
        'location_type',
        'location',
        'notes',
        'total_amount',
        'advance_amount',
        'payment_mode',
        'upi_reference',
        'status',
        'admin_remarks',
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_amount' => 'integer',
        'advance_amount' => 'integer',
    ];

    /**
     * Remaining balance if total amount is recorded.
     */
    public function getBalanceAmountAttribute(): ?int
    {
        if ($this->total_amount === null) {
            return null;
        }

        return max(0, $this->total_amount - ($this->advance_amount ?? 0));
    }

    /**
     * Generate a unique booking reference code.
     */
    public static function generateCode(): string
    {
        do {
            $code = 'AVG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * Check whether a given date already has a confirmed booking.
     */
    public static function isDateBooked(string $date, ?int $ignoreBookingId = null): bool
    {
        $query = self::whereDate('event_date', $date)
            ->where('status', self::STATUS_CONFIRMED);

        if ($ignoreBookingId !== null) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        return $query->exists();
    }
}
