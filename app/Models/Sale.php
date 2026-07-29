<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use InvalidArgumentException;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id', 'store_id', 'user_id', 'customer_id', 'reference',
        'type', 'status', 'subtotal', 'tax_amount', 'discount', 'total',
        'paid_amount', 'change_amount', 'payment_method',
        'payment_method_secondary', 'payment_secondary_amount',
        'notes', 'sold_at', 'expected_delivery_date', 'commercial_terms',
    ];

    protected function casts(): array
    {
        return [
            'sold_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public static function generateReference(?int $companyId = null): string
    {
        $companyId ??= auth()->user()?->company_id;

        if ($companyId === null) {
            // Sans entreprise, `where('company_id', null)` produit `= NULL` en
            // SQL et ne matche jamais rien : la séquence repartirait à 000001
            // à chaque appel et violerait l'index unique (company_id,
            // reference). Hors contexte authentifié — seeder, commande, job —
            // l'appelant doit passer l'identifiant explicitement.
            throw new InvalidArgumentException(
                'Sale::generateReference() exige un company_id explicite hors contexte authentifié.'
            );
        }

        $prefix = 'VENTE';
        $year = now()->format('Y');
        $last = self::where('company_id', $companyId)
            ->whereYear('created_at', now()->year)
            ->max('reference');

        $num = $last ? (int) substr($last, -6) + 1 : 1;

        return sprintf('%s-%s-%06d', $prefix, $year, $num);
    }
}
