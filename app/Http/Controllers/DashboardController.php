<?php

namespace App\Http\Controllers;

use App\Models\Formatur;
use Illuminate\Http\Request;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function direct() {
       return redirect()->route('vote.token');
    }

    public function result()
    {
        $totalVotes = Vote::count();

        $results = Formatur::withCount('voteDetails')
            ->orderByDesc('vote_details_count')
            ->get();

        return view('admin.home', compact(
            'totalVotes',
            'results'
        ));
    }
}
