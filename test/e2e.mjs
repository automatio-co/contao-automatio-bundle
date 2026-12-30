// Works the bundle in a real Contao with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk, saveTemplateDraft } from "../automatio-php/testing/desk-check.mjs";
import { execFileSync } from "node:child_process";

const base = "http://127.0.0.1:8080";
const browser = await chromium.launch();

async function signIn(name) {
  const page = await (await browser.newContext({ viewport: { width: 1360, height: 900 } })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  page.on("console", (message) => message.type() === "error" && console.log("console:", message.text().slice(0, 300)));
  await page.goto(`${base}/contao/login`);
  await page.locator('input[name="username"]').fill(name);
  await page.locator('input[name="password"]').fill("Test-password-1");
  await page.locator('button[type="submit"]').first().click();
  await page.waitForURL((url) => !url.pathname.includes("login"));
  return page;
}

const read = (page, token) =>
  page.evaluate(async (token) => {
    const response = await fetch("/contao/automatio/desk", { method: "POST", body: new URLSearchParams({ do: "read", text: "https://example.com", REQUEST_TOKEN: token }) });
    return [response.status, await response.text()];
  }, token);
const token = (page) => page.evaluate(() => document.documentElement.innerHTML.match(/REQUEST_TOKEN[^A-Za-z0-9_-]+(?:quot;)?[^A-Za-z0-9_-]*([A-Za-z0-9_.-]{20,})/i)?.[1] ?? window.Contao?.request_token);

let page;
try {
  page = await signIn("boss");
  await page.locator("#main a, nav a").filter({ hasText: /^\s*News\s*$/ }).first().click();
  await page.waitForTimeout(800);
  // Through the menu, which loads the page without a page load.
  await page.getByRole("link", { name: "Research", exact: true }).first().click();
  await page.locator(".automatio-desk__text").waitFor();
  assert.equal(await page.locator(".automatio-desk__text").count(), 1);
  const saved = await checkDesk(page, { shot: "shots/panel.png" });
  // Insert tags from an answer are stored as text, in the headline too.
  await saveTemplateDraft(page);
  const stored = execFileSync("php", ["test/stored.php", "127.0.0.1", "3306", "contao"], { encoding: "utf8" });
  assert.match(stored, /Heat pumps &#123;&#123;date::Y/);
  assert.ok(!stored.includes("{{"), `An insert tag would run: ${stored}`);
  assert.match(saved.message, /Saved as unpublished news/);
  await page.goto(saved.url);
  await page.getByText("moves heat instead").first().waitFor();
  await page.screenshot({ path: "shots/draft.png", fullPage: true });
  await page.goto(`${base}/contao?do=automatio_research`);
  const mine = await token(page);
  assert.match((await read(page, mine))[1], /for examples/);
  assert.equal((await read(page, "wrong"))[0], 400);

  // A group without the module has no menu entry and gets no answer.
  const reader = await signIn("reader");
  assert.ok((await reader.getByRole("link", { name: "News", exact: true }).count()) > 0);
  assert.equal(await reader.getByRole("link", { name: "Research", exact: true }).count(), 0);
  const [status, text] = await read(reader, await token(reader));
  assert.equal(status, 403, text);
  console.log("The bundle works in Contao.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" });
  throw error;
} finally {
  await browser.close();
}
