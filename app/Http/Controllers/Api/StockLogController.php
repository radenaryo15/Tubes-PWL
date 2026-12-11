<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = StockLog::with(['product', 'variant', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $logs = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat perubahan stok berhasil diambil.',
            'data' => $logs,
        ]);
    }
}