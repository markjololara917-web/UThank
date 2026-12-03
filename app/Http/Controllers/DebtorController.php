<?php

namespace App\Http\Controllers;

use App\Models\Debtor;

class DebtorController extends Controller
{
    public function index()
    {
        $debtors = Debtor::paginate(10);

        return view('debtors.index', compact('debtors'));
    }

    public function show($id)
    {
        $debtor = Debtor::with('loans')->findOrFail($id);

        return view('debtors.show', compact('debtor'));
    }
}