<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketScanController extends Controller
{
    public function store(Request $request, $budgetId)
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'max:1240'],
        ]);
    }
}
