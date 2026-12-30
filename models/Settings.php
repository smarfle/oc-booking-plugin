<?php

namespace Smarfle\Booking\Models;

use October\Rain\Database\Traits\Validation;
use Smarfle\Booking\Classes\BookingLink;
use System\Models\SettingModel;

/**
 * The booking link of this site.
 */
class Settings extends SettingModel
{
    use Validation;

    public $settingsCode = 'smarfle_booking_settings';

    public $settingsFields = 'fields.yaml';

    public $rules = [
        'booking_link' => ['required', 'regex:' . BookingLink::PATTERN],
    ];

    public $customMessages = [
        'booking_link.required' => 'Paste your booking link from Smarfle.',
        'booking_link.regex' => 'This is not a Smarfle booking link. It looks like https://www.smarfle.com/p/your-business/book.',
    ];
}
