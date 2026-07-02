<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'category',
        'start_date',
        'end_date',
        'time',
        'location',
        'link',
        'discount_percentage',
        'is_featured',
        'is_live',
        'participants_count',
        'prize_value',
        'status',
        'whatsapp_message',
        'cta_text',
        'badge_text',
        'badge_color',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_featured' => 'boolean',
        'is_live' => 'boolean',
        'discount_percentage' => 'integer',
        'participants_count' => 'integer',
        'prize_value' => 'decimal:2',
    ];

    // ✅ ADD 'is_deletable' here
    protected $appends = ['formatted_date', 'is_editable', 'is_deletable', 'countdown_data', 'whatsapp_link'];

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title);
            }
            $event->updateStatus();
        });

        static::updating(function ($event) {
            $event->updateStatus();
        });
    }

    /**
     * Update the status based on dates
     */
    public function updateStatus(): void
    {
        $now = Carbon::now();
        
        if ($now->lt($this->start_date)) {
            $this->status = 'upcoming';
            $this->is_live = false;
        } elseif ($now->between($this->start_date, $this->end_date)) {
            $this->status = 'live';
            $this->is_live = true;
        } else {
            $this->status = 'ended';
            $this->is_live = false;
        }
    }

    /**
     * Check if the event can be EDITED (only future events)
     */
    public function getIsEditableAttribute(): bool
    {
        return Carbon::now()->lt($this->start_date);
    }

    /**
     * Check if the event can be DELETED (all events can be deleted)
     */
    public function getIsDeletableAttribute(): bool
    {
        return true; // All events can be deleted
    }

    /**
     * Get formatted date range
     */
    public function getFormattedDateAttribute(): string
    {
        if ($this->start_date->isSameDay($this->end_date)) {
            return $this->start_date->format('M d, Y');
        }
        
        if ($this->start_date->isSameMonth($this->end_date)) {
            return $this->start_date->format('M d') . ' - ' . $this->end_date->format('d, Y');
        }
        
        return $this->start_date->format('M d') . ' - ' . $this->end_date->format('M d, Y');
    }

    /**
     * Get countdown data
     */
    public function getCountdownDataAttribute(): array
    {
        $now = Carbon::now();
        $target = $this->status === 'upcoming' ? $this->start_date : $this->end_date;
        
        if ($now->gt($target)) {
            return ['days' => 0, 'hours' => 0, 'minutes' => 0, 'seconds' => 0, 'expired' => true];
        }

        $diff = $now->diff($target);
        
        return [
            'days' => $diff->days,
            'hours' => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
            'expired' => false,
            'target_timestamp' => $target->timestamp * 1000,
        ];
    }

    /**
     * Get WhatsApp link
     */
    public function getWhatsappLinkAttribute(): string
    {
        $phone = config('app.whatsapp_number', '2349051756261');
        $message = $this->whatsapp_message ?? "Hello, I'm interested in the {$this->title} event";
        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }

    /**
     * Get category badge color
     */
    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'sale' => 'red',
            'launch' => 'purple',
            'workshop' => 'blue',
            'giveaway' => 'yellow',
            default => 'gold',
        };
    }

    /**
     * Get category label
     */
    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'sale' => 'Flash Sale',
            'launch' => 'Product Launch',
            'workshop' => 'Workshop',
            'giveaway' => 'Giveaway',
            default => 'Event',
        };
    }

    /**
     * Relationships
     */
    public function interests()
    {
        return $this->hasMany(EventInterest::class);
    }

    /**
     * Scopes
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', Carbon::now())->orderBy('start_date', 'asc');
    }

    public function scopeLive($query)
    {
        $now = Carbon::now();
        return $query->where('start_date', '<=', $now)->where('end_date', '>=', $now);
    }

    public function scopeEnded($query)
    {
        return $query->where('end_date', '<', Carbon::now())->orderBy('end_date', 'desc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }

    public function scopeActive($query)
    {
        return $query->where('end_date', '>=', Carbon::now());
    }

    /**
     * Increment participants count
     */
    public function incrementParticipants(): void
    {
        $this->increment('participants_count');
    }
}