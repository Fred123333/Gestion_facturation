@extends('layouts.app')
@section('title', 'Modifier la facture')
@section('page-title', 'Modifier ' . $invoice->invoice_number)

@section('content')
    @include('accountant.invoices._form', [
        'action' => route('accountant.invoices.update', $invoice),
        'method' => 'PUT',
        'invoice' => $invoice,
    ])
@endsection
