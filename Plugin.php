<?php

namespace Smarfle\Booking;

use Smarfle\Booking\Components\Booking;
use Smarfle\Booking\Models\Settings;
use System\Classes\PluginBase;
use System\Classes\SettingsManager;

/**
 * Smarfle Booking: your Smarfle booking form on an October CMS site.
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Smarfle Booking',
            'description' => 'Adds your Smarfle online booking form and a Book now button to your site.',
            'author' => 'Smarfle',
            'icon' => 'icon-calendar',
            'homepage' => 'https://www.smarfle.com',
        ];
    }

    public function registerComponents()
    {
        return [Booking::class => 'smarfleBooking'];
    }

    public function registerPageSnippets()
    {
        return [Booking::class => 'smarfleBooking'];
    }

    public function registerPermissions()
    {
        return [
            'smarfle.booking.settings' => ['tab' => 'Smarfle Booking', 'label' => 'Manage the booking link'],
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label' => 'Smarfle Booking',
                'description' => 'The booking link for your online booking form.',
                'category' => SettingsManager::CATEGORY_CMS,
                'icon' => 'icon-calendar',
                'class' => Settings::class,
                'keywords' => 'booking appointment schedule smarfle',
                'permissions' => ['smarfle.booking.settings'],
            ],
        ];
    }
}
