<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('debtor')->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function show($id)
    {
        $loan = Loan::with('debtor', 'payments')->findOrFail($id);

        return view('loans.show', compact('loan'));
    }
}