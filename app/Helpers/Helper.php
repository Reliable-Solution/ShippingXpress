<?php

namespace App\Helpers;
use App\Http\Controllers\Admin\XpressbeeController;

class Helper
{
    public static function courier_rate_calculate($id)
    {
        XpressbeeController::token_generate($id);
    }
}