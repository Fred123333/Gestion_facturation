{{--
    Formulaire de facture partagé (création / édition).
    Variables attendues : $action, $method ('POST'|'PUT'), $clients, $products, $invoice (optionnel).
--}}
@php
    $invoice = $invoice ?? null;
    $oldItems = old('items');
    if ($oldItems) {
        $rows = $oldItems;
    } elseif ($invoice && $invoice->items->count()) {
        $rows = $invoice->items->map(fn ($i) => [
            'product_id'    => $i->product_id,
            'description'   => $i->description,
            'quantity'      => $i->quantity + 0,
            'unit_price'    => (int) $i->unit_price,
            'vat_rate'      => $i->vat_rate + 0,
            'discount_rate' => $i->discount_rate + 0,
        ])->all();
    } else {
        $rows = [['product_id' => '', 'description' => '', 'quantity' => 1, 'unit_price' => 0, 'vat_rate' => 19.25, 'discount_rate' => 0]];
    }
@endphp

<form method="POST" action="{{ $action }}" id="invoiceForm">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Détails de la facture</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 mb-2">
                            <label class="form-label" for="client_id">Client <span class="text-danger">*</span></label>
                            <select id="client_id" name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                                <option value="">Choisir un client…</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" @selected(old('client_id', $invoice->client_id ?? '') == $client->id)>{{ $client->company_name }}</option>
                                @endforeach
                            </select>
                            @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label" for="reference">Référence (objet)</label>
                            <input id="reference" name="reference" value="{{ old('reference', $invoice->reference ?? '') }}" class="form-control" placeholder="Ex. Prestation conseil – Mars">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label" for="issue_date">Date d’émission <span class="text-danger">*</span></label>
                            <input id="issue_date" type="date" name="issue_date" value="{{ old('issue_date', optional($invoice->issue_date ?? now())->format('Y-m-d')) }}" class="form-control @error('issue_date') is-invalid @enderror" required>
                            @error('issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label" for="due_date">Échéance</label>
                            <input id="due_date" type="date" name="due_date" value="{{ old('due_date', optional($invoice->due_date ?? null)->format('Y-m-d')) }}" class="form-control @error('due_date') is-invalid @enderror">
                            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Lignes de facturation</span>
                    <button type="button" class="btn btn-soft btn-sm" id="addRow"><i class="bi bi-plus-lg me-1"></i>Ajouter une ligne</button>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle invoice-lines">
                        <thead>
                            <tr>
                                <th style="min-width:220px;">Désignation</th>
                                <th style="width:90px;">Qté</th>
                                <th style="width:140px;">P.U. (FCFA)</th>
                                <th style="width:90px;">TVA %</th>
                                <th style="width:90px;">Remise %</th>
                                <th class="text-end" style="width:130px;">Total HT</th>
                                <th style="width:40px;"></th>
                            </tr>
                        </thead>
                        <tbody id="lineRows">
                            {{-- Les lignes sont injectées par JS au chargement --}}
                        </tbody>
                    </table>
                </div>
                @error('items')<div class="text-danger small px-3 py-2">{{ $message }}</div>@enderror
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <label class="form-label" for="notes">Notes / conditions</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Conditions de règlement, mentions particulières…">{{ old('notes', $invoice->notes ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3" style="position: sticky; top: 88px;">
                <div class="card-header">Récapitulatif</div>
                <div class="card-body">
                    <dl class="totals-list">
                        <div><dt>Sous-total HT</dt><dd id="sumSubtotal" class="tabular">—</dd></div>
                        <div><dt>Remise</dt><dd id="sumDiscount" class="tabular">—</dd></div>
                        <div><dt>TVA</dt><dd id="sumVat" class="tabular">—</dd></div>
                        <div class="total-row"><dt>Total TTC</dt><dd id="sumTotal" class="tabular">—</dd></div>
                    </dl>

                    <div class="mb-3">
                        <label class="form-label" for="status">Statut à l’enregistrement</label>
                        <select id="status" name="status" class="form-select">
                            <option value="draft" @selected(old('status', $invoice->status ?? 'draft') === 'draft')>Brouillon</option>
                            <option value="sent" @selected(old('status', $invoice->status ?? '') === 'sent')>Envoyer au client</option>
                        </select>
                        <div class="form-text">« Envoyer » notifie le client par e-mail.</div>
                    </div>

                    <button class="btn btn-brand w-100">{{ $invoice ? 'Mettre à jour' : 'Enregistrer la facture' }}</button>
                    <a href="{{ route('accountant.invoices.index') }}" class="btn btn-soft w-100 mt-2">Annuler</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    const PRODUCTS = @json($products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (int) $p->unit_price, 'vat' => $p->default_vat_rate + 0]));
    const INITIAL_ROWS = @json($rows);

    const fmt = n => new Intl.NumberFormat('fr-FR').format(Math.round(n)) + ' FCFA';
    const tbody = document.getElementById('lineRows');

    function productOptions(selected) {
        let opts = '<option value="">— Saisie libre —</option>';
        PRODUCTS.forEach(p => {
            opts += `<option value="${p.id}" ${String(p.id) === String(selected) ? 'selected' : ''}>${p.name}</option>`;
        });
        return opts;
    }

    function rowTemplate(i, data = {}) {
        return `
        <tr class="line-row">
            <td>
                <select class="form-select form-select-sm mb-1 product-select" name="items[${i}][product_id]" data-i="${i}">${productOptions(data.product_id)}</select>
                <input class="form-control form-control-sm desc" name="items[${i}][description]" value="${(data.description || '').replace(/"/g,'&quot;')}" placeholder="Désignation" required>
            </td>
            <td><input type="number" step="0.01" min="0.01" class="form-control form-control-sm qty" name="items[${i}][quantity]" value="${data.quantity ?? 1}" required></td>
            <td><input type="number" step="1" min="0" class="form-control form-control-sm price" name="items[${i}][unit_price]" value="${data.unit_price ?? 0}" required></td>
            <td><input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm vat" name="items[${i}][vat_rate]" value="${data.vat_rate ?? 19.25}" required></td>
            <td><input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm disc" name="items[${i}][discount_rate]" value="${data.discount_rate ?? 0}"></td>
            <td class="text-end tabular line-ht">—</td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-soft text-danger remove-row"><i class="bi bi-x-lg"></i></button></td>
        </tr>`;
    }

    let counter = 0;
    function addRow(data) {
        const wrap = document.createElement('tbody');
        wrap.innerHTML = rowTemplate(counter, data || {});
        tbody.appendChild(wrap.firstElementChild);
        counter++;
        recalc();
    }

    function recalc() {
        let subtotal = 0, discount = 0, vat = 0;
        tbody.querySelectorAll('.line-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;
            const vatR = parseFloat(row.querySelector('.vat').value) || 0;
            const discR = parseFloat(row.querySelector('.disc').value) || 0;
            const gross = qty * price;
            const lineDisc = gross * discR / 100;
            const ht = gross - lineDisc;
            const lineVat = ht * vatR / 100;
            subtotal += gross;
            discount += lineDisc;
            vat += lineVat;
            row.querySelector('.line-ht').textContent = fmt(ht);
        });
        document.getElementById('sumSubtotal').textContent = fmt(subtotal);
        document.getElementById('sumDiscount').textContent = '− ' + fmt(discount);
        document.getElementById('sumVat').textContent = fmt(vat);
        document.getElementById('sumTotal').textContent = fmt(subtotal - discount + vat);
    }

    // Délégation d'événements
    tbody.addEventListener('input', recalc);
    tbody.addEventListener('change', e => {
        if (e.target.classList.contains('product-select')) {
            const p = PRODUCTS.find(p => String(p.id) === e.target.value);
            const row = e.target.closest('.line-row');
            if (p) {
                row.querySelector('.desc').value = p.name;
                row.querySelector('.price').value = p.price;
                row.querySelector('.vat').value = p.vat;
                recalc();
            }
        }
    });
    tbody.addEventListener('click', e => {
        if (e.target.closest('.remove-row')) {
            if (tbody.querySelectorAll('.line-row').length > 1) {
                e.target.closest('.line-row').remove();
            } else {
                alert('Une facture doit comporter au moins une ligne.');
            }
            recalc();
        }
    });
    document.getElementById('addRow').addEventListener('click', () => addRow());

    // Initialisation
    INITIAL_ROWS.forEach(r => addRow(r));
</script>
@endpush
