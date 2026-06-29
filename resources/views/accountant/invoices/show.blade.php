@extends('layouts.app')
@section('title', $invoice->invoice_number)
@section('page-title', 'Facture ' . $invoice->invoice_number)

@php $readonly = $readonly ?? false; @endphp

@section('content')
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ $readonly ? route('admin.invoices.index') : route('accountant.invoices.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-left"></i></a>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h2 class="h5 mb-0">{{ $invoice->invoice_number }}</h2>
                    @include('partials.status', ['invoice' => $invoice])
                </div>
                @if ($invoice->reference)<div class="text-muted-2 small">{{ $invoice->reference }}</div>@endif
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ $readonly ? '#' : route('accountant.invoices.download', $invoice) }}" class="btn btn-soft btn-sm @if($readonly) disabled @endif"><i class="bi bi-download me-1"></i>PDF</a>
            @unless ($readonly)
                <a href="{{ route('accountant.invoices.pdf', $invoice) }}" target="_blank" class="btn btn-soft btn-sm"><i class="bi bi-printer me-1"></i>Imprimer</a>
                @if ($invoice->isEditable())
                    <a href="{{ route('accountant.invoices.edit', $invoice) }}" class="btn btn-soft btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
                @endif

                <div class="dropdown">
                    <button class="btn btn-brand btn-sm dropdown-toggle" data-bs-toggle="dropdown">Actions</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if ($invoice->status === \App\Models\Invoice::DRAFT)
                            <li><form method="POST" action="{{ route('accountant.invoices.send', $invoice) }}">@csrf<button class="dropdown-item"><i class="bi bi-send me-2"></i>Envoyer au client</button></form></li>
                        @else
                            <li><form method="POST" action="{{ route('accountant.invoices.email', $invoice) }}">@csrf<button class="dropdown-item"><i class="bi bi-envelope me-2"></i>Renvoyer par e-mail</button></form></li>
                        @endif
                        @if ($invoice->status !== \App\Models\Invoice::PAID)
                            <li><form method="POST" action="{{ route('accountant.invoices.mark-paid', $invoice) }}">@csrf<button class="dropdown-item"><i class="bi bi-check2-circle me-2"></i>Marquer payée</button></form></li>
                        @else
                            <li><form method="POST" action="{{ route('accountant.invoices.mark-unpaid', $invoice) }}">@csrf<button class="dropdown-item"><i class="bi bi-arrow-counterclockwise me-2"></i>Marquer impayée</button></form></li>
                        @endif
                        @if ($invoice->status !== \App\Models\Invoice::CANCELLED)
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="POST" action="{{ route('accountant.invoices.cancel', $invoice) }}" onsubmit="return confirm('Annuler cette facture ?')">@csrf<button class="dropdown-item text-danger"><i class="bi bi-x-octagon me-2"></i>Annuler la facture</button></form></li>
                        @endif
                        @if ($invoice->isEditable())
                            <li><form method="POST" action="{{ route('accountant.invoices.destroy', $invoice) }}" onsubmit="return confirm('Supprimer définitivement cette facture ?')">@csrf @method('DELETE')<button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Supprimer</button></form></li>
                        @endif
                    </ul>
                </div>
            @endunless
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            {{-- En-tête émetteur / client --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="text-muted-2 small text-uppercase mb-1">Émetteur</div>
                            <div class="fw-semibold">UBM SARL</div>
                            <div class="text-muted-2 small">Douala, Cameroun</div>
                            <div class="text-muted-2 small">contact@ubm-sarl.cm</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted-2 small text-uppercase mb-1">Facturé à</div>
                            <div class="fw-semibold">{{ $invoice->client->company_name ?? '—' }}</div>
                            @if ($invoice->client?->contact_name)<div class="text-muted-2 small">{{ $invoice->client->contact_name }}</div>@endif
                            @if ($invoice->client?->address)<div class="text-muted-2 small">{{ $invoice->client->address }}</div>@endif
                            <div class="text-muted-2 small">{{ $invoice->client?->city }}{{ $invoice->client?->country ? ', '.$invoice->client->country : '' }}</div>
                            @if ($invoice->client?->tax_number)<div class="text-muted-2 small">N° contribuable : {{ $invoice->client->tax_number }}</div>@endif
                        </div>
                    </div>
                    <hr>
                    <div class="row small">
                        <div class="col-4"><span class="text-muted-2">Émise le</span><br><strong>{{ optional($invoice->issue_date)->format('d/m/Y') }}</strong></div>
                        <div class="col-4"><span class="text-muted-2">Échéance</span><br><strong>{{ optional($invoice->due_date)->format('d/m/Y') ?? '—' }}</strong></div>
                        <div class="col-4"><span class="text-muted-2">Émetteur</span><br><strong>{{ $invoice->author->name ?? '—' }}</strong></div>
                    </div>
                </div>
            </div>

            {{-- Lignes --}}
            <div class="card mb-3">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>Désignation</th><th class="text-end">Qté</th><th class="text-end">P.U.</th><th class="text-end">TVA</th><th class="text-end">Remise</th><th class="text-end">Total HT</th></tr></thead>
                        <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td>{{ $item->description }}</td>
                                <td class="text-end tabular">{{ rtrim(rtrim(number_format($item->quantity, 2, ',', ' '), '0'), ',') }}</td>
                                <td class="text-end tabular">{{ money($item->unit_price) }}</td>
                                <td class="text-end tabular">{{ rtrim(rtrim(number_format($item->vat_rate, 2, ',', ' '), '0'), ',') }} %</td>
                                <td class="text-end tabular">{{ $item->discount_rate > 0 ? rtrim(rtrim(number_format($item->discount_rate, 2, ',', ' '), '0'), ',').' %' : '—' }}</td>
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
            {{-- Totaux --}}
            <div class="card mb-3">
                <div class="card-body">
                    <dl class="totals-list">
                        <div><dt>Sous-total HT</dt><dd class="tabular">{{ money($invoice->subtotal) }}</dd></div>
                        @if ($invoice->discount_total > 0)<div><dt>Remise</dt><dd class="tabular">− {{ money($invoice->discount_total) }}</dd></div>@endif
                        <div><dt>TVA</dt><dd class="tabular">{{ money($invoice->vat_total) }}</dd></div>
                        <div class="total-row"><dt>Total TTC</dt><dd class="tabular">{{ money($invoice->total) }}</dd></div>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between small"><span class="text-muted-2">Encaissé</span><span class="tabular">{{ money($invoice->amountPaid()) }}</span></div>
                    <div class="d-flex justify-content-between fw-semibold mt-1"><span>Reste à payer</span><span class="tabular">{{ money($invoice->balanceDue()) }}</span></div>
                </div>
            </div>

            {{-- Paiements --}}
            <div class="card mb-3">
                <div class="card-header">Paiements</div>
                <div class="card-body">
                    @forelse ($invoice->payments as $payment)
                        <div class="d-flex justify-content-between align-items-start mb-2 pb-2 border-bottom">
                            <div>
                                <div class="fw-semibold tabular">{{ money($payment->amount) }}</div>
                                <div class="text-muted-2 small">{{ $payment->methodLabel() }} · {{ optional($payment->paid_at)->format('d/m/Y') }}</div>
                                @if ($payment->reference)<div class="text-muted-2" style="font-size:.75rem;">Réf. {{ $payment->reference }}</div>@endif
                            </div>
                            @unless ($readonly)
                                <form method="POST" action="{{ route('accountant.payments.destroy', [$invoice, $payment]) }}" onsubmit="return confirm('Supprimer ce paiement ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft text-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            @endunless
                        </div>
                    @empty
                        <div class="text-muted-2 small">Aucun paiement enregistré.</div>
                    @endforelse

                    @if (! $readonly && $invoice->balanceDue() > 0 && $invoice->status !== \App\Models\Invoice::CANCELLED)
                        <hr>
                        <form method="POST" action="{{ route('accountant.payments.store', $invoice) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small" for="amount">Montant (FCFA)</label>
                                <input id="amount" type="number" step="1" min="1" name="amount" value="{{ (int) $invoice->balanceDue() }}" class="form-control form-control-sm @error('amount') is-invalid @enderror" required>
                                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="row g-2">
                                <div class="col-6 mb-2">
                                    <label class="form-label small" for="paid_at">Date</label>
                                    <input id="paid_at" type="date" name="paid_at" value="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label small" for="method">Mode</label>
                                    <select id="method" name="method" class="form-select form-select-sm" required>
                                        @foreach (\App\Models\Payment::METHODS as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small" for="reference">Référence (optionnel)</label>
                                <input id="reference" name="reference" class="form-control form-control-sm" placeholder="N° transaction…">
                            </div>
                            <button class="btn btn-brand btn-sm w-100"><i class="bi bi-plus-lg me-1"></i>Enregistrer le paiement</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
