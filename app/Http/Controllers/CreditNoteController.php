<?php

namespace App\Http\Controllers;

use App\Models\LoadingOrder;
use Illuminate\Http\Request;

class CreditNoteController extends Controller
{
    public function print(LoadingOrder $order)
    {
        // Ensure the order belongs to the user's branch
        if ($order->branch_id !== auth()->user()->branch_id && !auth()->user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized access to this credit note.');
        }

        $order->load(['branch', 'customer', 'driver', 'items.product', 'salesRep']);

        // Generate ZATCA compliant TLV QR string (Simplified)
        $qrData = $this->generateZatcaQr(
            $order->branch->name,
            $order->branch->vat_number,
            $order->created_at->toIso8601String(),
            $order->total_amount,
            $order->vat_amount
        );

        return view('print.credit-note', compact('order', 'qrData'));
    }

    private function generateZatcaQr($seller, $vatNo, $timestamp, $total, $vatTotal)
    {
        // Reference implementation for ZATCA Phase 1 QR
        return base64_encode(
            $this->tlv(1, $seller) .
            $this->tlv(2, $vatNo) .
            $this->tlv(3, $timestamp) .
            $this->tlv(4, $total) .
            $this->tlv(5, $vatTotal)
        );
    }

    private function tlv($tag, $value)
    {
        return chr($tag) . chr(strlen($value)) . $value;
    }
}
