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

Set SHOP_URL to the local project directory if its URL differs from the default. No checkout or contact request is submitted. Execution status at publication is pending. Findings below come from source review.

## Bug reports

### CART-01 · High · Cart requests use inconsistent filename casing

On a case-sensitive server, open the catalog and add the first part. Open the cart and try changing quantity. Expect HTTP 200 with JSON for each action. Both [catalog](../katalog.php) and [cart](../korpa.php) request `handleKorpa.php`, while the tracked file is [Handlekorpa.php](../Handlekorpa.php). Without path rewriting, the request targets a missing file and can return 404. Use a single spelling everywhere and rerun case 06 on Linux.

### FILTER-02 · Medium · Zero maximum behaves like an empty filter

Open [the catalog](../katalog.php), set a maximum price of 0 and submit. Expect no matches with the positive-price fixture. The code converts the value to integer zero, then skips the price clause at `if($cena)`. Use an explicit null check and rerun cases 03–04 plus a blank limit.
