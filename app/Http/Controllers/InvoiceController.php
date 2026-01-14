<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf; // Add this import for PDF generation
use Illuminate\Support\Facades\Storage; // Add this import for Storage facade
use App\Models\PaymentDetail; // Import the PaymentDetail model

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::all();
        return view('admin.invoices');
    }

    public function create()
    {
        return view('invoices.create');
    }

    public function store(Request $request)
    {
        Log::info('Incoming request payload', ['payload' => $request->all()]); // Log the request payload

        try {
            $validatedData = $request->validate([
                'user_id' => 'required|integer|exists:users,id',
                'shop_id' => 'required|integer|exists:shops,id',
                'invoice_number' => 'required|string|unique:invoices,invoice_number', // Validate invoice_number
                'subtotal' => 'required|numeric|min:0',
                'total_price' => 'required|numeric|min:0',
                'advance' => 'nullable|numeric|min:0',
                'payment_method' => 'required_if:advance,>,0|nullable|string|in:cash,bank transfer,card,cheque',
                'cheque_number' => 'required_if:payment_method,cheque|string|nullable',
                'cheque_date' => 'required_if:payment_method,cheque|date|nullable',
                'cheque_amount' => 'required_if:payment_method,cheque|numeric|min:0|nullable',
            ]);

            Log::info('Validation passed', ['validatedData' => $validatedData]);

            // Set default value for advance if null
            $validatedData['advance'] = $validatedData['advance'] ?? 0;

            // Calculate the status based on subtotal and advance
            $subtotal = $validatedData['subtotal'];
            $advance = $validatedData['advance'];

            if ($advance == 0) {
                $validatedData['status'] = 'pending';
            } elseif ($advance < $subtotal) {
                $validatedData['status'] = 'partial';
            } else {
                $validatedData['status'] = 'completed';
            }

            // Create the invoice
            $invoice = Invoice::create($validatedData);

            // If advance is provided, store payment details
            if ($advance > 0) {
                PaymentDetail::create([
                    'invoice_id' => $invoice->id,
                    'payment_method' => $validatedData['payment_method'],
                    'cheque_number' => $validatedData['cheque_number'] ?? null,
                    'cheque_date' => $validatedData['cheque_date'] ?? null,
                    'amount' => $advance,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Invoice created successfully.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create invoice', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to create invoice. Please try again.']);
        }
    }

    public function filter(Request $request, $returnQuery = false)
    {
        try {
            $query = Invoice::query();

            // Filter by user_id if provided
            if ($request->has('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            // Filter by status if provided
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Filter by search query if provided
            if ($request->has('search') && $request->search !== '') {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%$search%") // Search by invoice number
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%$search%");
                        })->orWhereHas('shop', function ($shopQuery) use ($search) {
                            $shopQuery->where('name', 'like', "%$search%");
                        });
                });
            }

            // Filter by date if provided
            if ($request->filled('date')) {
                $query->whereDate('created_at', $request->date);
            }

            // Remove pagination logic and fetch all invoices
            $invoices = $query->with(['user:id,name', 'shop:id,name'])->get();

            return response()->json([
                'data' => $invoices,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in filter method', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'Failed to filter invoices.'], 500);
        }
    }

    public function show($id)
    {
        try {
            $invoice = Invoice::with([
                'user:id,name,email,phone', // Include email and phone for the user
                'shop:id,name,address,phone', // Include address and phone for the shop
                'paymentDetails'
            ])->findOrFail($id);

            return response()->json($invoice);
        } catch (\Exception $e) {
            \Log::error('Error fetching invoice details', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch invoice details.'], 500);
        }
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('invoices.edit', compact('invoice'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'user_id' => 'required|integer|exists:users,id',
                'shop_id' => 'required|integer|exists:shops,id',
                'invoice_number' => 'required|string|unique:invoices,invoice_number,' . $id,
                'subtotal' => 'required|numeric|min:0',
                'advance' => 'nullable|numeric|min:0',
                'payment_method' => 'nullable|string|in:cash,bank transfer,card,cheque',
                'cheque_number' => 'required_if:payment_method,cheque|string|nullable',
                'cheque_date' => 'required_if:payment_method,cheque|date|nullable',
                'cheque_amount' => 'required_if:payment_method,cheque|numeric|min:0|nullable',
            ]);

            Log::info('Update validation passed', ['validatedData' => $validatedData]);

            $invoice = Invoice::findOrFail($id);

            // Set default value for advance if null
            $validatedData['advance'] = $validatedData['advance'] ?? 0;

            // Calculate the status and total_price based on subtotal and advance
            $subtotal = $validatedData['subtotal'];
            $advance = $validatedData['advance'];

            if ($advance == 0) {
                $validatedData['status'] = 'pending';
            } elseif ($advance < $subtotal) {
                $validatedData['status'] = 'partial';
            } else {
                $validatedData['status'] = 'completed';
            }

            // Calculate total_price
            $validatedData['total_price'] = $subtotal - $advance;

            // Update the invoice
            $invoice->update($validatedData);

            // Update payment details if advance is provided
            if ($advance > 0) {
                // Delete existing payment details for this invoice
                PaymentDetail::where('invoice_id', $invoice->id)->delete();

                // Create new payment detail
                PaymentDetail::create([
                    'invoice_id' => $invoice->id,
                    'payment_method' => $validatedData['payment_method'],
                    'cheque_number' => $validatedData['cheque_number'] ?? null,
                    'cheque_date' => $validatedData['cheque_date'] ?? null,
                    'amount' => $advance,
                ]);
            } else {
                // Delete payment details if no advance
                PaymentDetail::where('invoice_id', $invoice->id)->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Invoice updated successfully.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Failed to update invoice', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update invoice. Please try again.']);
        }
    }

    public function destroy($id)
    {
        try {
            $invoice = Invoice::findOrFail($id);
            $invoice->delete();

            return response()->json(['success' => true, 'message' => 'Invoice deleted successfully.']);
        } catch (\Exception $e) {
            \Log::error('Failed to delete invoice', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to delete invoice. Please try again.'], 500);
        }
    }

    public function updateAdvance(Request $request, $id)
    {
        $validatedData = $request->validate([
            'advance' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,bank transfer,card,cheque',
            'cheque_number' => 'required_if:payment_method,cheque|string|nullable',
            'cheque_date' => 'required_if:payment_method,cheque|date|nullable',
            'cheque_amount' => 'required_if:payment_method,cheque|numeric|min:0|nullable',
        ]);

        try {
            $invoice = Invoice::findOrFail($id);

            // Update advance and status
            $invoice->advance += $validatedData['advance'];
            if ($invoice->advance > 0 && $invoice->advance < $invoice->total_price) {
                $invoice->status = 'partial';
            }
            $invoice->total_price -= $validatedData['advance'];
            $invoice->save();

            // Store payment details in the payment_details table
            PaymentDetail::create([
                'invoice_id' => $invoice->id,
                'payment_method' => $validatedData['payment_method'],
                'cheque_number' => $validatedData['cheque_number'] ?? null,
                'cheque_date' => $validatedData['cheque_date'] ?? null,
                'amount' => $validatedData['advance'],
            ]);

            return response()->json(['success' => true, 'message' => 'Advance updated successfully.']);
        } catch (\Exception $e) {
            \Log::error('Failed to update advance', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to update advance. Please try again.'], 500);
        }
    }

    public function generateuserInvoicePdf(Request $request, $userId)
    {
        $user = \App\Models\User::findOrFail($userId);

        // Get specific invoice IDs from the request
        $invoiceIds = $request->query('invoices') ? explode(',', $request->query('invoices')) : [];

        // Fetch only the specified invoices
        $invoices = \App\Models\Invoice::where('user_id', $userId)
            ->whereIn('id', $invoiceIds)
            ->with(['driver', 'shop'])
            ->get();

        if ($invoices->isEmpty()) {
            abort(404, 'No invoices found for the specified user.');
        }

        $pdf = Pdf::loadView('pdf.user-invoice', compact('user', 'invoices'));
        return $pdf->stream('user_invoice_' . $userId . '.pdf');
    }

    public function getInvoiceStatistics()
    {
        try {
            $total = Invoice::count();
            $pending = Invoice::where('status', 'pending')->count();
            $partial = Invoice::where('status', 'partial')->count();
            $completed = Invoice::where('status', 'completed')->count();

            return response()->json([
                'total' => $total,
                'pending' => $pending,
                'partial' => $partial,
                'completed' => $completed,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to fetch invoice statistics', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch invoice statistics'], 500);
        }
    }

    public function getAssignedInvoicesStatistics()
    {
        try {
            // Get the total count of invoices
            $totalInvoices = Invoice::count();

            // Get the count of invoices that have a user_id
            $assignedInvoices = Invoice::whereNotNull('user_id')->count();

            // Log the response structure for debugging
            \Log::info('Assigned Invoices Statistics', [
                'total_invoices' => $totalInvoices,
                'assigned_invoices' => $assignedInvoices,
            ]);

            return response()->json([
                'total_invoices' => $totalInvoices,
                'assigned_invoices' => $assignedInvoices,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to fetch assigned invoices statistics', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Failed to fetch assigned invoices statistics'], 500);
        }
    }

    public function paymentDetails($invoiceId)
    {
        try {
            $paymentDetails = PaymentDetail::where('invoice_id', $invoiceId)->get();

            if ($paymentDetails->isEmpty()) {
                return response()->json([], 200); // Return an empty array if no payment details are found
            }

            return response()->json($paymentDetails, 200);
        } catch (\Exception $e) {
            \Log::error('Error fetching payment details', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch payment details.'], 500);
        }
    }

    public function getPaymentDetail($paymentId)
    {
        try {
            $paymentDetail = PaymentDetail::findOrFail($paymentId);
            return response()->json($paymentDetail, 200);
        } catch (\Exception $e) {
            \Log::error('Error fetching payment detail', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch payment detail.'], 500);
        }
    }

    public function updatePaymentDetail(Request $request, $paymentId)
    {
        try {
            $validatedData = $request->validate([
                'payment_method' => 'required|string|in:cash,bank transfer,card,cheque',
                'amount' => 'required|numeric|min:0',
                'cheque_number' => 'required_if:payment_method,cheque|string|nullable',
                'cheque_date' => 'required_if:payment_method,cheque|date|nullable',
            ]);

            $paymentDetail = PaymentDetail::findOrFail($paymentId);
            $paymentDetail->update($validatedData);

            // Update invoice status based on all payment details
            $this->updateInvoiceStatusFromPayments($paymentDetail->invoice_id);

            return response()->json([
                'success' => true,
                'message' => 'Payment detail updated successfully.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Validation failed.'
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error updating payment detail', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment detail.'
            ], 500);
        }
    }

    public function deletePaymentDetail($paymentId)
    {
        try {
            $paymentDetail = PaymentDetail::findOrFail($paymentId);
            $invoiceId = $paymentDetail->invoice_id;
            $paymentDetail->delete();

            // Update invoice status after deleting payment
            $this->updateInvoiceStatusFromPayments($invoiceId);

            return response()->json([
                'success' => true,
                'message' => 'Payment detail deleted successfully.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting payment detail', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete payment detail.'
            ], 500);
        }
    }

    private function updateInvoiceStatusFromPayments($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $totalPaid = PaymentDetail::where('invoice_id', $invoiceId)->sum('amount');

        $invoice->advance = $totalPaid;
        $invoice->total_price = $invoice->subtotal - $totalPaid;

        if ($totalPaid == 0) {
            $invoice->status = 'pending';
        } elseif ($totalPaid < $invoice->subtotal) {
            $invoice->status = 'partial';
        } else {
            $invoice->status = 'completed';
        }

        $invoice->save();
    }

    public function storeBulk(Request $request)
    {
        try {
            $invoices = $request->validate([
                'invoices' => 'required|array',
                'invoices.*.user_id' => 'required|integer|exists:users,id',
                'invoices.*.shop_id' => 'required|integer|exists:shops,id',
                'invoices.*.user_name' => 'required|string',
                'invoices.*.invoice_number' => 'required|string|unique:invoices,invoice_number',
                'invoices.*.subtotal' => 'required|numeric|min:0',
                'invoices.*.advance' => 'nullable|numeric|min:0',
                'invoices.*.payment_method' => 'nullable|string|in:cash,bank transfer,card,cheque',
                'invoices.*.cheque_number' => 'required_if:invoices.*.payment_method,cheque|string|nullable',
                'invoices.*.cheque_date' => 'required_if:invoices.*.payment_method,cheque|date|nullable',
                'invoices.*.cheque_amount' => 'required_if:invoices.*.payment_method,cheque|numeric|min:0|nullable',
            ]);

            foreach ($invoices['invoices'] as $invoiceData) {
                $advance = $invoiceData['advance'] ?? 0;
                $status = $advance == 0 ? 'pending' : ($advance < $invoiceData['subtotal'] ? 'partial' : 'completed');

                $invoice = Invoice::create([
                    'user_id' => $invoiceData['user_id'],
                    'shop_id' => $invoiceData['shop_id'],
                    'invoice_number' => $invoiceData['invoice_number'],
                    'subtotal' => $invoiceData['subtotal'],
                    'total_price' => $invoiceData['subtotal'] - $advance,
                    'advance' => $advance,
                    'status' => $status,
                ]);

                if ($advance > 0) {
                    PaymentDetail::create([
                        'invoice_id' => $invoice->id,
                        'payment_method' => $invoiceData['payment_method'],
                        'cheque_number' => $invoiceData['cheque_number'] ?? null,
                        'cheque_date' => $invoiceData['cheque_date'] ?? null,
                        'amount' => $advance,
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => 'Invoices created successfully.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation errors as JSON
            return response()->json(['success' => false, 'errors' => $e->errors(), 'message' => 'Validation failed.'], 422);
        } catch (\Exception $e) {
            \Log::error('Failed to create invoices', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to create invoices.'], 500);
        }
    }

    public function getInvoiceIdsByNumbers(Request $request)
    {
        try {
            $by = $request->query('by', 'invoice_number');
            $numbersRaw = $request->query('invoice_numbers', $request->query('numbers', ''));
            $values = array_filter(array_map('trim', explode(',', $numbersRaw)), function ($v) {
                return $v !== '';
            });

            if (empty($values)) {
                return response()->json([
                    'success' => false,
                    'ids' => [],
                    'message' => 'No values provided.'
                ], 200);
            }

            if ($by === 'id') {
                $ids = \App\Models\Invoice::whereIn('id', array_filter($values, 'is_numeric'))
                    ->pluck('id')->toArray();
            } else {
                // ✅ Double-check this column name exists in your invoices table
                $ids = \App\Models\Invoice::whereIn('invoice_number', $values)
                    ->pluck('id')->toArray();
            }

            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'ids' => [],
                    'message' => 'No invoices found for provided values.'
                ], 200);
            }

            return response()->json([
                'success' => true,
                'ids' => $ids
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('Error in getInvoiceIdsByNumbers', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'ids' => [],
                'message' => 'Server error: ' . $e->getMessage()  // ✅ show real error for debugging
            ], 200);
        }
    }


    public function bulkInvoicePdf(Request $request)
    {
        $ids = explode(',', $request->query('ids', ''));
        $invoices = \App\Models\Invoice::whereIn('id', $ids)->with(['user', 'shop'])->get();
        if ($invoices->isEmpty()) {
            abort(404, 'No invoices found.');
        }
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.bulk-invoices', compact('invoices'));
        if ($request->query('download')) {
            return $pdf->download('bulk_invoices.pdf');
        }
        return $pdf->stream('bulk_invoices.pdf');
    }

    public function generatePdfFromBlade(Request $request)
    {
        $view = $request->query('view');
        if (!$view) {
            abort(400, 'View parameter is required.');
        }

        // Example: support invoice IDs for invoice-related PDFs
        $ids = $request->query('ids') ? explode(',', $request->query('ids')) : [];
        $data = [];

        // You can extend this logic for other views as needed
        if (str_contains($view, 'bulk-invoices') && !empty($ids)) {
            $data['invoices'] = \App\Models\Invoice::whereIn('id', $ids)->with(['user', 'shop'])->get();
        }

        // Add more view/data logic as needed

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data);

        if ($request->query('download')) {
            return $pdf->download('generated.pdf');
        }
        return $pdf->stream('generated.pdf');
    }

    public function singleInvoicePdf(Request $request, $id)
    {
        try {
            $invoice = \App\Models\Invoice::with(['user', 'shop'])->findOrFail($id);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.single-invoice', compact('invoice'));
            
            if ($request->query('download')) {
                return $pdf->download('invoice_' . $invoice->invoice_number . '.pdf');
            }
            
            return $pdf->stream('invoice_' . $invoice->invoice_number . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Error generating single invoice PDF', [
                'invoice_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Failed to generate PDF'], 500);
            }
            
            abort(500, 'Failed to generate PDF');
        }
    }
}
