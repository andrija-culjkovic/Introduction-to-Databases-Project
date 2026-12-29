"""Run with python qa/test_shop.py against a seeded local copy only."""
import os
import unittest
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright, expect

BASE = os.getenv("SHOP_URL", "http://localhost/Introduction-to-Databases-Project/").rstrip("/") + "/"
if urlparse(BASE).hostname not in ("localhost", "127.0.0.1", "::1"):
    raise ValueError("Use a local test shop")


class Shop(unittest.TestCase):
    def setUp(self):
        engine = sync_playwright().start()
        self.addCleanup(engine.stop)
        browser = engine.chromium.launch()
        self.addCleanup(browser.close)
        self.page = browser.new_page(base_url=BASE)
        self.page.set_default_timeout(5000)

    def visit(self, path):
        response = self.page.goto(path)
        self.assertEqual(response.status, 200)
        self.assertNotRegex(self.page.locator("body").inner_text(), "Fatal error|Warning:")

    def test_01_required_brand(self):
        self.visit("index.php")
        self.page.locator(".form-box button").click()
        expect(self.page.locator("#brendSelect:invalid")).to_have_count(1)

    def test_02_models(self):
        self.visit("index.php")
        self.page.locator("#brendSelect").select_option(index=1)
        model = self.page.locator("#modelSelect option").nth(1)
        expect(model).to_be_attached()
        self.assertTrue(model.inner_text().strip())

    def test_03_limit(self):
        self.visit("katalog.php")
        prices = self.page.locator(".price")
        expect(prices.first).to_be_visible()
        amount = int(float(prices.first.inner_text().split()[0])) + 1
        self.page.locator('[name="cena"]').fill(str(amount))
        with self.page.expect_navigation():
            self.page.locator(".filter-form button").click()
        expect(prices.first).to_be_visible()
        for price in prices.all_inner_texts():
            self.assertLessEqual(float(price.split()[0]), amount)

    def test_04_zero(self):
        self.visit("katalog.php?cena=0")
        expect(self.page.locator(".no-results")).to_be_visible()
        expect(self.page.locator(".price")).to_have_count(0)

    def test_05_empty(self):
        self.visit("korpa.php")
        expect(self.page.get_by_text("Vaša korpa je prazna")).to_be_visible()

    def test_06_cart(self):
        self.visit("katalog.php")
        with self.page.expect_response(lambda r: r.url.lower().endswith("/handlekorpa.php")) as reply:
            self.page.locator(".btn-korpa").first.click()
        self.assertEqual(reply.value.status, 200)
        self.assertTrue(reply.value.json()["success"])
        self.visit("korpa.php")
        quantity = self.page.locator('input[type="number"]')
        expect(quantity).to_have_value("1")
        self.page.get_by_role("button", name="+", exact=True).click()
        expect(quantity).to_have_value("2")
        self.page.locator(".btn-delete").click()
        expect(self.page.get_by_text("Vaša korpa je prazna")).to_be_visible()

    def test_07_email(self):
        self.visit("kontakt.php")
        self.page.locator("#email").fill("missing-domain")
        expect(self.page.locator("#email:invalid")).to_have_count(1)


if __name__ == "__main__":
    unittest.main(verbosity=2)
