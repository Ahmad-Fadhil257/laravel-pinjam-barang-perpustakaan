<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\User;
use App\Models\Item;
use Carbon\Carbon;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all students (users with role 'siswa')
        $students = User::where('role', 'siswa')->get();

        // Get all items
        $items = Item::all();

        if ($students->isEmpty() || $items->isEmpty()) {
            return;
        }

        // Define statuses for loans
        $statuses = ['pending', 'returned', 'overdue'];

        // Create 30 loan transactions
        for ($i = 0; $i < 30; $i++) {
            $student = $students->random();
            $status = $statuses[array_rand($statuses)];

            // Random loan date within last 60 days
            $loanDate = Carbon::now()->subDays(rand(1, 60));

            // Due date is 7 days after loan date
            $dueDate = (clone $loanDate)->addDays(7);

            // Return date is random if status is 'returned'
            $returnDate = null;
            if ($status === 'returned') {
                $returnDate = (clone $loanDate)->addDays(rand(1, 7));
            }

            $loan = Loan::create([
                'user_id' => $student->id,
                'loan_date' => $loanDate->format('Y-m-d'),
                'due_date' => $dueDate->format('Y-m-d'),
                'return_date' => $returnDate ? $returnDate->format('Y-m-d') : null,
                'status' => $status,
            ]);

            // Add 1-3 random items to each loan
            $numItems = rand(1, 3);
            $selectedItems = $items->random($numItems);

            foreach ($selectedItems as $item) {
                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'item_id' => $item->id,
                ]);

                // Decrease stock for pending and overdue loans
                if ($status !== 'returned') {
                    $item->decrement('stock', 1);
                }
            }
        }

        // Ensure 10 items have stock 0 (habis)
        $itemsToEmpty = Item::where('stock', '>', 0)->take(10)->get();
        foreach ($itemsToEmpty as $item) {
            $item->update(['stock' => 0]);
        }
    }
}
