# Car parts shop | QA portfolio

## Test plan

Run against an isolated local PHP and MySQL installation using the sample database from the [setup guide](../README.md). Use a clean browser context per test. The first brand must have models and all sample prices must be positive. Record OS, browser version, commit, actual outcome and evidence for each failure. Repeat cart tests on a case-sensitive filesystem.

Prioritize the cart and filters. Exclude real purchases, email delivery and payment processing. For a release candidate, require passing cart and filtering tests, no open high-impact issues and a recorded outcome for every case.

## Test cases

| ID | Action | Expected result |
| --- | --- | --- |
| 01 | Submit the home form without a brand | Brand is invalid and the page stays open |
| 02 | Pick the first brand | Model options load without a refresh |
| 03 | Set the maximum to the lowest whole price plus one | Some results remain and none exceed the limit |
| 04 | Set the maximum to zero | Empty state and no positive prices |
| 05 | Open the cart in a fresh session | Empty cart message |
| 06 | Add a part, increment it, then remove it | Quantity goes from one to two, then the cart is empty |
| 07 | Enter an incomplete email address | Email field is invalid |
| 08 | Add an item and open a second browser context | The second cart stays empty |
| 09 | Change brands after selecting a model | The old model clears and new options match the new brand |
| 10 | At 375 px width, open the catalog and cart | Filters, prices and removal controls are reachable |

## Regression suite

Cases 01–07 are implemented in [Python with Playwright](test_shop.py). Cases 08–10 are manual. Run from the repository root with the local server running.

```sh
python -m pip install playwright
python -m playwright install chromium
python qa/test_shop.py
```

Set SHOP_URL to the local project directory if its URL differs from the default. No checkout or contact request is submitted.

## Local verification

All seven Playwright cases passed on Linux with Chromium, PHP 8.4, MariaDB 11.8 and the sample data from `SQLkodSaInsertom.sql`. Additional browser checks covered separate sessions, changing brands, and the cart at 375 px and 1440 px. The sample catalog contained 95 products, 33 vehicle models and 10 categories.

## Resolved defects

### CART-01 · Cart requests failed on case-sensitive filesystems

The catalog and cart previously requested `handleKorpa.php`. Both now use the tracked spelling [Handlekorpa.php](../Handlekorpa.php). Case 06 verifies adding a part, increasing its quantity and removing it.

### FILTER-02 · A maximum of zero returned all products

The catalog now checks whether the maximum is null. A blank maximum leaves the results unrestricted and zero excludes the positive-price sample products. Cases 03 and 04 cover positive and zero limits.
