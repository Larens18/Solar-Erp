<?php

namespace App\Helpers;

use App\Models\WhatsAppSetting;

class WhatsAppHelper
{
    public static function whatsapp_setting()
    {
        $setting = WhatsAppSetting::first();
        if ($setting->enable_api == 0) {
            return false;
        } else {
            return $setting;
        }

    }
}
