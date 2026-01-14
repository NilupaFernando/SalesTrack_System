<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\PaymentDetail;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf; // Add this import for PDF generation

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id(); // Get the authenticated user's ID

        // Fetch invoices assigned to the user, including shop address and phone
        $invoices = Invoice::where('user_id', $userId)
            ->with(['shop:id,name,address,phone']) // Include related shop data with address and phone
            ->get();

        // Filter invoices: show all except completed invoices not from today
        $today = now()->format('Y-m-d');
        $filteredInvoices = $invoices->filter(function ($invoice) use ($today) {
            if ($invoice->status === 'completed') {
                return $invoice->created_at->format('Y-m-d') === $today;
            }
            return true;
        });

        // Calculate stats based on all invoices
        $totalInvoices = $invoices->count(); // Calculate total invoices
        $pendingCount = $invoices->where('status', 'pending')->count();
        $completeCount = $invoices->where('status', 'completed')->count();
        $partialCount = $invoices->where('status', 'partial')->count(); // Add partial count

        // Calculate total revenue as the sum of all invoice total_price for the user
        $totalRevenue = $invoices->sum('total_price');

        // Calculate total net revenue: sum of subtotal minus sum of advance
        $totalNetRevenue = $invoices->sum('subtotal');

        // Calculate total advance: sum of all advances for the user
        $totalAdvance = $invoices->sum('advance');

        // Ensure values are not null (should be 0 if no invoices)
        $totalRevenue = $totalRevenue ?? 0;
        $totalNetRevenue = $totalNetRevenue ?? 0;
        $totalAdvance = $totalAdvance ?? 0;

        // Pass filtered invoices to the view
        return view('user.dashboard', compact(
            'totalInvoices',
            'pendingCount',
            'completeCount',
            'partialCount', // Pass partial count to the view
            'totalRevenue',
            'totalNetRevenue',
            'totalAdvance',
            'filteredInvoices' // Use filteredInvoices instead of invoices
        ));
    }

    public function completeOrder(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $paymentAmount = $request->input('paymentAmount');
        $paymentMethod = $request->input('paymentMethod');
        $chequeNumber = $request->input('chequeNumber');
        $chequeDate = $request->input('chequeDate');

        if ($paymentAmount <= 0) {
            return response()->json(['success' => false, 'message' => 'Invalid payment amount.']);
        }

        // Update the advance column
        $invoice->advance += $paymentAmount;

        // Recalculate the total price
        $invoice->total_price = $invoice->subtotal - $invoice->advance;

        // Update the status based on the advance amount
        if ($invoice->advance >= $invoice->subtotal) {
            $invoice->status = 'completed';
            $invoice->advance = $invoice->subtotal; // Ensure advance does not exceed subtotal
        } else {
            $invoice->status = 'partial';
        }

        $invoice->save();

        // Save payment details
        $paymentDetail = PaymentDetail::create([
            'invoice_id' => $invoice->id,
            'payment_method' => $paymentMethod,
            'cheque_number' => $paymentMethod === 'cheque' ? $chequeNumber : null,
            'cheque_date' => $paymentMethod === 'cheque' ? $chequeDate : null,
            'amount' => $paymentAmount,
        ]);

        // --- Notification Logic ---
        $shop = $invoice->shop;
        if ($shop && $shop->notification_method && $shop->notification_value) {
            $message = "Advance payment of Rs.{$paymentAmount} received for Invoice #{$invoice->invoice_number}. Status: {$invoice->status}.";
            try {
                if ($shop->notification_method === 'sms') {
                    // Send SMS via Twilio
                    $twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));
                    $twilio->messages->create(
                        $shop->notification_value, // phone number
                        [
                            'from' => config('services.twilio.from'),
                            'body' => $message
                        ]
                    );
                } elseif ($shop->notification_method === 'whatsapp') {
                    // Send WhatsApp via Twilio
                    $twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));
                    $twilio->messages->create(
                        'whatsapp:' . $shop->notification_value,
                        [
                            'from' => config('services.twilio.whatsapp_from'),
                            'body' => $message
                        ]
                    );
                } elseif ($shop->notification_method === 'email') {
                    // Send Email via Laravel Mail
                    Mail::raw($message, function ($mail) use ($shop) {
                        $mail->to($shop->notification_value)
                             ->subject('Advance Payment Notification');
                    });
                }
            } catch (\Exception $e) {
                \Log::error('Notification send failed', ['error' => $e->getMessage()]);
                // Optionally, you can return a warning but don't fail the payment update
            }
        }
        // --- End Notification Logic ---

        return response()->json([
            'success' => true,
            'message' => 'Payment updated successfully.',
            'payment_detail_id' => $paymentDetail->id,
            'invoice_id' => $invoice->id
        ]);
    }

    public function generateAdvanceBillPdf($paymentDetailId)
    {
        try {
            $paymentDetail = PaymentDetail::with(['invoice.user', 'invoice.shop'])->findOrFail($paymentDetailId);

            $pdf = Pdf::loadView('pdf.advance-bill', compact('paymentDetail'));

            return $pdf->stream('advance_bill_' . $paymentDetail->invoice->invoice_number . '_' . $paymentDetail->id . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Error generating advance bill PDF', [
                'payment_detail_id' => $paymentDetailId,
                'error' => $e->getMessage()
            ]);

            abort(500, 'Failed to generate PDF');
        }
    }
}
