<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrintController extends Controller
{
    public function prescription(Prescription $prescription): View
    {
        $prescription->load(['patient', 'doctor', 'appointment', 'items']);

        return view('prints.prescription', [
            'prescription' => $prescription,
        ]);
    }

    public function receipt(Request $request, Bill $bill): View
    {
        $bill->load(['patient', 'appointment.doctor', 'items']);
        $format = in_array($request->query('format'), ['a4', '80mm', '58mm'], true)
            ? $request->query('format')
            : '80mm';

        return view('prints.receipt', [
            'bill' => $bill,
            'format' => $format,
        ]);
    }
}
