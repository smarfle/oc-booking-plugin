# Smarfle Booking for October CMS

Adds your [Smarfle](https://www.smarfle.com) online booking form and a Book now button to an October CMS site. Smarfle is field service software for home service businesses such as pest control, cleaning, lawn care, HVAC and plumbing companies.

Visitors pick a service, a day and a time that is open in your Smarfle calendar. The booking arrives in Smarfle as a job or, if you approve bookings yourself, as a request.

## Requirements

- October CMS 4 and PHP 8.2 or newer
- A Smarfle account with online booking turned on. Smarfle is a paid service, from $19 a month after a 14-day trial. The plugin itself is free.

## Setup

1. In Smarfle, open **Calendar**, then **Booking Settings**, and copy your booking link.
2. In October, open **Settings**, then **Smarfle Booking**, paste the link and save.
3. Add the **Smarfle Booking** component to a page or a layout.

The layout needs the usual `{% styles %}` and `{% scripts %}` tags.

## The component

The booking form inside a page. It grows and shrinks with its content:

```twig
url = "/book"

[smarfleBooking]
==
{% component 'smarfleBooking' %}
```

A button in the corner of every page that uses the layout. A click opens the form on top of the page:

```twig
[smarfleBooking]
display = "right"
buttonText = "Book now"
buttonColor = "#2563eb"
==
{% component 'smarfleBooking' %}
```

| Property | Values |
| --- | --- |
| `display` | `form`, `button`, `right` or `left` (a button in the bottom right or left corner) |
| `thankYouPage` | A page of your site that opens after a booking, such as `thank-you` |
| `buttonText` | The text of the button |
| `buttonColor` | A color such as `#2563eb`. The text turns black or white, whichever is easier to read |

The component is also a page snippet, so editors can put it in the text of a page. Without JavaScript, the form and the button lead to your booking page on smarfle.com.

## After a booking

Scripts on the page can listen for the `smarfle:booked` event, for example to count bookings in your analytics:

```js
document.addEventListener('smarfle:booked', (event) => {
  console.log(event.detail.status); // "scheduled" or "requested"
});
```

## Privacy

The form is a frame from `https://www.smarfle.com`. What visitors type goes straight to your Smarfle account and is not stored in October. The plugin sets no cookies of its own, sends nothing from your server and adds no database tables.

If your site sends a Content Security Policy, allow `https://www.smarfle.com` in `frame-src`.

## Help

Write to [support@smarfle.com](mailto:support@smarfle.com) or use the [contact page](https://www.smarfle.com/contact).

## License

MIT, see [LICENSE.txt](LICENSE.txt). The Smarfle name and logo belong to Rathly LLC. Smarfle is not affiliated with or endorsed by Responsiv Pty Ltd, the makers of October CMS.
