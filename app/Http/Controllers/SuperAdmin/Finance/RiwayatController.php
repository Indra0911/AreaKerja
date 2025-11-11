<?php

namespace App\Http\Controllers\SuperAdmin\Finance;

use App\Http\Controllers\Controller;
use App\Models\CatatanCash;
use App\Models\CatatanKoin;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    /**
     * Display a listing of the transaction history.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    // Ambil parameter pencarian
    $search = $request->input('search');

    // Query awal dengan relasi user
    $cashQuery = CatatanCash::with('user');
    $coinQuery = CatatanKoin::with('user');

    // Jika ada pencarian, filter berdasarkan referensi, pesanan, atau nama user
    if ($search) {
        $cashQuery->where(function ($q) use ($search) {
            $q->where('no_referensi', 'like', "%{$search}%")
              ->orWhere('pesanan', 'like', "%{$search}%")
              ->orWhereHas('user', function ($query) use ($search) {
                  $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
              });
        });

        $coinQuery->where(function ($q) use ($search) {
            $q->where('no_referensi', 'like', "%{$search}%")
              ->orWhere('pesanan', 'like', "%{$search}%")
              ->orWhereHas('user', function ($query) use ($search) {
                  $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
              });
        });
    }

    // Ambil data terbaru (bisa diubah ke paginate kalau mau lebih banyak)
    $cashTransactions = $cashQuery->latest()->take(5)->get();
    $coinTransactions = $coinQuery->latest()->take(5)->get();

    // Hitung total keseluruhan
    $totalCash = CatatanCash::sum('total');
    $totalCoins = CatatanKoin::sum('total');

    // Kirim ke view
    return view('superadmin.finance.riwayat.index', compact(
        'cashTransactions',
        'coinTransactions',
        'totalCash',
        'totalCoins',
        'search'
    ));
}

    
    /**
     * Display cash transaction history.
     *
     * @return \Illuminate\Http\Response
     */
    public function showTunai(Request $request)
    {
        $query = CatatanCash::with('user');
            
        // Filter pencarian
        $search = $request->input('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('no_referensi', 'like', '%' . $search . '%')
                  ->orWhere('pesanan', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('username', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }
        
        $transactions = $query->latest()->paginate(10);
        $total = $transactions->sum('total');
        
        return view('superadmin.finance.riwayat.showtunai', compact('transactions', 'total', 'search'));
    }
    
    /**
     * Display coin transaction history.
     *
     * @return \Illuminate\Http\Response
     */
    public function showKoin(Request $request)
    {
        $query = CatatanKoin::with('user');
            
        // Filter pencarian
        $search = $request->input('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('no_referensi', 'like', '%' . $search . '%')
                  ->orWhere('pesanan', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('username', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }
        
        $transactions = $query->latest()->paginate(10);
        $total = $transactions->sum('total');
        
        return view('superadmin.finance.riwayat.showkoin', compact('transactions', 'total', 'search'));
    }
    
    /**
     * Display the specified cash transaction.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showCash($id)
    {
        $transaction = CatatanCash::with('user')->findOrFail($id);
        
        return view('superadmin.finance.riwayat-detail-cash', compact('transaction'));
    }
    
    /**
     * Display the specified coin transaction.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showKoinDetail($id)
    {
        $transaction = CatatanKoin::with('user')->findOrFail($id);
        
        return view('superadmin.finance.riwayat-detail-koin', compact('transaction'));
    }
    
    /**
     * Get cash transaction receipt data.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCashReceipt($id)
    {
        try {
            $transaction = CatatanCash::with('user')->findOrFail($id);
            
            $receipt = [
                'no_referensi' => $transaction->no_referensi,
                'pesanan' => $transaction->pesanan,
                'user' => $transaction->user->name ?? $transaction->user->username,
                'sumber_dana' => $transaction->sumberDana,
                'tanggal' => $transaction->created_at->format('d M Y H:i'),
                'status' => $transaction->status ?? 'Sukses',
                'total' => $transaction->total,
            ];
            
            return response()->json([
                'success' => true,
                'receipt' => $receipt
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get coin transaction receipt data.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getKoinReceipt($id)
    {
        try {
            $transaction = CatatanKoin::with('user')->findOrFail($id);
            
            $receipt = [
                'no_referensi' => $transaction->no_referensi,
                'pesanan' => $transaction->pesanan,
                'user' => $transaction->user->name ?? $transaction->user->username,
                'sumber_dana' => $transaction->sumber_dana,
                'tanggal' => $transaction->created_at->format('d M Y H:i'),
                'status' => 'Sukses',
                'total' => $transaction->total,
            ];
            
            return response()->json([
                'success' => true,
                'receipt' => $receipt
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}