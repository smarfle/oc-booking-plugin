<?php

namespace Smarfle\Booking\Classes;

/**
 * Reads a booking link from Smarfle.
 */
final class BookingLink
{
    public const PATTERN = '~^\s*(?:https?://)?(?:www\.)?smarfle\.com/(?:p|w|embed/book)/([a-z0-9-]+)(?:[/?#]\S*)?\s*$~i';

    private const SOURCE = '?utm_source=octobercms&utm_medium=plugin';

    private function __construct(private readonly string $slug)
    {
    }

    /**
     * Reads a link such as https://www.smarfle.com/p/your-business/book. Returns null if it is not a booking link.
     */
    public static function parse(?string $link): ?self
    {
        return preg_match(self::PATTERN, (string) $link, $match) ? new self(strtolower($match[1])) : null;
    }

    /**
     * The address of the form that is shown inside a page.
     */
    public function formUrl(): string
    {
        return 'https://www.smarfle.com/embed/book/' . $this->slug . self::SOURCE;
    }

    /**
     * The address of the full booking page, for visitors without JavaScript.
     */
    public function pageUrl(): string
    {
        return 'https://www.smarfle.com/p/' . $this->slug . '/book' . self::SOURCE;
    }
}
