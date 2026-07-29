<?php

namespace App\Livewire\Pages\Pos;

use App\Models\CashRegister;
use App\Models\Customer;
use App\Models\GiftCard;
use App\Models\Lot;
use App\Models\Product;
use App\Models\ProductStore;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Services\SettingsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public $search = '';

    public $barcode = '';

    public $cart = [];

    public $total = 0;

    public $subtotal = 0;

    public $taxAmount = 0;

    public $discount = 0;

    public $paidAmount = 0;

    public $changeAmount = 0;

    public $paymentMethod = 'cash';

    public $secondaryPaymentMethod = '';

    public $secondaryAmount = 0;

    public $giftCardCode = '';

    public $giftCard = null;

    public $customerId = null;

    public $customerSearch = '';

    public $customers = [];

    public $showPaymentModal = false;

    public $saleCompleted = false;

    public $lastSale = null;

    public $notes = '';

    public function mount()
    {
        abort_unless(auth()->user()->can('créer ventes'), 403);
        $this->customers = Customer::where('company_id', auth()->user()->company_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function updatedCustomerId()
    {
        $this->repriceCart();
    }

    public function repriceCart()
    {
        $customer = $this->customerId ? $this->customerForCompany($this->customerId) : null;

        $this->cart = collect($this->cart)->map(function ($item) use ($customer) {
            $product = Product::where('company_id', auth()->user()->company_id)->find($item['id']);
            if ($product) {
                $price = $product->getPriceForCustomer($customer, $item['qty'], auth()->user()->store_id);
                $item['price'] = $price;
                $item['subtotal'] = $item['qty'] * $price;
            }

            return $item;
        })->toArray();

        $this->calculateTotals();
    }

    public function updatedBarcode()
    {
        $code = trim($this->barcode);
        if (strlen($code) < 2) {
            return;
        }

        $product = Product::where('company_id', auth()->user()->company_id)
            ->where('is_active', true)
            ->where('is_sellable', true)
            ->where('barcode', $code)
            ->first();

        if ($product) {
            $this->addToCart($product->id);
            $this->barcode = '';
        } else {
            session()->flash('error', "Aucun produit trouvé avec le code-barres '{$code}'.");
            $this->barcode = '';
        }
    }

    public function updatedSearch()
    {
        $this->dispatch('$refresh');
    }

    public function addToCart($productId)
    {
        $product = Product::where('company_id', auth()->user()->company_id)
            ->findOrFail($productId);

        if ($product->is_stockable) {
            $needed = $product->convertToPurchaseQuantity(1);
            if ($needed > $product->stock_quantity) {
                $negativeStock = app(SettingsService::class)->isEnabled('negative_stock');
                if (! $negativeStock) {
                    session()->flash('error', "Stock insuffisant pour {$product->name}");

                    return;
                }
            }
        }

        if ($product->track_expiry) {
            $validLots = Lot::where('product_id', $product->id)
                ->where('remaining_quantity', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('expiry_date')->orWhere('expiry_date', '>', now());
                })
                ->count();
            if ($validLots === 0) {
                session()->flash('error', "Tous les lots de {$product->name} sont expirés.");

                return;
            }
        }

        $existing = collect($this->cart)->firstWhere('id', $productId);

        if ($existing) {
            $this->cart = collect($this->cart)->map(function ($item) use ($product, $productId) {
                if ($item['id'] == $productId) {
                    $newQty = $item['qty'] + 1;
                    $requestedQty = $product->convertToPurchaseQuantity($newQty);
                    if ($product->is_stockable && $requestedQty > $product->stock_quantity) {
                        $negativeStock = app(SettingsService::class)->isEnabled('negative_stock');
                        if (! $negativeStock) {
                            session()->flash('error', "Stock insuffisant pour {$product->name}");

                            return $item;
                        }
                    }
                    $customer = $this->customerId ? $this->customerForCompany($this->customerId) : null;
                    $item['price'] = $product->getPriceForCustomer($customer, $newQty, auth()->user()->store_id);
                    $item['qty'] = $newQty;
                    $item['subtotal'] = $newQty * $item['price'];
                }

                return $item;
            })->toArray();
        } else {
            $customer = $this->customerId ? $this->customerForCompany($this->customerId) : null;
            $price = $product->getPriceForCustomer($customer, 1, auth()->user()->store_id);

            $this->cart[] = [
                'id' => $product->id,
                'name' => $product->name,
                'reference' => $product->reference,
                'price' => $price,
                'qty' => 1,
                'subtotal' => $price,
                'stock' => $product->stock_quantity,
                'tax_rate' => $product->tax_rate,
            ];
        }

        $this->calculateTotals();
    }

    public function updateQty($index, $qty)
    {
        $qty = max(0, (int) $qty);

        if ($qty <= 0) {
            unset($this->cart[$index]);
            $this->cart = array_values($this->cart);
        } else {
            $item = &$this->cart[$index];
            $product = Product::where('company_id', auth()->user()->company_id)->find($item['id']);
            if ($product && $product->is_stockable) {
                $requestedQty = $product->convertToPurchaseQuantity($qty);
                if ($requestedQty > $product->stock_quantity) {
                    $negativeStock = app(SettingsService::class)->isEnabled('negative_stock');
                    if (! $negativeStock) {
                        session()->flash('error', "Stock insuffisant pour {$item['name']}");

                        return;
                    }
                }
            }
            $item['qty'] = $qty;
            $customer = $this->customerId ? $this->customerForCompany($this->customerId) : null;
            $price = $product?->getPriceForCustomer($customer, $qty, auth()->user()->store_id) ?? $item['price'];
            $item['price'] = $price;
            $item['subtotal'] = $qty * $price;
        }
        $this->calculateTotals();
    }

    public function removeItem($index)
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->subtotal = collect($this->cart)->sum('subtotal');
        $this->taxAmount = collect($this->cart)->sum(function ($item) {
            return $item['subtotal'] * ($item['tax_rate'] / 100);
        });
        $this->total = $this->subtotal + $this->taxAmount - $this->discount;
        $this->total = max(0, $this->total);
    }

    /**
     * Recalcule le panier côté serveur à partir des données produit faisant foi
     * (prix, TVA), en ignorant les montants envoyés par le client (anti-tampering).
     *
     * @return array{0: array<int, array<string, mixed>>, 1: float, 2: float, 3: float, 4: float}
     */
    private function recalculateCartServerSide(): array
    {
        $companyId = auth()->user()->company_id;
        $storeId = auth()->user()->store_id;
        $customer = $this->customerId ? $this->customerForCompany($this->customerId) : null;

        $lines = [];
        $subtotal = 0.0;
        $taxAmount = 0.0;

        foreach ($this->cart as $item) {
            $product = Product::where('company_id', $companyId)->find($item['id'] ?? null);
            $qty = (float) ($item['qty'] ?? 0);
            if (! $product || $qty <= 0) {
                continue;
            }

            $price = (float) $product->getPriceForCustomer($customer, $qty, $storeId);
            $lineSubtotal = $qty * $price;
            $taxRate = (float) $product->tax_rate;

            $subtotal += $lineSubtotal;
            $taxAmount += $lineSubtotal * ($taxRate / 100);

            $lines[] = [
                'product' => $product,
                'name' => $product->name,
                'reference' => $product->reference,
                'qty' => $qty,
                'price' => $price,
                'tax_rate' => $taxRate,
                'subtotal' => $lineSubtotal,
            ];
        }

        $discount = max(0, min((float) $this->discount, $subtotal + $taxAmount));
        $company = auth()->user()->company;
        if ($company && $company->discount_max_rate > 0) {
            $maxDiscount = ($subtotal + $taxAmount) * ($company->discount_max_rate / 100);
            $discount = min($discount, $maxDiscount);
        }

        $total = max(0, $subtotal + $taxAmount - $discount);

        return [$lines, $subtotal, $taxAmount, $discount, $total];
    }

    public function updatedDiscount()
    {
        $this->discount = max(0, min((float) $this->discount, $this->subtotal + $this->taxAmount));
        // Enforce company discount max rate
        $company = auth()->user()->company;
        if ($company && $company->discount_max_rate > 0) {
            $maxDiscount = ($this->subtotal + $this->taxAmount) * ($company->discount_max_rate / 100);
            $this->discount = min($this->discount, $maxDiscount);
        }
        $this->calculateTotals();
    }

    public function updatedPaidAmount()
    {
        $this->changeAmount = max(0, (float) $this->paidAmount - $this->total + (float) $this->secondaryAmount);
    }

    public function updatedSecondaryAmount()
    {
        $this->changeAmount = max(0, (float) $this->paidAmount - $this->total + (float) $this->secondaryAmount);
    }

    public function lookupGiftCard()
    {
        $code = trim($this->giftCardCode);
        if (empty($code)) {
            $this->giftCard = null;

            return;
        }

        $this->giftCard = GiftCard::active()
            ->where('company_id', auth()->user()->company_id)
            ->where('code', $code)
            ->first();

        if (! $this->giftCard) {
            session()->flash('error', 'Bon d\'achat introuvable ou épuisé.');
        }
    }

    public function openPayment()
    {
        if (empty($this->cart)) {
            return;
        }

        $storeId = auth()->user()->store_id;
        $register = CashRegister::where('store_id', $storeId)
            ->where('company_id', auth()->user()->company_id)
            ->where('status', 'open')
            ->first();

        if (! $register) {
            session()->flash('error', 'Aucune caisse ouverte. Veuillez d\'abord ouvrir une caisse dans le module Caisse.');

            return;
        }

        $this->paidAmount = $this->total;
        $this->changeAmount = 0;
        $this->secondaryPaymentMethod = '';
        $this->secondaryAmount = 0;
        $this->giftCardCode = '';
        $this->giftCard = null;
        $this->showPaymentModal = true;
        $this->saleCompleted = false;
    }

    public function closePayment()
    {
        $this->showPaymentModal = false;
    }

    public function confirmSale()
    {
        $companyId = auth()->user()->company_id;
        $negativeStock = app(SettingsService::class)->isEnabled('negative_stock');

        $this->validate([
            'paidAmount' => 'required|numeric|min:0',
            'paymentMethod' => 'required|string',
            'customerId' => ['nullable', Rule::exists('customers', 'id')->where('company_id', $companyId)],
            'cart' => 'required|array|min:1',
            'cart.*.id' => ['required', Rule::exists('products', 'id')->where('company_id', $companyId)],
            'cart.*.qty' => ['required', 'numeric', 'gt:0'],
        ]);

        // Anti-tampering : les montants (prix, TVA, remise, total) sont recalculés
        // côté serveur à partir des données produit faisant foi. On ignore tout
        // montant envoyé par le client.
        [$lines, $this->subtotal, $this->taxAmount, $this->discount, $this->total] = $this->recalculateCartServerSide();

        if (empty($lines)) {
            session()->flash('error', 'Le panier est vide ou invalide.');

            return;
        }

        $effectivePaid = (float) $this->paidAmount + (float) $this->secondaryAmount;

        if ($this->paymentMethod === 'gift_card' && $this->giftCard) {
            $giftAmount = min((float) $this->giftCard->balance, $this->total);
            $effectivePaid = (float) $this->paidAmount + $giftAmount;
        }

        if ($effectivePaid < $this->total) {
            session()->flash('error', 'Le montant total payé est inférieur au total de la vente.');

            return;
        }

        if ($this->paymentMethod === 'credit' && $this->customerId) {
            $customer = $this->customerForCompany($this->customerId);
            if ($customer && $customer->wouldExceedCredit($this->total - $effectivePaid)) {
                session()->flash('error', 'Ce client a atteint son plafond de crédit.');

                return;
            }
        }

        $walletAmount = 0;
        if ($this->paymentMethod === 'wallet') {
            $walletAmount += (float) $this->paidAmount;
        }
        if ($this->secondaryPaymentMethod === 'wallet') {
            $walletAmount += (float) $this->secondaryAmount;
        }
        if ($walletAmount > 0 && $this->customerId) {
            $customer = $this->customerForCompany($this->customerId);
            if (! $customer || $customer->balance < $walletAmount) {
                session()->flash('error', 'Solde portefeuille insuffisant.');

                return;
            }
        }

        DB::beginTransaction();
        try {
            $storeId = auth()->user()->store_id;
            $register = CashRegister::where('store_id', $storeId)
                ->where('company_id', $companyId)
                ->where('status', 'open')
                ->firstOrFail();

            $primaryPaid = (float) $this->paidAmount;
            $secondaryPaid = (float) $this->secondaryAmount;

            if ($this->paymentMethod === 'gift_card' && $this->giftCard) {
                $giftAmount = min((float) $this->giftCard->balance, $this->total);
                $this->giftCard->decrement('balance', $giftAmount);
                if ($this->giftCard->balance <= 0) {
                    $this->giftCard->update(['status' => 'exhausted']);
                }
                $primaryPaid = $giftAmount;
                $secondaryPaid = (float) $this->paidAmount;
            }

            $sale = Sale::create([
                'company_id' => $companyId,
                'store_id' => $storeId,
                'user_id' => auth()->id(),
                'customer_id' => $this->customerId ?: null,
                'reference' => Sale::generateReference(),
                'type' => 'retail',
                'status' => 'completed',
                'subtotal' => $this->subtotal,
                'tax_amount' => $this->taxAmount,
                'discount' => $this->discount,
                'total' => $this->total,
                'paid_amount' => $primaryPaid + $secondaryPaid,
                'change_amount' => max(0, $primaryPaid + $secondaryPaid - $this->total),
                'payment_method' => $this->paymentMethod,
                'payment_method_secondary' => $this->secondaryPaymentMethod ?: null,
                'payment_secondary_amount' => $this->secondaryPaymentMethod ? $secondaryPaid : null,
                'notes' => $this->notes,
                'sold_at' => now(),
            ]);

            foreach ($lines as $item) {
                $product = $item['product'];

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $item['name'],
                    'product_reference' => $item['reference'],
                    'unit' => $product?->unit_sale ?? 'piece',
                    'quantity' => $item['qty'],
                    'unit_price' => $item['price'],
                    'discount' => 0,
                    'tax_rate' => $item['tax_rate'] ?? 0,
                    'subtotal' => $item['subtotal'],
                ]);
                if ($product && $product->is_stockable) {
                    // Verrou pessimiste + re-vérification de disponibilité (anti-survente concurrente).
                    $product = Product::where('company_id', $companyId)
                        ->lockForUpdate()
                        ->findOrFail($product->id);
                    $stockQty = $product->convertToPurchaseQuantity($item['qty']);

                    if (! $negativeStock && $stockQty > $product->stock_quantity) {
                        throw new \RuntimeException("Stock insuffisant pour {$product->name}.");
                    }

                    $stockBefore = $product->stock_quantity;
                    $product->decrement('stock_quantity', $stockQty);

                    $storePivot = ProductStore::firstOrCreate(
                        ['product_id' => $product->id, 'store_id' => $storeId],
                        ['stock_quantity' => 0]
                    );
                    $pivotBefore = $storePivot->stock_quantity;
                    $storePivot->decrement('stock_quantity', $stockQty);

                    StockMovement::create([
                        'company_id' => $companyId,
                        'product_id' => $product->id,
                        'store_id' => $storeId,
                        'user_id' => auth()->id(),
                        'type' => 'sale',
                        'quantity' => -$stockQty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockBefore - $stockQty,
                        'unit_cost' => $product->purchase_price,
                        'reference_type' => 'sale',
                        'reference_id' => $sale->id,
                        'notes' => "Vente {$sale->reference}",
                    ]);
                }
            }

            // Deduct from customer wallet if wallet payment
            if ($this->paymentMethod === 'wallet' && $this->customerId && $primaryPaid > 0) {
                $this->customerForCompany($this->customerId)->decrement('balance', $primaryPaid);
            }
            if ($this->secondaryPaymentMethod === 'wallet' && $this->customerId && $secondaryPaid > 0) {
                $this->customerForCompany($this->customerId)->decrement('balance', $secondaryPaid);
            }

            // Enregistrer le mouvement de caisse si une caisse est ouverte
            $primaryMethod = $this->paymentMethod === 'gift_card' ? 'card' : $this->paymentMethod;
            $register->addMovement([
                'user_id' => auth()->id(),
                'type' => 'cash_sale',
                'direction' => 'in',
                'amount' => $primaryPaid + $secondaryPaid,
                'payment_method' => $primaryMethod === 'mixed' ? 'cash' : $primaryMethod,
                'description' => 'Vente POS '.$sale->reference,
                'reference' => $sale->reference,
                'sourceable_type' => Sale::class,
                'sourceable_id' => $sale->id,
            ]);

            if ($this->paymentMethod === 'mixed' && $this->secondaryPaymentMethod) {
                $register->addMovement([
                    'user_id' => auth()->id(),
                    'type' => 'cash_sale',
                    'direction' => 'in',
                    'amount' => $secondaryPaid,
                    'payment_method' => $this->secondaryPaymentMethod,
                    'description' => 'Vente POS '.$sale->reference.' (2e moyen)',
                    'reference' => $sale->reference,
                    'sourceable_type' => Sale::class,
                    'sourceable_id' => $sale->id,
                ]);
            }

            DB::commit();

            $this->lastSale = $sale->load('items');
            $this->saleCompleted = true;
            $this->showPaymentModal = false;
            $this->cart = [];
            $this->reset(['subtotal', 'taxAmount', 'discount', 'total', 'paidAmount', 'changeAmount', 'notes', 'customerId', 'barcode']);

            session()->flash('success', "Vente {$sale->reference} validée !");

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Erreur lors de la validation : '.$e->getMessage());
        }
    }

    public function returnSale($saleId)
    {
        abort_unless(auth()->user()->can('annuler ventes'), 403);

        $originalSale = Sale::where('company_id', auth()->user()->company_id)
            ->with('items.product')
            ->findOrFail($saleId);

        // Idempotence : une vente déjà remboursée/annulée ne peut pas l'être à nouveau.
        if (in_array($originalSale->status, ['refunded', 'cancelled'])) {
            session()->flash('error', 'Cette vente a déjà été remboursée ou annulée.');

            return;
        }

        DB::beginTransaction();
        try {
            $companyId = auth()->user()->company_id;
            $storeId = auth()->user()->store_id;
            $register = CashRegister::where('store_id', $storeId)
                ->where('company_id', $companyId)
                ->where('status', 'open')
                ->firstOrFail();

            $returnSale = Sale::create([
                'company_id' => $companyId,
                'store_id' => $storeId,
                'user_id' => auth()->id(),
                'customer_id' => $originalSale->customer_id,
                'reference' => 'RET-'.substr($originalSale->reference, -20),
                'type' => 'retail',
                'status' => 'completed',
                'subtotal' => -$originalSale->subtotal,
                'tax_amount' => -$originalSale->tax_amount,
                'discount' => 0,
                'total' => -$originalSale->total,
                'paid_amount' => -$originalSale->paid_amount,
                'change_amount' => 0,
                'payment_method' => 'cash',
                'notes' => "Retour de la vente {$originalSale->reference}",
                'sold_at' => now(),
            ]);

            foreach ($originalSale->items as $item) {
                SaleItem::create([
                    'sale_id' => $returnSale->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_reference' => $item->product_reference,
                    'unit' => $item->unit,
                    'quantity' => -$item->quantity,
                    'unit_price' => $item->unit_price,
                    'discount' => 0,
                    'tax_rate' => 0,
                    'subtotal' => -$item->subtotal,
                ]);

                $product = $item->product;
                if ($product && $product->is_stockable) {
                    $stockQty = $product->convertToPurchaseQuantity($item->quantity);
                    $stockBefore = $product->stock_quantity;
                    $product->increment('stock_quantity', $stockQty);

                    $storePivot = ProductStore::firstOrCreate(
                        ['product_id' => $product->id, 'store_id' => $storeId],
                        ['stock_quantity' => 0]
                    );
                    $storePivot->increment('stock_quantity', $stockQty);

                    StockMovement::create([
                        'company_id' => $companyId,
                        'product_id' => $product->id,
                        'store_id' => $storeId,
                        'user_id' => auth()->id(),
                        'type' => 'customer_return',
                        'quantity' => $stockQty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockBefore + $stockQty,
                        'unit_cost' => $product->purchase_price,
                        'reference_type' => 'sale',
                        'reference_id' => $returnSale->id,
                        'notes' => "Retour vente {$originalSale->reference}",
                    ]);
                }
            }

            $originalSale->update(['status' => 'refunded']);

            // Enregistrer le remboursement en caisse
            $register->addMovement([
                'user_id' => auth()->id(),
                'type' => 'customer_refund',
                'direction' => 'out',
                'amount' => abs($originalSale->paid_amount),
                'payment_method' => 'cash',
                'description' => 'Remboursement vente '.$originalSale->reference,
                'reference' => $originalSale->reference,
                'sourceable_type' => Sale::class,
                'sourceable_id' => $originalSale->id,
            ]);

            DB::commit();

            $this->lastSale = $returnSale->load('items');
            $this->saleCompleted = true;
            $this->cart = [];
            $this->reset(['subtotal', 'taxAmount', 'discount', 'total', 'paidAmount', 'changeAmount', 'notes', 'customerId']);

            session()->flash('success', 'Retour effectué. Stock réintégré.');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Erreur lors du retour : '.$e->getMessage());
        }
    }

    public function newSale()
    {
        $this->saleCompleted = false;
        $this->lastSale = null;
        $this->reset(['search', 'cart', 'subtotal', 'taxAmount', 'discount', 'total', 'paidAmount', 'changeAmount', 'notes', 'customerId', 'barcode']);
    }

    public function render()
    {
        $products = Product::where('company_id', auth()->user()->company_id)
            ->where('is_active', true)
            ->where('is_sellable', true)
            ->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('barcode', 'like', "%{$this->search}%")
                    ->orWhere('reference', 'like', "%{$this->search}%");
            })
            ->orderBy('name')
            ->take(24)
            ->get();

        return view('livewire.pages.pos.index', compact('products'))
            ->layout('layouts.app', ['header' => 'Point de vente']);
    }

    private function customerForCompany(int|string $id): ?Customer
    {
        return Customer::where('company_id', auth()->user()->company_id)->find($id);
    }
}
