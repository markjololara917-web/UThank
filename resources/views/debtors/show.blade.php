@extends('layouts.app')

@section('content')

<h3>Debtor Details</h3>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>ID:</strong> {{ $debtor->id }}</p>
        <p><strong>Name:</strong> {{ $debtor->name }}</p>
        <p><strong>Address:</strong> {{ $debtor->address }}</p>
        <p><strong>Phone:</strong> {{ $debtor->phone }}</p>
        <p><strong>Credit Limit:</strong> {{ number_format($debtor->credit_limit, 2) }}</p>
    </div>
</div>

<h4>Loans</h4>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Terms</th>
            <th>Principal</th>
        </tr>
    </thead>

    <tbody>
        @forelse($debtor->loans as $loan)
        <tr>
            <td>
                <a href="/loans/{{ $loan->id }}">
                    {{ $loan->id }}
                </a>
            </td>
            <td>{{ $loan->type }}</td>
            <td>{{ $loan->terms }}</td>
            <td>{{ number_format($loan->principal, 2) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No loans found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<a href="/debtor" class="btn btn-secondary">Back</a>

@endsection