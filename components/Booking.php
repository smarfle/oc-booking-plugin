<?php

namespace Smarfle\Booking\Components;

use Cms\Classes\ComponentBase;
use Cms\Classes\Page;
use Config;
use Smarfle\Booking\Classes\BookingLink;
use Smarfle\Booking\Models\Settings;

/**
 * The booking form inside a page, or a button that opens it on top of the page.
 */
class Booking extends ComponentBase
{
    private const COLOR = '#2563eb';

    public function componentDetails()
    {
        return [
            'name' => 'Smarfle Booking',
            'description' => 'Your online booking form, or a button that opens it.',
        ];
    }

    public function defineProperties()
    {
        return [
            'display' => [
                'title' => 'Show',
                'description' => 'The form inside the page, or a button that opens the form on top of the page.',
                'type' => 'dropdown',
                'default' => 'form',
                'options' => [
                    'form' => 'Booking form',
                    'button' => 'Button',
                    'right' => 'Button in the bottom right corner',
                    'left' => 'Button in the bottom left corner',
                ],
            ],
            'thankYouPage' => [
                'title' => 'Thank-you page',
                'description' => 'Opens after a booking. Leave it empty to show the confirmation in the form.',
                'type' => 'dropdown',
                'default' => '',
            ],
            'buttonText' => [
                'title' => 'Button text',
                'description' => 'The words on the button.',
                'type' => 'string',
                'default' => 'Book now',
            ],
            'buttonColor' => [
                'title' => 'Button color',
                'description' => 'A color such as #2563eb. The text turns black or white, whichever is easier to read.',
                'type' => 'string',
                'default' => self::COLOR,
                'validation' => [
                    'regex' => ['pattern' => '^#[0-9a-fA-F]{6}$', 'message' => 'Enter a color such as #2563eb.'],
                ],
            ],
        ];
    }

    public function getThankYouPageOptions()
    {
        return ['' => '- none -'] + Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    public function onRun()
    {
        if ($this->link()) {
            $this->addCss('assets/booking.css');
            $this->addJs('assets/booking.js');
        }
    }

    public function link(): ?BookingLink
    {
        return BookingLink::parse(Settings::get('booking_link'));
    }

    public function thankYouUrl(): string
    {
        $page = $this->property('thankYouPage');

        return $page ? (string) $this->controller->pageUrl($page) : '';
    }

    public function color(): string
    {
        $color = (string) $this->property('buttonColor');

        return preg_match('/^#[0-9a-f]{6}$/i', $color) ? $color : self::COLOR;
    }

    /**
     * Black or white, whichever is easier to read on the button.
     */
    public function textColor(): string
    {
        $light = 0.05;
        foreach ([1 => 0.2126, 3 => 0.7152, 5 => 0.0722] as $start => $weight) {
            $part = hexdec(substr($this->color(), $start, 2)) / 255;
            $light += $weight * ($part <= 0.04045 ? $part / 12.92 : (($part + 0.055) / 1.055) ** 2.4);
        }

        return 1.05 / $light >= $light / 0.05 ? '#ffffff' : '#000000';
    }

    /**
     * Whether to say what is missing. Visitors of a live site never see that note.
     */
    public function showNote(): bool
    {
        return (bool) Config::get('app.debug');
    }
}
