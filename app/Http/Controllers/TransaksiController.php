<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransaksiRequest;
use App\Services\TransaksiService;

class TransaksiController extends Controller
{
    public function store(StoreTransaksiRequest $request, TransaksiService $service)
    {
        $hasil = $service->proses(
            $request->items,
            (float) $request->input('ongkir', 0),
            (float) $request->bayar
        );

        return response()->json($hasil);
    }
}