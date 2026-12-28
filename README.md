# Smarfle Booking

Shows your [Smarfle](https://www.smarfle.com) online booking form on a Joomla site. Smarfle is field service software for home service businesses such as pest control, cleaning, lawn care, HVAC and plumbing companies.

Visitors pick a service, a day and a time that is really open in your Smarfle calendar. The booking arrives in Smarfle as a job or, if you approve bookings yourself, as a request.

## What you need

- Joomla 5 or 6
- A Smarfle account (14-day free trial, then from $19 a month) with online booking turned on

## Set it up

1. In Smarfle, open **Calendar**, then **Booking Settings**, and copy your booking link.
2. In Joomla, open **System**, then **Install Extensions**, and upload the zip file from the [latest release](https://github.com/smarfle/smarfle-booking-joomla/releases/latest).
3. Open **Content**, then **Site Modules**, press **New** and choose **Smarfle Booking**.
4. Paste the booking link, pick a position and the pages, set it to published, and save.

To show the form inside an article, publish it to a position with a name of your own, such as `booking`, and write `{loadposition booking}` in the article.

## After a booking

Choose a **Thank-you Page** to open one of your pages after a booking, for example to count bookings in your analytics. Scripts on the page can also listen for the `smarfle:booked` event:

```js
document.addEventListener("smarfle:booked", (event) => {
  console.log(event.detail.status); // "scheduled" or "requested"
});
```

## Privacy

The form is a frame from `https://www.smarfle.com`. What visitors type goes straight to your Smarfle account and is not stored in Joomla. The extension sets no cookies of its own and sends nothing from your server.

If your site sends a Content Security Policy, allow `https://www.smarfle.com` in `frame-src`.

## Help

Write to [support@smarfle.com](mailto:support@smarfle.com) or use the [contact page](https://www.smarfle.com/contact).

## License

GNU General Public License version 2 or later. See [LICENSE](LICENSE).

The Joomla! name is used under a limited license from Open Source Matters in the United States and other countries. Smarfle and Rathly LLC are not affiliated with or endorsed by Open Source Matters or the Joomla! Project.
