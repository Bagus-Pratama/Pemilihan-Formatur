<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Formatur;






class VoterController extends Controller
{
    public function generate(Request $request)
    {
        $totalVoters = 150;
        $remaining = $totalVoters - Voter::count();

        if ($remaining <= 0) {
            return back()->withErrors([
                'amount' => 'Kuota token sudah mencapai batas maksimum.',
            ]);
        }

        $validated = $request->validate([
            'amount' => "required|integer|min:1|max:{$remaining}",
        ]);

        $tokens = [];

        DB::transaction(function () use ($validated, &$tokens) {
            for ($i = 0; $i < $validated['amount']; $i++) {
                $token = strtoupper(bin2hex(random_bytes(8)));

                Voter::create([
                    'token_hash' => hash('sha256', $token),
                ]);

                $tokens[] = $token;
            }
        });

        return back()->with('generated_tokens', $tokens);
    }

    public function indexToken()
    {
        $total = 150;
        $remaining = $total - Voter::count();

        return view('admin.voters.index', compact('total', 'remaining'));
    }

    public function showTokenForm()
    {
        return view('vote.token');
    }

    public function validateToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $tokenHash = hash('sha256', $request->token);

        $voter = Voter::where('token_hash', $tokenHash)->first();

        if (!$voter) {
            return back()->withErrors([
                'token' => 'Token tidak valid.',
            ]);
        }

        if ($voter->is_used) {
            return back()->withErrors([
                'token' => 'Token sudah pernah digunakan.',
            ]);
        }

        session(['voter_id' => $voter->id]);

        return redirect()->route('vote.index');

    }

    public function index()
    {
        $voterId = session('voter_id');

        if (!$voterId) {
            return redirect()->route('vote.token');
        }

        $voter = Voter::find($voterId);

        if (!$voter || $voter->is_used) {
            session()->forget('voter_id');

            return redirect()->route('vote.token');
        }

        $formaturs = Formatur::all();

        return view('vote.index', compact('formaturs'));
    }
}