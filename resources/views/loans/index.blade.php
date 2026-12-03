@extends('layouts.app')

@section('content')

<h3>Loans</h3>
<p>List of all loans</p>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Debtor Name</th>
            <th>Type</th>
            <th>Terms</th>
            <th>Principal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($loans as $loan)
        <tr>
            <td>
                <a href="/loans/{{ $loan->id }}">
                    {{ $loan->id }}
                </a>
            </td>
            <td>{{ $loan->debtor->name }}</td>
            <td>{{ $loan->type }}</td>
            <td>{{ $loan->terms }}</td>
            <td>{{ number_format($loan->principal, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $loans->links() }}

@endsection