<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $totalHarga = 0;

                $transaction = Transaction::create([
                    'customer_id' => $request->customer_id,
                    'total_harga' => 0
                ]);

                foreach ($request->items as $item) {
                    $product = Product::find($item['product_id']);

                    if ($product->stok < $item['qty']) {
                        throw new \Exception("Stok {$product->nama_barang} tidak mencukupi!");
                    }

                    $transaction->details()->create([
                        'product_id' => $product->id,
                        'jumlah' => $item['qty'],
                        'harga_saat_ini' => $product->harga_jual,
                    ]);

                    $product->decrement('stok', $item['qty']);

                    $totalHarga += $product->harga_jual * $item['qty'];
                }

                $transaction->update(['total_harga' => $totalHarga]);

                return response()->json(['message' => 'Transaksi Berhasil!'], 201);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
    public function reports(Request $request)
    {
        $query = Transaction::with(['customer']);

        if ($request->search) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('nama_pembeli', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date . " 00:00:00", $request->end_date . " 23:59:59"]);
        }

        $paginatedData = $query->latest()->paginate(5);

        $paginatedData->setCollection($paginatedData->getCollection()->map(function ($t) {
            return [
                'id' => $t->id,
                'customer_name' => $t->customer ? $t->customer->nama_pembeli : 'Tanpa Nama',
                'total_price' => (int) ($t->total_harga ?? 0),
                'created_at' => $t->created_at->format('Y-m-d H:i:s'),
            ];
        }));

        return response()->json($paginatedData);
    }

    public function indexCustomer(Request $request)
    {
        // 1. Mulai query dari model Customer
        $query = \App\Models\Customer::query();

        // 2. Tambahkan logika Pencarian (jika ada parameter 'search')
        // Ini akan mencari berdasarkan nama pembeli atau nomor telepon
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pembeli', 'like', '%' . $request->search . '%')
                    ->orWhere('telepon', 'like', '%' . $request->search . '%');
            });
        }
        $query->latest();
        $customers = $query->paginate(5);
        return response()->json($customers);
    }

    public function searchCustomer(Request $request)
    {
        $q = $request->query('q');
        $customers = Customer::where('nama_pembeli', 'LIKE', "%{$q}%")->get();

        return response()->json($customers);
    }

    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'telepon'      => 'nullable|string|max:20',
            'alamat'       => 'nullable|string',
        ]);

      
        $customer = Customer::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Pelanggan berhasil ditambahkan',
            'data' => $customer
        ], 201);
    }
}
