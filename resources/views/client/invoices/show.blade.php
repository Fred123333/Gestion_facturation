@extends('layouts.app')
@section('title', $invoice->invoice_number)
@section('page-title', 'Facture ' . $invoice->invoice_number)

@section('content')
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('client.invoices.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-left"></i></a>
            <div class="d-flex align-items-center gap-2">
                <h2 class="h5 mb-0">{{ $invoice->invoice_number }}</h2>
                @include('partials.status', ['invoice' => $invoice])
            </div>
        </div>
        <a href="{{ route('client.invoices.download', $invoice) }}" class="btn btn-brand btn-sm"><i class="bi bi-download me-1"></i>Télécharger le PDF</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="text-muted-2 small text-uppercase mb-1">Émetteur</div>
                            <div class="fw-semibold">UBM SARL</div>
                            <div class="text-muted-2 small">Douala, Cameroun</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted-2 small text-uppercase mb-1">Facturé à</div>
                            <div class="fw-semibold">{{ $invoice->client->company_name ?? '—' }}</div>
                            <div class="text-muted-2 small">{{ $invoice->client?->city }}</div>
                        </div>
                    </div>
                    <hr>
                    <div class="row small">
                        <div class="col-4"><span class="text-muted-2">Émise le</span><br><strong>{{ optional($invoice->issue_date)->format('d/m/Y') }}</strong></div>
                        <div class="col-4"><span class="text-muted-2">Échéance</span><br><strong>{{ optional($invoice->due_date)->format('d/m/Y') ?? '—' }}</strong></div>
                        @if ($invoice->reference)<div class="col-4"><span class="text-muted-2">Objet</span><br><strong>{{ $invoice->reference }}</strong></div>@endif
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>Désignation</th><th class="text-end">Qté</th><th class="text-end">P.U.</th><th class="text-end">TVA</th><th class="text-end">Total HT</th></tr></thead>
                        <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td>{{ $item->description }}</td>
                                <td class="text-end tabular">{{ rtrim(rtrim(number_format($item->quantity, 2, ',', ' '), '0'), ',') }}</td>
                                <td class="text-end tabular">{{ money($item->unit_price) }}</td>
                                <td class="text-end tabular">{{ rtrim(rtrim(number_format($item->vat_rate, 2, ',', ' '), '0'), ',') }} %</td>
                                <td class="text-end tabular">{{ money($item->line_subtotal) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($invoice->notes)
                <div class="card mb-3"><div class="card-body">
                    <div class="text-muted-2 small text-uppercase mb-1">Notes</div>
                    <div style="white-space: pre-line;">{{ $invoice->notes }}</div>
                </div></div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <dl class="totals-list">
                        <div><dt>Sous-total HT</dt><dd class="tabular">{{ money($invoice->subtotal) }}</dd></div>
                        @if ($invoice->discount_total > 0)<div><dt>Remise</dt><dd class="tabular">− {{ money($invoice->discount_total) }}</dd></div>@endif
                        <div><dt>TVA</dt><dd class="tabular">{{ money($invoice->vat_total) }}</dd></div>
                        <div class="total-row"><dt>Total TTC</dt><dd class="tabular">{{ money($invoice->total) }}</dd></div>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between fw-semibold"><span>Reste à payer</span><span class="tabular">{{ money($invoice->balanceDue()) }}</span></div>
                </div>
            </div>
        </div>
    </div>
@endsection
