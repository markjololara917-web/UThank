@extends('layouts.app')

@section('content')

<h3>Loan Details</h3>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Loan ID:</strong> {{ $loan->id }}</p>

        <p>
            <strong>Debtor:</strong>
            <a href="/debtor/{{ $loan->debtor->id }}">
                {{ $loan->debtor->name }}
            </a>
        </p>

        <p><strong>Type:</strong> {{ $loan->type }}</p>
        <p><strong>Terms:</strong> {{ $loan->terms }}</p>

        <p>
            <strong>Principal:</strong>
            {{ number_format($loan->principal, 2) }}
        </p>
    </div>
</div>

<h4>Recorded Payments</h4>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>Date</th>
            <th>OR No</th>
            <th>Payee</th>
            <th>Amount</th>
        </tr>
    </thead>

    <tbody>
        @forelse($loan->payments as $payment)
        <tr>
            <td>{{ $payment->date }}</td>
            <td>{{ $payment->or_no }}</td>
            <td>{{ $payment->payee }}</td>
            <td>{{ number_format($payment->amount, 2) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">
                No payments recorded.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<a href="/loans" class="btn btn-secondary">Back</a>

@endsection