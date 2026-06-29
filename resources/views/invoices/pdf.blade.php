<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        /* dompdf : pas de polices externes ni de CDN — CSS embarqué uniquement. */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .sheet { padding: 32px 36px; }

        .header { width: 100%; border-bottom: 2px solid #16335B; padding-bottom: 16px; margin-bottom: 24px; }
        .header td { vertical-align: top; }
        .brand-name { font-size: 22px; font-weight: bold; color: #16335B; letter-spacing: .5px; }
        .brand-sub { font-size: 10px; color: #6b7280; margin-top: 2px; }
        .doc-title { font-size: 20px; font-weight: bold; color: #16335B; text-align: right; }
        .doc-number { font-size: 12px; color: #2563EB; text-align: right; margin-top: 4px; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .b-draft { background:#eef2f7; color:#475569; }
        .b-sent { background:#e0edff; color:#1d4ed8; }
        .b-paid { background:#dcfce7; color:#15803d; }
        .b-unpaid { background:#fef3c7; color:#b45309; }
        .b-overdue { background:#fee2e2; color:#b91c1c; }
        .b-cancelled { background:#f1f5f9; color:#64748b; }

        .parties { width: 100%; margin-bottom: 24px; }
        .parties td { vertical-align: top; width: 50%; padding-right: 16px; }
        .label { font-size: 9px; text-transform: uppercase; letter-spacing: .5px; color: #9ca3af; margin-bottom: 4px; }
        .party-name { font-weight: bold; font-size: 13px; }
        .muted { color: #6b7280; }
        .meta { width: 100%; margin-bottom: 20px; background: #f8fafc; border-radius: 6px; }
        .meta td { padding: 8px 12px; font-size: 11px; }
        .meta .k { color: #6b7280; }

        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th { background: #16335B; color: #fff; font-size: 10px; text-transform: uppercase; padding: 8px 10px; text-align: left; }
        table.items th.r, table.items td.r { text-align: right; }
        table.items td { padding: 8px 10px; border-bottom: 1px solid #eef2f7; font-size: 11px; }

        .totals { width: 45%; margin-left: 55%; }
        .totals td { padding: 5px 10px; font-size: 11px; }
        .totals .k { color: #6b7280; }
        .totals .v { text-align: right; }
        .totals .grand td { border-top: 2px solid #16335B; font-weight: bold; font-size: 13px; color: #16335B; padding-top: 8px; }

        .notes { margin-top: 24px; font-size: 11px; }
        .notes .label { margin-bottom: 4px; }
        .footer { margin-top: 36px; border-top: 1px solid #e5e7eb; padding-top: 12px; font-size: 9px; color: #9ca3af; text-align: center; }
        .paid-stamp { color: #15803d; font-weight: bold; }
    </style>
</head>
<body>
@php
    $badgeMap = [
        'draft' => ['b-draft', 'Brouillon'], 'sent' => ['b-sent', 'Envoyée'],
        'paid' => ['b-paid', 'Payée'], 'unpaid' => ['b-unpaid', 'Impayée'],
        'overdue' => ['b-overdue', 'En retard'], 'cancelled' => ['b-cancelled', 'Annulée'],
    ];
    [$bCls, $bLabel] = $badgeMap[$invoice->status] ?? ['b-draft', $invoice->status];
@endphp
<div class="sheet">
    {{-- En-tête : remplacez « UBM SARL » par votre logo officiel si besoin --}}
    <table class="header">
        <tr>
            <td>
                <div class="brand-name">UBM SARL</div>
                <div class="brand-sub">Douala · Cameroun · contact@ubm-sarl.cm</div>
            </td>
            <td>
                <div class="doc-title">FACTURE</div>
                <div class="doc-number">{{ $invoice->invoice_number }}</div>
                <div style="text-align:right; margin-top:6px;"><span class="badge {{ $bCls }}">{{ $bLabel }}</span></div>
            </td>
        </tr>
    </table>

    <table class="parties">
        <tr>
            <td>
                <div class="label">Émetteur</div>
                <div class="party-name">UBM SARL</div>
                <div class="muted">Douala, Cameroun</div>
                <div class="muted">contact@ubm-sarl.cm</div>
            </td>
            <td>
                <div class="label">Facturé à</div>
                <div class="party-name">{{ $invoice->client->company_name ?? '—' }}</div>
                @if ($invoice->client?->contact_name)<div class="muted">{{ $invoice->client->contact_name }}</div>@endif
                @if ($invoice->client?->address)<div class="muted">{{ $invoice->client->address }}</div>@endif
                <div class="muted">{{ $invoice->client?->city }}{{ $invoice->client?->country ? ', '.$invoice->client->country : '' }}</div>
                @if ($invoice->client?->tax_number)<div class="muted">N° contribuable : {{ $invoice->client->tax_number }}</div>@endif
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td><span class="k">Date d’émission :</span> {{ optional($invoice->issue_date)->format('d/m/Y') }}</td>
            <td><span class="k">Échéance :</span> {{ optional($invoice->due_date)->format('d/m/Y') ?? '—' }}</td>
            @if ($invoice->reference)<td><span class="k">Objet :</span> {{ $invoice->reference }}</td>@endif
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Désignation</th>
                <th class="r">Qté</th>
                <th class="r">P.U.</th>
                <th class="r">TVA</th>
                <th class="r">Remise</th>
                <th class="r">Total HT</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($invoice->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td class="r">{{ rtrim(rtrim(number_format($item->quantity, 2, ',', ' '), '0'), ',') }}</td>
                <td class="r">{{ money($item->unit_price) }}</td>
                <td class="r">{{ rtrim(rtrim(number_format($item->vat_rate, 2, ',', ' '), '0'), ',') }} %</td>
                <td class="r">{{ $item->discount_rate > 0 ? rtrim(rtrim(number_format($item->discount_rate, 2, ',', ' '), '0'), ',').' %' : '—' }}</td>
                <td class="r">{{ money($item->line_subtotal) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td class="k">Sous-total HT</td><td class="v">{{ money($invoice->subtotal) }}</td></tr>
        @if ($invoice->discount_total > 0)
            <tr><td class="k">Remise</td><td class="v">− {{ money($invoice->discount_total) }}</td></tr>
        @endif
        <tr><td class="k">TVA</td><td class="v">{{ money($invoice->vat_total) }}</td></tr>
        <tr class="grand"><td>Total TTC</td><td class="v">{{ money($invoice->total) }}</td></tr>
        @if ($invoice->amountPaid() > 0)
            <tr><td class="k">Encaissé</td><td class="v paid-stamp">{{ money($invoice->amountPaid()) }}</td></tr>
            <tr><td class="k">Reste à payer</td><td class="v">{{ money($invoice->balanceDue()) }}</td></tr>
        @endif
    </table>

    @if ($invoice->notes)
        <div class="notes">
            <div class="label">Notes</div>
            <div>{!! nl2br(e($invoice->notes)) !!}</div>
        </div>
    @endif

    <div class="footer">
        Facture générée par UBM Facturation · Montants exprimés en francs CFA (XAF).
        Merci de votre confiance.
    </div>
</div>
</body>
</html>
