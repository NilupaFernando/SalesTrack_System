<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::all();
        return view('admin.shops', compact('shops'));
    }

    public function fetch(Request $request)
    {
        $query = Shop::query();

        // Apply search filter if provided
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        // Return the results as JSON
        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        \Log::info('Request Data:', $request->all()); // Log the incoming request data

        try {
            $validated = $request->validate([
                'name'                => 'required|string|max:255',
                'address'             => 'required|string|max:255',
                'phone'               => 'nullable|string|max:20',
                'notification_method' => 'required|in:sms,whatsapp,email',
                'notification_value'  => 'required|string|max:255',
            ]);

            Shop::create($validated);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation Error:', $e->errors());
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error adding shop:', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'An error occurred while adding the shop.'], 500);
        }
    }

    public function update(Request $request, Shop $shop)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'address'             => 'required|string|max:255',
            'phone'               => 'nullable|string|max:20',
            'notification_method' => 'required|in:sms,whatsapp,email',
            'notification_value'  => 'required|string|max:255',
        ]);

        $shop->update($validated);

        return response()->json(['success' => true]);
    }

    public function destroy(Shop $shop)
    {
        $shop->delete();
        return response()->json(['success' => true]);
    }

    public function search(Request $request)
    {
        $query = $request->query('search', '');
        $shops = Shop::where('name', 'like', "%$query%")
            ->orWhere('phone', 'like', "%$query%")
            ->get(['id', 'name', 'address', 'phone']);

        return response()->json($shops);
    }
}
