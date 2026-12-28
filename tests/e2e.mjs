// Sets the extension up in a fresh Joomla the way an owner would, then checks the public page. Used by the GitHub job.
import { chromium } from "playwright";
import { execSync } from "node:child_process";
import assert from "node:assert/strict";
import fs from "node:fs";

const SITE = "http://localhost:8080", LINK = "https://www.smarfle.com/p/smarfle-demo-pest-co/book";
fs.mkdirSync("shots", { recursive: true });
const sh = (c) => execSync(`docker compose -f tests/compose.yml ${c}`, { encoding: "utf8", stdio: ["ignore", "pipe", "pipe"] }).trim();
const prefix = sh(`exec -T joomla php -r "require 'configuration.php'; echo (new JConfig)->dbprefix;"`);
const sql = (q) => sh(`exec -T db mysql -N -ujoomla -ptest-only joomla -e "${q.replaceAll("#__", prefix)}"`);
const browser = await chromium.launch();
let page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
const errors = [];
page.on("pageerror", (e) => errors.push(e.message));
const shot = (name, o = {}) => page.screenshot({ path: `shots/${name}.png`, ...o });
const step = (t) => console.log("ok:", t);

try {
  sql("update #__extensions set enabled=0 where element in ('guidedtours','stats')"); // their pop-ups cover the page
  await page.goto(`${SITE}/administrator/`);
  await page.fill('input[name="username"]', "owner");
  await page.fill('input[name="passwd"]', "test-only-password");
  await page.click("#btn-login-submit");
  await page.waitForSelector("body.com_cpanel");
  step("signed in to Joomla");

  await page.goto(`${SITE}/administrator/index.php?option=com_modules&view=select&client_id=0`);
  const card = page.locator("a, .new-module", { hasText: "Smarfle Booking" }).first();
  await card.waitFor();
  assert.match(await page.locator("body").innerText(), /Shows your Smarfle online booking form/);
  await card.scrollIntoViewIfNeeded();
  await shot("1-select");
  step("listed with its description");

  const eid = sql("select extension_id from #__extensions where element='mod_smarflebooking'");
  await page.goto(`${SITE}/administrator/index.php?option=com_modules&task=module.add&eid=${eid}`);
  await page.waitForSelector("#jform_title");
  assert.match(await page.locator("h1").first().innerText(), /Smarfle Booking/);
  assert.ok(!/MOD_SMARFLEBOOKING_/.test(await page.locator("body").innerText()), "an untranslated text is shown");
  // Joomla itself adds one unpublished module when it installs the extension.
  const count = () => sql("select count(*) from #__modules where module='mod_smarflebooking'");
  const before = count();
  await page.fill("#jform_title", "Book online");
  await page.fill("#jform_params_booking_link", "https://example.com/not-a-booking-link");
  await page.click(".button-apply");
  await page.waitForTimeout(1500);
  assert.equal(count(), before, "a wrong link was saved");
  assert.match(await page.locator("body").innerText(), /Paste the booking link from Smarfle/);
  await shot("2-wrong-link");
  step("a wrong link is refused");

  await page.fill("#jform_params_booking_link", LINK);
  await page.click(".button-apply");
  await page.waitForSelector(".alert-success, joomla-alert[type=success]");
  await shot("3-saved");
  const id = sql("select max(id) from #__modules where module='mod_smarflebooking'");
  sql(`update #__modules set position='main-top' where id=${id}`);
  assert.match(sql(`select params from #__modules where id=${id}`), /smarfle-demo-pest-co/);
  step("saved");

  await page.goto(SITE);
  const frame = page.locator("iframe[data-smarfle-booking]");
  await frame.waitFor();
  await page.waitForFunction(() => { const f = document.querySelector("iframe[data-smarfle-booking]"); return f && f.style.height && f.style.height !== "640px"; }, null, { timeout: 30000 });
  const text = await page.frameLocator("iframe[data-smarfle-booking]").locator("body").innerText();
  assert.match(text, /General Pest Control/);
  assert.equal(await frame.getAttribute("title"), "Booking form");
  await shot("4-page", { fullPage: true });
  step(`the real booking form shows, height ${await frame.evaluate((f) => f.style.height)}`);

  await page.setViewportSize({ width: 390, height: 800 });
  await page.reload();
  await page.waitForFunction(() => { const f = document.querySelector("iframe[data-smarfle-booking]"); return f && f.style.height && f.style.height !== "640px"; }, null, { timeout: 30000 });
  assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth + 1), "the page scrolls sideways on a phone");
  await shot("5-phone", { fullPage: true });
  step("fits a phone");

  // From here a stand-in form is used, so no test booking is sent. A fresh window, so nothing comes from its cache.
  page = await (await browser.newContext({ serviceWorkers: "block", viewport: { width: 1280, height: 900 } })).newPage();
  page.on("pageerror", (e) => errors.push(e.message));
  await page.route(/^https:\/\/www\.smarfle\.com\/embed\/book\//, (r) => r.fulfill({ contentType: "text/html", body: `<script>
    parent.postMessage({ type: "smarfle-embed-height", height: 912.2 }, "*");
    window.book = () => parent.postMessage({ type: "smarfle-embed-booked", status: "scheduled" }, "*");</script>` }));
  await page.goto(SITE);
  await page.waitForFunction(() => document.querySelector("iframe[data-smarfle-booking]").style.height === "913px");
  await page.evaluate(() => { window.heard = []; document.addEventListener("smarfle:booked", (e) => window.heard.push(e.detail.status)); window.postMessage({ type: "smarfle-embed-height", height: 50 }, "*"); });
  const form = () => page.frames().find((f) => f.url().includes("/embed/book/"));
  await form().evaluate(() => window.book());
  await page.waitForFunction(() => window.heard.length === 1);
  assert.deepEqual(await page.evaluate(() => [window.heard[0], document.querySelector("iframe[data-smarfle-booking]").style.height]), ["scheduled", "913px"]);
  step("tells the page about a booking, ignores other messages");

  const home = sql("select id from #__menu where home=1 and client_id=0 limit 1");
  sql(`update #__modules set params=json_set(params,'$.thank_you','${home}') where id=${id}`);
  sh("exec -T joomla php cli/joomla.php config:set caching=1");
  for (const round of ["first", "cached"]) {
    await page.goto(`${SITE}/index.php?round=${round}`);
    await page.waitForFunction(() => document.querySelector("iframe[data-smarfle-booking]")?.style.height === "913px");
    await Promise.all([page.waitForURL((u) => !u.search.includes("round")), form().evaluate(() => window.book())]);
  }
  step("opens the thank-you page after a booking, also with caching on");

  sql(`update #__modules set params=json_set(params,'$.booking_link','') where id=${id}`);
  sh("exec -T joomla php cli/joomla.php cache:clean");
  await page.goto(SITE);
  assert.equal(await page.locator("iframe[data-smarfle-booking], .mod-smarflebooking").count(), 0);
  assert.ok(!/warning|notice|fatal/i.test(await page.locator("body").innerText()));
  step("shows nothing without a link");
  assert.deepEqual(errors, []);
} catch (e) {
  await shot("failed", { fullPage: true });
  throw e;
} finally {
  await browser.close();
}
