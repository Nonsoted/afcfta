<?php

namespace App\Actions;

use App\Models\Code;

class GenerateOTP
{
    public static function execute($email): int
    {
        $otp = rand(100000, 999999);

        $code = Code::firstOrCreate(['email' => $email], ['code' => $otp]);
        $code->code = $otp;
        $code->email = $email;
        $code->save();

        return $otp;
    }
}
