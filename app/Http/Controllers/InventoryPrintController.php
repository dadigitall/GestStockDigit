<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InventoryPrintController extends Controller
{
    public function print(Inventory $inventory)
    {
        abort_if($inventory->company_id !== auth()->user()->company_id, 403);

        $inventory->load(['items.product', 'items.store', 'items.lot', 'items.counter', 'items.decider', 'creator', 'validator', 'store', 'category']);

        return view('inventories.print', compact('inventory'));
    }

    public function exportCsv(Inventory $inventory): StreamedResponse
    {
        abort_if($inventory->company_id !== auth()->user()->company_id, 403);

        $inventory->load('items.product');
        $filename = "inventaire_{$inventory->reference}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($inventory) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Produit', 'Référence', 'Stock théorique', 'Stock physique', 'Écart', 'Valeur écart', 'Justification', 'Décision']);

            foreach ($inventory->items as $item) {
                fputcsv($handle, [
                    $item->product?->name ?? $item->product_name ?? 'N/A',
                    $item->product?->reference ?? '',
                    (float) ($item->theoretical_quantity ?? 0),
                    (float) ($item->physical_quantity ?? 0),
                    (float) ($item->discrepancy_quantity ?? 0),
                    (float) ($item->discrepancy_value ?? 0),
                    $item->justification ?? '',
                    $item->decision ?? '',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Total écart quantité', (float) $inventory->total_discrepancies]);
            fputcsv($handle, ['Total écart valeur', (float) $inventory->total_discrepancy_value]);

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function exportExcel(Inventory $inventory): StreamedResponse
    {
        abort_if($inventory->company_id !== auth()->user()->company_id, 403);

        $inventory->load('items.product');
        $companyName = auth()->user()->company->name ?? 'Entreprise';
        $filename = "inventaire_{$inventory->reference}.xls";
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $html = '<html xmlns:o="http://www.w3.org/TR/REC-html40" xmlns:x="urn:schemas-microsoft-com:office:excel">
            <head><meta charset="UTF-8">
            <!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Inventaire</x:Name></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->
            <style>td,th{padding:4px 8px;border:1px solid #ccc;font-size:11px;} th{background:#f0f0f0;font-weight:bold;}</style></head>
            <body>
            <h2>Inventaire ' . e($inventory->reference) . '</h2>
            <p>' . e($companyName) . ' — ' . ($inventory->store?->name ?? 'Tous magasins') . '</p>
            <table>
            <tr><th>Produit</th><th>Réf.</th><th>Théorique</th><th>Physique</th><th>Écart</th><th>Valeur</th><th>Justification</th><th>Décision</th></tr>';

        foreach ($inventory->items as $item) {
            $html .= '<tr>
                <td>' . e($item->product?->name ?? $item->product_name ?? 'N/A') . '</td>
                <td>' . e($item->product?->reference ?? '') . '</td>
                <td>' . number_format($item->theoretical_quantity ?? 0, 2, ',', ' ') . '</td>
                <td>' . number_format($item->physical_quantity ?? 0, 2, ',', ' ') . '</td>
                <td>' . number_format($item->discrepancy_quantity ?? 0, 2, ',', ' ') . '</td>
                <td>' . number_format($item->discrepancy_value ?? 0, 0, ',', ' ') . '</td>
                <td>' . e($item->justification ?? '') . '</td>
                <td>' . e($item->decision ?? '') . '</td>
            </tr>';
        }

        $html .= '</table><br>
            <strong>Total écart quantité :</strong> ' . number_format($inventory->total_discrepancies ?? 0, 2, ',', ' ') . '<br>
            <strong>Total écart valeur :</strong> ' . number_format($inventory->total_discrepancy_value ?? 0, 0, ',', ' ') . ' F
            </body></html>';

        return new StreamedResponse(function () use ($html) {
            echo $html;
        }, 200, $headers);
    }

    public function exportPdf(Inventory $inventory)
    {
        abort_if($inventory->company_id !== auth()->user()->company_id, 403);

        $inventory->load('items.product');
        $companyName = auth()->user()->company->name ?? 'Entreprise';
        $data = compact('inventory', 'companyName');

        $pdf = Pdf::loadView('inventories.export-pdf', $data);
        return $pdf->download("inventaire_{$inventory->reference}.pdf");
    }
}
