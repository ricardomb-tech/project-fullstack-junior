<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_number',
        'client_id',
        'user_id',
        'issue_date',
        'due_date',
        'description',
        'subtotal',
        'tax_amount',
        'total_amount',
        'status',
        'notes',
    ];

    /**
     * Invoice status constants.
     */
    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING = 'pending';
    const STATUS_SENT = 'sent';
    const STATUS_PAID = 'paid';
    const STATUS_OVERDUE = 'overdue';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all available statuses.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_DRAFT => 'Borrador',
            self::STATUS_PENDING => 'Pendiente',
            self::STATUS_SENT => 'Enviada',
            self::STATUS_PAID => 'Pagada',
            self::STATUS_OVERDUE => 'Vencida',
            self::STATUS_CANCELLED => 'Cancelada',
        ];
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the client that owns the invoice.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the user that created the invoice.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include paid invoices.
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope a query to only include overdue invoices.
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                    ->orWhere(function ($query) {
                        $query->where('due_date', '<', now())
                              ->whereNotIn('status', ['paid', 'cancelled']);
                    });
    }

    /**
     * Get the items for the invoice.
     */
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Get the attachments for the invoice.
     */
    public function attachments()
    {
        return $this->hasMany(InvoiceAttachment::class);
    }

    /**
     * Get the primary attachment for the invoice.
     */
    public function primaryAttachment()
    {
        return $this->hasOne(InvoiceAttachment::class)->where('is_primary', true);
    }

    /**
     * Calculate totals based on items.
     */
    public function calculateTotals(): array
    {
        $subtotal = $this->items->sum('subtotal');
        $taxAmount = $this->items->sum('tax_amount');
        $total_amount = $subtotal + $taxAmount;

        return [
            'subtotal' => round($subtotal, 2),
            'tax_amount' => round($taxAmount, 2),
            'total_amount' => round($total_amount, 2),
        ];
    }

    /**
     * Update invoice status based on due date.
     */
    public function updateStatus(): void
    {
        // Only update status if it's not paid or cancelled
        if (!in_array($this->status, [self::STATUS_PAID, self::STATUS_CANCELLED])) {
            if ($this->due_date < now()) {
                $this->update(['status' => self::STATUS_OVERDUE]);
            } elseif ($this->status === self::STATUS_DRAFT) {
                $this->update(['status' => self::STATUS_PENDING]);
            }
        }
    }

    /**
     * Check if invoice is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date < now() && !in_array($this->status, [self::STATUS_PAID, self::STATUS_CANCELLED]);
    }

    /**
     * Check if invoice is paid.
     */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    /**
     * Check if invoice can be edited.
     */
    public function canBeEdited(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_PENDING, self::STATUS_SENT]);
    }

    /**
     * Check if invoice can be fully edited (all fields).
     */
    public function canBeFullyEdited(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_PENDING]);
    }

    /**
     * Check if only limited fields can be edited.
     */
    public function canBeLimitedEdited(): bool
    {
        return $this->status === self::STATUS_SENT;
    }

    /**
     * Get editable fields based on invoice status.
     */
    public function getEditableFields(): array
    {
        if ($this->canBeFullyEdited()) {
            return ['client_id', 'issue_date', 'due_date', 'description', 'notes', 'items', 'status'];
        }

        if ($this->canBeLimitedEdited()) {
            return ['due_date', 'notes', 'status']; // Solo fecha de vencimiento, notas y estado
        }

        return [];
    }

    /**
     * Check if invoice can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        return !in_array($this->status, [self::STATUS_PAID, self::STATUS_CANCELLED]);
    }

    /**
     * Get status badge class for UI.
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            self::STATUS_DRAFT => 'bg-gray-100 text-gray-800',
            self::STATUS_PENDING => 'bg-yellow-100 text-yellow-800',
            self::STATUS_SENT => 'bg-blue-100 text-blue-800',
            self::STATUS_PAID => 'bg-green-100 text-green-800',
            self::STATUS_OVERDUE => 'bg-red-100 text-red-800',
            self::STATUS_CANCELLED => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get status display name.
     */
    public function getStatusDisplayName(): string
    {
        return self::getStatuses()[$this->status] ?? 'Desconocido';
    }

    /**
     * Generate a unique invoice number.
     */
    public static function generateInvoiceNumber(): string
    {
        $lastInvoice = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastInvoice ? $lastInvoice->id + 1 : 1;
        return 'INV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
