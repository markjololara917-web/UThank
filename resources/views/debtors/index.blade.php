@extends('layouts.app')

@section('content')

<h3>Debtors</h3>
<p>List of all debtors</p>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Credit Limit</th>
        </tr>
    </thead>

    <tbody>
        @foreach($debtors as $debtor)
        <tr>
            <td>{{ $debtor->id }}</td>
            <td>
                <a href="/debtor/{{ $debtor->id }}">
                    {{ $debtor->name }}
                </a>
            </td>
            <td>{{ $debtor->address }}</td>
            <td>{{ $debtor->phone }}</td>
            <td>{{ number_format($debtor->credit_limit, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $debtors->links() }}

@endsection