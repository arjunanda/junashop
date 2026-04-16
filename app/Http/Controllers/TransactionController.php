<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Dummy Data
        $transactions = [
            [
                'id' => 'TRX-123456',
                'title' => 'Mobile Legends 50D',
                'date' => '2026-04-15 10:30',
                'amount' => 15600,
                'status' => 'success',
            ],
            [
                'id' => 'TRX-123457',
                'title' => 'Genshin Impact Genesis',
                'date' => '2026-04-14 15:45',
                'amount' => 145000,
                'status' => 'pending',
            ],
        ];

        return Inertia::render('Transactions', [
            'transactions' => $transactions
        ]);
    }
}
