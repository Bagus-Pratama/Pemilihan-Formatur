<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Vote;
use App\Models\VoteDetail;
use App\Models\Voter;

class AdminResetController extends Controller
{
    public function resetElection()
    {
        DB::transaction(function () {
            VoteDetail::query()->delete();
            Vote::query()->delete();
            Voter::query()->delete();
        });

        return back()->with(
            'success',
            'Seluruh data pemilihan berhasil direset.'
        );
    }

    public function resetTokens()
    {
        Voter::query()->delete();

        return back()->with(
            'success',
            'Seluruh token berhasil direset. Kuota kembali tersedia.'
        );
    }
}