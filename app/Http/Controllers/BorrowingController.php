<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function dashboard()
    {
        $products = Product::all();
        $myBorrowings = Borrowing::where('user_id', Auth::id())
            ->with('product')
            ->latest()
            ->get();

        return view('dashboard', compact('products', 'myBorrowings'));
    }

    public function adminDashboard()
    {
        $allBorrowings = Borrowing::with(['user', 'product'])->latest()->get();
        $stats = [
            'total' => $allBorrowings->count(),
            'pending' => $allBorrowings->where('status', 'Pending')->count(),
            'ongoing' => $allBorrowings->where('status', 'Ongoing')->count(),
            'overdue' => $allBorrowings->where('status', 'Overdue')->count(),
        ];

        return view('admin.dashboard', compact('allBorrowings', 'stats'));
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/dashboard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        // Conflict check
        $overlappingCount = Borrowing::where('product_id', $request->product_id)
            ->whereIn('status', ['Approved', 'Ongoing'])
            ->where(function ($query) use ($start, $end) {
                $query->where('start_date', '<', $end)
                      ->where('end_date', '>', $start);
            })
            ->count();

        if ($overlappingCount >= $product->total_quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal bentrok atau stok tidak tersedia untuk waktu tersebut.'
            ], 400);
        }

        $borrowing = Borrowing::create([
            'borrowing_code' => 'BRW-' . strtoupper(bin2hex(random_bytes(4))),
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'start_date' => $start,
            'end_date' => $end,
            'description' => $request->description,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function approve($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status !== 'Pending') {
            return response()->json(['success' => false, 'message' => 'Hanya pengajuan Pending yang bisa disetujui.'], 400);
        }

        $borrowing->update(['status' => 'Approved']);

        return redirect()->back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $reason = $request->reason ? "\nAlasan: " . $request->reason : "";

        $borrowing->update([
            'status' => 'Rejected',
            'description' => $borrowing->description . $reason
        ]);

        return redirect()->back()->with('success', 'Peminjaman ditolak.');
    }

    public function checkIn($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status !== 'Approved') {
            return response()->json(['success' => false, 'message' => 'Status harus Approved untuk check-in.'], 400);
        }

        $product = $borrowing->product;
        if ($product->quantity <= 0) {
            return response()->json(['success' => false, 'message' => 'Stok tidak tersedia saat ini.'], 400);
        }

        $product->decrement('quantity');
        $borrowing->update([
            'status' => 'Ongoing',
            'check_in_time' => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Check-in berhasil. Peminjaman dimulai.');
    }

    public function checkOut($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status !== 'Ongoing') {
            return response()->json(['success' => false, 'message' => 'Status harus Ongoing untuk check-out.'], 400);
        }

        $now = Carbon::now();
        $isOverdue = $now->gt($borrowing->end_date);
        $status = $isOverdue ? 'Overdue' : 'Completed';

        $product = $borrowing->product;
        $product->increment('quantity');

        $borrowing->update([
            'status' => $status,
            'check_out_time' => $now
        ]);

        return redirect()->back()->with('success', "Check-out berhasil. Status: $status");
    }

    public function destroy($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->delete();

        return redirect()->back()->with('success', 'Rekaman peminjaman berhasil dihapus.');
    }
}
