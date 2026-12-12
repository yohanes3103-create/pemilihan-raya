<?php

namespace App\Http\Controllers;

use App\Models\Paslon;
use App\Models\Vote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HitungController extends Controller
{
    public function operator()
    {
        return view('hitung', ['operator' => true]);
    }

    public function layar()
    {
        return view('hitung', ['operator' => false]);
    }

    public function data(): JsonResponse
    {
        $paslons = Paslon::orderBy('nomor')->withCount('votes')->get()->map(fn ($p) => [
            'id'     => $p->id,
            'nomor'  => $p->nomor,
            'nama'   => $p->nama,
            'foto'   => $p->foto_url,
            'jumlah' => $p->votes_count,
        ])->values();

        $tidakSah = Vote::whereNull('paslon_id')->count();
        $sah = $paslons->sum('jumlah');

        return response()->json([
            'paslons'   => $paslons,
            'tidak_sah' => $tidakSah,
            'sah'       => $sah,
            'total'     => $sah + $tidakSah,
            'waktu'     => microtime(true),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate(['paslon_id' => ['nullable', 'exists:paslons,id']]);

        Vote::create(['paslon_id' => $request->input('paslon_id')]);

        return $this->data();
    }

    /**
     * Batalkan 1 suara.
     * - dengan paslon_id : suara terakhir milik paslon itu (null = suara tidak sah)
     * - dengan terakhir=true : input terakhir siapa pun (tombol Backspace)
     */
    public function undo(Request $request): JsonResponse
    {
        $request->validate(['paslon_id' => ['nullable', 'exists:paslons,id']]);

        $query = Vote::query();

        if (! $request->boolean('terakhir')) {
            $query->where('paslon_id', $request->input('paslon_id'));
        }

        $query->latest('id')->first()?->delete();

        return $this->data();
    }
}