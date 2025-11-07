<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function report1($pid)
    {
        // Ambil data pembayaran beserta relasinya
        $payment = Payment::with(['enrollment.student', 'enrollment.batch'])->findOrFail($pid);

        // Buat instance Dompdf
        $pdf = App::make('dompdf.wrapper');

        // Bangun HTML untuk isi PDF
        $print  = "<div style='margin:20px; padding:20px; font-family:sans-serif;'>";
        $print .= "<h1 align='center'>Payment Receipt</h1>";
        $print .= "<hr/>";
        $print .= "<p>Receipt No : <b>{$pid}</b></p>";
        $print .= "<p>Date : <b>{$payment->paid_date}</b></p>";
        $print .= "<p>Enrollment No : <b>{$payment->enrollment->enroll_no}</b></p>";
        $print .= "<p>Student Name : <b>{$payment->enrollment->student->name}</b></p>";
        $print .= "<hr/>";
        $print .= "<table style='width:100%; border-collapse:collapse;'>";
        $print .= "<tr><th align='left'>Description</th><th align='right'>Amount</th></tr>";
        $print .= "<tr>";
        $print .= "<td><h3>{$payment->enrollment->batch->name}</h3></td>";
        $print .= "<td align='right'><h3>{$payment->amount}</h3></td>";
        $print .= "</tr>";
        $print .= "</table>";
        $print .= "<hr/>";
        $print .= "<p>Printed By: <b>" . Auth::user()->name . "</b></p>";
        $print .= "<p>Printed Date: <b>" . date('Y-m-d') . "</b></p>";
        $print .= "</div>";

        // Load HTML ke PDF
        $pdf->loadHTML($print);

        // Return output PDF
        return $pdf->stream('payment_receipt.pdf');
    }
}
