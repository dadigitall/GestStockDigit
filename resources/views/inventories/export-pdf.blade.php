<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventaire {{ $inventory->reference }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h2 { text-align: center; margin-bottom: 5px; }
        .info { text-align: center; color: #666; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 4px 6px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .summary { margin-top: 15px; font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Inventaire {{ $inventory->reference }}</h2>
    <div class="info">
        {{ $companyName }} —
        {{ $inventory->store?->name ?? 'Tous magasins' }} —
        {{ ucfirst($inventory->type) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Réf.</th>
                <th class="text-right">Théorique</th>
                <th class="text-right">Physique</th>
                <th class="text-right">Écart</th>
                <th class="text-right">Valeur</th>
                <th>Justification</th>
                <th>Décision</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inventory->items as $item)
            <tr>
                <td>{{ $item->product?->name ?? $item->product_name ?? 'N/A' }}</td>
                <td>{{ $item->product?->reference ?? '' }}</td>
                <td class="text-right">{{ number_format($item->theoretical_quantity ?? 0, 2, ',', ' ') }}</td>
                <td class="text-right">{{ number_format($item->physical_quantity ?? 0, 2, ',', ' ') }}</td>
                <td class="text-right">{{ number_format($item->discrepancy_quantity ?? 0, 2, ',', ' ') }}</td>
                <td class="text-right">{{ number_format($item->discrepancy_value ?? 0, 0, ',', ' ') }} F</td>
                <td>{{ $item->justification ?? '' }}</td>
                <td>{{ $item->decision ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p>Total écart quantité : {{ number_format($inventory->total_discrepancies ?? 0, 2, ',', ' ') }}</p>
        <p>Total écart valeur : {{ number_format($inventory->total_discrepancy_value ?? 0, 0, ',', ' ') }} F</p>
    </div>
</body>
</html>
