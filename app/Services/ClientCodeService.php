<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ClientCodeService
{
    public function generate(): string
    {
        $prefix = 'SX';

        $nextNumber = DB::transaction(function () use ($prefix) {

            $sequence = DB::table('client_code_sequences')
                ->where('prefix', $prefix)
                ->lockForUpdate()
                ->first();

            $nextNumber = $sequence->last_number + 1;

            DB::table('client_code_sequences')
                ->where('prefix', $prefix)
                ->update(['last_number' => $nextNumber]);

            return $nextNumber;
        });

        return $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}