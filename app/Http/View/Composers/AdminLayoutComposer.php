<?php

namespace App\Http\View\Composers;

use App\Models\EquipmentReturn;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $pendingLoans = Loan::where('status', 'pending')->count();
        $pendingReturns = EquipmentReturn::where('status_verifikasi', 'pending')->count();

        $view->with([
            'notifCount' => $pendingLoans + $pendingReturns,
            'authAdmin' => Auth::user(),
        ]);
    }
}
