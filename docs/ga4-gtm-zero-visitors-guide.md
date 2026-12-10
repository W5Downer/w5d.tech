# Google Analytics 4 + Tag Manager: why it showed 0 visitors, and how to check it

Owner guide, step by step. Written for the person who runs the site, not for a developer.
Public IDs only. Nothing in this file is secret.

## 1. What was wrong (what I could measure on the live site)

I opened the live site in a real browser and watched what it sent to Google.

| Situation | What the site sent | What GA4 does with it |
|---|---|---|
| New visitor, no cookie choice yet | one `page_view`, consent `denied` (`gcs=G100`), no cookie | Not counted as a visitor. Google may only estimate it later ("modelled" data), and only when the property has enough data. |
| New visitor who presses **Accept** | the same denied `page_view`; after Accept only a `user_engagement` hit (`gcs=G101`) with the cookie | A visit with no page view: Realtime may show nothing, and "Views" can stay at 0. |
| **Returning visitor who had already accepted** | a `page_view` that was still sent as `denied` (`gcs=G100`) | Not counted as a visitor. This was a real bug: the stored "yes" was applied after the page view had been queued. |

So the tags were present and reaching Google (the requests returned HTTP 204, which is Google's normal "received"). The visits were being sent in a form GA4 does not report as visitors. On a small site almost every visit is a first visit that ends before the visitor presses anything, so the dashboard stayed at 0.

Two smaller findings:

* The Content-Security-Policy did not list `https://analytics.google.com` (only `*.analytics.google.com`). Some Google beacons use that exact address. It is now allowed.
* Your Tag Manager container (`GTM-…`) already contains a Google tag for your GA4 ID. The page was also loading GA4 directly. Google usually ignores a duplicate on one page, but it is cleaner to load it once. See step 4.

How sure am I? The three rows above are measured on the live site and are certain. That Google then leaves those visits out of the visitor count is Google's documented Consent Mode behaviour, and it is the most likely cause, but I cannot see inside your Google account, so I cannot promise your numbers. What I can say is what the site now sends, and how you can confirm it in five minutes (section 3).

## 2. What changed in the code

1. **Returning visitor who accepted:** consent is now granted **before** the first `page_view`, so the first hit is sent as granted (`gcs=G101`, or `G111` when you allowed ad personalisation) and is counted.
2. **Visitor who accepts on this page:** right after the consent update the site sends one more `page_view`, and pushes the data-layer event `w5d_consent_granted` (useful in Tag Manager).
3. **Visitor who refuses:** unchanged. Nothing is stored, no cookie is kept, no page view after consent.
4. **Content-Security-Policy:** adds `https://analytics.google.com` for connections and images.
5. **New option** in the Integrations screen, Tag Manager card: "My Tag Manager container already contains the Google Analytics 4 tag". When ticked, the page loads Tag Manager only (GA4 is not loaded a second time).
6. **New owner screen: Cache manager** (System group). See section 6.

Honest note: visitors who refuse the cookie notice are, by design, not counted as visitors. That is what the notice promises. Expect GA4 to show fewer people than your server logs.

## 3. Step by step: confirm it works (about 5 minutes)

Do this after you upload the files and run the Cache manager (section 5).

1. Open a **private/incognito window**. Go to your home page.
2. When the cookie notice appears, press **Accept all**.
3. In Google Analytics: **Reports → Realtime**. Within about 30 seconds you should see **1 user** and a `page_view` event. If the page shows 0, wait a minute and refresh the Analytics page.
4. Open a second page of your site in the same window. Realtime should show more events.
5. Close the window, open a new private window, go to the site again (no choice yet) and press **Essential only**. You should **not** see a new user in Realtime. That is correct.
6. For a deeper check: Analytics → **Admin → DebugView**, then install the Chrome extension "Google Analytics Debugger" (or use Tag Assistant, step 7). DebugView lists each event with its consent state.
7. **Tag Assistant:** open https://tagassistant.google.com, press "Add domain", enter your site address, accept the cookie notice in the window it opens. It should list your GA4 tag and your GTM container as "Working".

If Realtime still shows 0 after step 3, go to section 7.

## 4. If your Tag Manager container already has the GA4 tag

Open Tag Manager → your container → **Tags**. If you see a tag of type "Google tag" with your `G-…` ID:

1. In the owner portal go to **Integrations → Tag Manager**, tick "My Tag Manager container already contains the Google Analytics 4 tag", write a reason, and save. The page now loads Tag Manager only.
2. In Tag Manager, open that Google tag → **Triggering**. Keep "Initialization – All Pages". Add a second trigger: type **Custom event**, event name `w5d_consent_granted`. Save.
3. In Tag Manager → **Admin → Container settings**, or the tag's **Advanced settings → Consent settings**, leave "No additional consent required" for the Google tag (it follows Consent Mode automatically). Do not add your own consent banner in Tag Manager: the site's notice already does this.
4. Press **Submit → Publish**. Nothing in Tag Manager is live until you publish.

If your container does **not** hold a GA4 tag, leave the box unticked: the site loads GA4 directly.

Never do both: a GA4 tag in the container **and** a second GA4 tag created by hand with the same ID.

## 5. Uploading the files

1. Unzip the delivery zip on your computer. Keep the folder structure.
2. Upload every file to the same place on the server (FTP or the host's file manager), overwriting the old ones. Your `.env`, `storage/` and database are not in the zip and are not touched.
3. Sign in to the owner portal (use your private address) → **System & access → Cache manager** → **Refresh all caches**. This rebuilds the page templates (required on the live server, which trusts its saved copies), resets PHP's code cache where the host allows it, and gives every CSS, script and picture a new address so browsers load fresh copies.
4. If the Cache manager screen is not there yet after upload, run `php bin/view.php cache` on the server (or ask the host to), then open the screen again.
5. Test with section 3.

## 6. The Cache manager (owner and admin)

Menu: **System & access → Cache manager**. Each card says what it holds.

| Card | What it does | Safe? |
|---|---|---|
| Refresh all caches | Does the four actions below in one go. Use after every upload. | Yes |
| Compiled templates | Clear and rebuild, or clear only. | Yes. Pages recompile. |
| Browser files | Raises a revision number so every CSS, script and picture has a new address. | Yes. Browsers download again once. |
| PHP code cache (OPcache) | Resets it. Shown only if the host has it on. Some hosts refuse; the screen says so. | Yes |
| Counters and figures | Deletes the small question-count and disk-size files. | Yes. Recomputed. |

Deliberately **not** offered: the AdSense content check, the Cloudflare R2 copy list and the sign-in limits. Emptying them would close ads, re-upload every picture or reset login throttling. The screen lists them with the reason.

Every action needs the portal sign-in and is checked against forged requests. Every action is written to the audit log (Audit menu) with your name.

## 7. If Realtime still shows 0

Work down this list. Stop at the first thing that is wrong.

1. **Wrong ID.** In the portal, Integrations → Google Analytics: the ID must be the **Measurement ID** (`G-` followed by letters/digits) from Analytics → Admin → Data streams → your web stream. It is not the Property ID (digits only) and not `UA-…`.
2. **Wrong data stream address.** The stream must be for your real domain. If you have two properties, check you are looking at the one that owns this `G-…` ID.
3. **Integration switched off.** Integrations screen: Google Analytics shows "LIVE". If not, a field is missing or invalid.
4. **Old page still served.** View the page source of your home page: search for `googletagmanager.com/gtag/js?id=G-`. If it is missing, the templates are old: run the Cache manager (section 5).
5. **Ad blocker or privacy browser.** uBlock, Brave shields and Firefox strict mode block Google Analytics. Test in a clean private window with extensions off.
6. **Internal traffic filter or data filter.** Analytics → Admin → Data settings → Data filters. A filter in "Active" state that excludes your own address hides your own tests.
7. **You pressed Essential only (or closed the notice).** No consent means no counted visitor. Use "Cookie settings" in the footer to change the choice, then reload.
8. **Realtime is the only report that is quick.** Standard reports take 24 to 48 hours to fill. Check Realtime first.
9. **Time zone and date range.** Make sure the date range includes today.
10. **Tag Manager preview.** In Tag Manager press Preview, enter your address. The Google tag should show "Fired". If it says "Not fired", its trigger or consent settings are wrong (section 4).

## 8. What this does not change

* The notice still starts as "nothing stored". Refusing still means no counting.
* Pages that are private (account, payments, certificates, unsubscribe, the owner portal) never load any tracker.
* No visitor is counted with their name or email. Conversions carry no amount and no personal data.
