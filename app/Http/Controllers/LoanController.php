<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * Display a listing of loans.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Loan::with(['user', 'loanDetails.item']);

        // If user is siswa, show only their own loans
        if ($user->role === 'siswa') {
            $query->where('user_id', $user->id);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $loans = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new loan.
     */
    public function create()
    {
        $users = User::where('role', 'siswa')->orderBy('name')->get();
        $items = Item::where('stock', '>', 0)->orderBy('name')->get();

        return view('loans.create', compact('users', 'items'));
    }

    /**
     * Store a newly created loan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'items' => 'required|array|min:1|max:5',
            'items.*' => 'exists:items,id',
        ]);

        // Check if user already has 5 active loans
        $activeLoans = Loan::where('user_id', $request->user_id)
            ->whereIn('status', ['pending', 'overdue'])
            ->count();

        if ($activeLoans + count($request->items) > 5) {
            return back()->withErrors(['items' => 'Siswa maksimal meminjam 5 buku.'])->withInput();
        }

        // Check if any item is already borrowed by this user
        foreach ($request->items as $itemId) {
            $existingLoan = Loan::where('user_id', $request->user_id)
                ->whereIn('status', ['pending', 'overdue'])
                ->whereHas('loanDetails', function ($query) use ($itemId) {
                    $query->where('item_id', $itemId);
                })
                ->exists();

            if ($existingLoan) {
                $item = Item::find($itemId);
                return back()->withErrors(['items' => "Buku '{$item->name}' sudah dipinjam oleh siswa ini."])->withInput();
            }
        }

        // Check stock availability
        foreach ($request->items as $itemId) {
            $item = Item::find($itemId);
            if ($item->stock < 1) {
                return back()->withErrors(['items' => "Buku '{$item->name}' tidak tersedia."])->withInput();
            }
        }

        DB::beginTransaction();

        try {
            // Create loan
            $loan = Loan::create([
                'user_id' => $request->user_id,
                'loan_date' => Carbon::now()->toDateString(),
                'due_date' => Carbon::now()->addDays(5)->toDateString(),
                'status' => 'pending',
            ]);

            // Create loan details and update stock
            foreach ($request->items as $itemId) {
                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'item_id' => $itemId,
                ]);

                // Decrease stock
                Item::find($itemId)->decrement('stock', 1);
            }

            DB::commit();

            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified loan.
     */
    public function show(Loan $loan)
    {
        $user = auth()->user();

        // If user is siswa, ensure they can only view their own loans
        if ($user->role === 'siswa' && $loan->user_id !== $user->id) {
            abort(403, 'Unauthorized. You can only view your own loans.');
        }

        $loan->load(['user', 'loanDetails.item']);
        return view('loans.show', compact('loan'));
    }

    /**
     * Return loaned items.
     */
    public function return(Request $request, Loan $loan)
    {
        $user = auth()->user();

        // If user is siswa, ensure they can only return their own loans
        if ($user->role === 'siswa' && $loan->user_id !== $user->id) {
            abort(403, 'Unauthorized. You can only return your own loans.');
        }

        if ($loan->status === 'returned') {
            return back()->withErrors(['error' => 'Peminjaman sudah dikembalikan.']);
        }

        DB::beginTransaction();

        try {
            // Update loan status
            $loan->update([
                'status' => 'returned',
                'return_date' => Carbon::now()->toDateString(),
            ]);

            // Increase stock for each item
            foreach ($loan->loanDetails as $detail) {
                Item::find($detail->item_id)->increment('stock', 1);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Buku berhasil dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified loan.
     */
    public function destroy(Loan $loan)
    {
        $user = auth()->user();

        // If user is siswa, ensure they can only delete their own loans
        if ($user->role === 'siswa' && $loan->user_id !== $user->id) {
            abort(403, 'Unauthorized. You can only delete your own loans.');
        }

        if ($loan->status !== 'returned') {
            return back()->withErrors(['error' => 'Hanya peminjaman yang sudah dikembalikan yang bisa dihapus.']);
        }

        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Display siswa's own loan data (Data Peminjaman page).
     */
    public function dataPeminjaman()
    {
        $user = auth()->user();

        // Only siswa can access this page
        if ($user->role !== 'siswa') {
            return redirect()->route('dashboard');
        }

        $loans = Loan::with(['loanDetails.item'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('loans.data-peminjaman', compact('loans'));
    }
}
