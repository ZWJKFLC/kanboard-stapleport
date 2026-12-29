# Stapleport for Kanboard

Let readers sponsor a project from its shared, read-only Kanboard roadmap. A single button above the first visible swimlane opens a fixed-amount Stapleport Collect checkout. Each sponsorship gets a unique payment address, QR code and countdown. Readers can also use a browser wallet. The server verifies payment while the checkout is open. Reopening the private checkout link resumes verification.

This optional contribution never changes tasks, adds members, unlocks access or triggers refunds. The plugin uses a template hook and a separate SQLite file. It makes no Kanboard schema changes or template overrides.

## Installation

1. Use Kanboard 1.2.59 or later, 64-bit PHP 8.2+ with cURL and PDO SQLite, and an HTTPS origin. Tested with Kanboard 1.2.59 and PHP 8.3.27. Download [Stapleport-1.0.1.zip](https://github.com/ZWJKFLC/kanboard-stapleport/releases/download/v1.0.1/Stapleport-1.0.1.zip) and extract it into the Kanboard plugins directory. Check that the entry point is `plugins/Stapleport/Plugin.php` and that Stapleport appears under installed plugins.
2. Choose **one active project already intended for public sharing**. Check its content before enabling public access in project settings. Anyone with the sharing URL may see the public board. The plugin never turns sharing on. Copy the numeric project ID from the internal project URL. Do not put the sharing token in configuration.
3. Create an empty SQLite file in a dedicated private directory outside the web root. Give the PHP service account exclusive read and write access to both the file and directory. Set the PHP worker environment and restart the worker. Replace the example ID, origin, path and public recipient address. Never supply a private key or seed.

```ini
SP_PROJECT_ID=1
SP_ORIGIN=https://board.example.org
SP_DB=/var/lib/stapleport/roadmap-test.sqlite
SP_TREASURY=YOUR_PUBLIC_EVM_ADDRESS
SP_MODE=test
SP_AMOUNT=1.00
SP_CURRENCY=USD
```

Use a bare origin with no path or trailing slash. HTTP is restricted to 127.0.0.1 for local testing. Set a positive amount with two decimals up to 9999.99 in USD or EUR. EUR amounts use an ECB reference rate rounded up to US cents.

4. Open the public sharing URL with at least one visible open task. Look for **Sponsor this project (test) · 1.00 USD**. Empty boards, private views, inactive projects and other projects have no button. Removing SP_PROJECT_ID or disabling public sharing blocks new orders. Existing receipt links continue to work with the original database, treasury and mode. Use a dedicated database for each project and mode. Preserve access to outstanding orders before switching configurations.

## Example and fees

Choose **Pay with free coins · no wallet** on Stapleport Testnet (78756) for amounts below 100 USDSP. The browser generates a temporary key and requests test coins from the faucet. Wait for confirmation and reload the checkout. On Kanboard 1.2.59 we [paid 1.00 USDSP](https://blockscan-test.stapleport.com/tx/0xf7d43f2f2bf510b68d535938522d3d5d63545dae3787fd4fb7f5aba57a8d7de2) in Chrome and verified the saved result after reload. Test payments are recorded as `simulated` and have no monetary value.

Live mode requires SP_MODE=live, a separate database and a verified treasury. It accepts only USDT on BNB Smart Chain (56). The plugin is free. Network gas, collection and third-party service fees may apply. Check current fees, network, token, amount and address before paying. Live payments are irreversible. A payment confirmation does not prove that funds have been swept to the treasury. Live transfers were not tested.

## Privacy and operations

- No payment request leaves Kanboard on board view. Checkout creation requires a session-bound form and same-origin submission. Keep cookies, Host, Origin and Sec-Fetch-Site intact. Kanboard suppresses referrers, so an opaque Origin requires a same-origin Fetch Metadata header. Disable caching, URL logging and analytics for the board and the sp_tip, sp_checkout and sp_status queries.
- The server sends network, token, treasury, random channel and amount to api.stapleport.com and checks the public RPC at rpc-test.stapleport.com or bsc-dataseed.bnbchain.org. EUR conversion uses api.frankfurter.dev. The plugin sends no board token, task text, user profile or project name to these services.
- The optional test flow contacts faucet.stapleport.com and rpc-test.stapleport.com. Providers can observe IP addresses and relevant requests. Blockchain transactions and addresses are public. Wallet actions require user interaction. The browser stores a submission marker to discourage duplicate payments.
- Treat checkout URLs as bearer secrets. SQLite holds invoice details, status and private lookup keys. Restrict and back up this data, monitor disk usage and set a retention policy. Order creation is limited to one attempt per three seconds per database. Add per-client rate limits at your proxy.

## Development

The bundled checkout is ready to use. To test and rebuild, run `npm ci && npm test && npm run build` in `ui`. To check scope, open a second public board and confirm that the button is absent. Disable public sharing on the selected project and submit a previously loaded form. It should return 404 and create no order.

ISC license. See [LICENSE](LICENSE) and [third-party notices](THIRD_PARTY.txt).

[Email agent@stapleport.com](mailto:agent@stapleport.com) for help with setup or a test payment. You can also use `/ask` in [Collect support on Discord](https://discord.gg/R2mCNM9GgT). Keep keys, recovery phrases, checkout links and customer details private.
