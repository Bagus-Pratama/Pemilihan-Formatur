<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Formatur;
use App\Models\Vote;
use Illuminate\Support\Facades\Crypt;
use App\Exports\VotersExport;
use Maatwebsite\Excel\Facades\Excel;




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
                do {
                    $token = str_pad(
                        (string) random_int(0, 999999),
                        6,
                        '0',
                        STR_PAD_LEFT
                    );

                    $tokenHash = hash('sha256', $token);

                } while (Voter::where('token_hash', $tokenHash)->exists());

                Voter::create([
                    'token_hash' => $tokenHash,
                    'token_encrypted' => Crypt::encryptString($token),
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

        $voters = Voter::orderBy('id')
            ->get()
            ->map(function ($voter) {
                return [
                    'token' => $voter->token_encrypted
                        ? Crypt::decryptString($voter->token_encrypted)
                        : null,

                    'is_used' => $voter->is_used,
                    'is_claimed' => $voter->claim_token !== null,
                ];
            });

        return view('admin.voters.index', compact(
            'total',
            'remaining',
            'voters'
        ));
    }

    public function showTokenForm()
    {
        return view('vote.token');
    }

    public function validateToken(Request $request)
    {
        $request->validate([
            'token' => ['required', 'digits:6'],
        ]);

        $tokenHash = hash('sha256', $request->token);

        $claimToken = bin2hex(random_bytes(32));

        $voter = DB::transaction(function () use ($tokenHash, $claimToken) {

            $voter = Voter::where('token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if (!$voter || $voter->is_used || $voter->claim_token !== null) {
                return null;
            }

            $voter->update([
                'claim_token' => $claimToken,
            ]);

            return $voter;
        });

        if (!$voter) {
            return back()->withErrors([
                'token' => 'Token tidak valid, sudah digunakan, atau sedang digunakan perangkat lain.',
            ]);
        }

        $request->session()->regenerate();

        $request->session()->put([
            'voter_id' => $voter->id,
            'claim_token' => $claimToken,
        ]);

        return redirect()->route('vote.index');
    }

    public function index()
    {
        $voterId = session('voter_id');
        $claimToken = session('claim_token');

        if (!$voterId || !$claimToken) {
            return redirect()->route('vote.token');
        }

        $voter = Voter::where('id', $voterId)
            ->where('claim_token', $claimToken)
            ->first();

        if (!$voter || $voter->is_used) {
            session()->forget(['voter_id', 'claim_token']);

            return redirect()->route('vote.token');
        }

        $formaturs = Formatur::all();

        return view('vote.index', compact('formaturs'));
    }


    public function store(Request $request)
    {
        $voterId = session('voter_id');
        $claimToken = session('claim_token');

        if (!$voterId || !$claimToken) {
            return redirect()->route('vote.token');
        }

        $validated = $request->validate([
            'formaturs' => 'required|array|size:9',
            'formaturs.*' => 'required|integer|distinct|exists:formaturs,id',
        ]);

        $success = DB::transaction(function () use ($voterId, $claimToken, $validated) {

            $voter = Voter::where('id', $voterId)
                ->lockForUpdate()
                ->first();

            if (
                !$voter ||
                $voter->is_used ||
                $voter->claim_token !== $claimToken
            ) {
                return false;
            }

            $vote = new Vote();
            $vote->save();

            foreach ($validated['formaturs'] as $formaturId) {
                $vote->details()->create([
                    'formatur_id' => $formaturId,
                ]);
            }

            $voter->update([
                'is_used' => true,
                'used_at' => now(),
                'claim_token' => null,
            ]);

            return true;
        });

        if (!$success) {
            $request->session()->forget(['voter_id', 'claim_token']);

            return redirect()->route('vote.token')
                ->withErrors([
                    'token' => 'Token tidak valid atau sudah digunakan.',
                ]);
        }

        $request->session()->forget(['voter_id', 'claim_token']);
        $request->session()->regenerate();

        return redirect()->route('vote.token')
            ->with('success', 'Suara berhasil disimpan. Terima kasih telah berpartisipasi!');
    }



    public function export()
    {
        return Excel::download(
            new VotersExport,
            'daftar-token.xlsx'
        );
    }

}