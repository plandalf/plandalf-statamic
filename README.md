# Plandalf for Statamic

Place a buy button, an inline Checkout or a Deadline timer in a Statamic 5 or 6 site. Sellers need a Plandalf account.

**Checkouts** · Free for your first $2k in sales.

## Install and configure

Until the package is on Packagist, run these commands from your project root to install the plugin from GitHub.

```sh
composer config repositories.plandalf vcs https://github.com/plandalf/plandalf-statamic.git
composer require plandalf/statamic-plandalf:^1.0
```

See the [Plandalf setup guide](https://plandalf.com/docs/websites/statamic).

- On Statamic 6, open Plandalf settings in the control panel's Addons area.
- On Statamic 5, run `php artisan vendor:publish --tag=plandalf-config` and edit `config/plandalf.php`.

Set the host to your shop's Plandalf hostname without a scheme, port or path. The default is `admin.plandalf.dev`. Only subdomains of `plandalf.dev` are accepted. **Deadline timers require your shop's own host.** Choose test or live mode for Checkouts. The default is live. Clear any cached pages after changing settings with `php please static:clear`.

## Add to a template

Replace the example slugs with your own. These examples use test mode.

### Antlers

```antlers
{{ plandalf:checkout slug="course" label="Buy course" frame="slideout" mode="test" }}
{{ plandalf:embed slug="course" mode="test" }}
{{ plandalf:timer slug="summer" frame="bar" }}
```

### Blade

```blade
<s:plandalf:checkout slug="course" label="Buy course" frame="slideout" mode="test" />
<s:plandalf:embed slug="course" mode="test" />
<s:plandalf:timer slug="summer" frame="bar" />
```

Every tag needs a slug. Omit mode to use the site default. The buy button defaults to “Buy now” and a modal. Other frames are slideout, bottom and fullscreen. Optional button parameters include `size`, `class` and `timer` (the Deadline timer slug to apply). Deadline timer frames are inline (default), bar and banner.

## Let editors choose

In a Bard or Replicator blueprint, create a set with the handle `plandalf` and import the Plandalf fieldset. The set definition in YAML looks like this.

```yaml
plandalf:
  display: Plandalf
  fields:
    - import: 'plandalf::plandalf'
```

Render the set inside your existing Antlers field loop. Keep the branches for your other sets and Bard text.

```antlers
{{ if type == "plandalf" }}
    {{ partial:plandalf::element }}
{{ /if }}
```

Editors can now add the set, choose the element and fill in the slug and display options.

**Button class** defaults to `button`. Enter your theme’s CSS classes separated by spaces. Clear the field to omit the class attribute. Use `class="buy primary"` on a tag to override it in a template.

## Browser requests

On Statamic frontend HTML pages with these elements the visitor's browser loads
`https://<host>/js/plandalf-sdk.js` once, asynchronously. Enable **Load on every page** (`sitewide`) to include it on all Statamic frontend pages. This is off by default. The script communicates with Plandalf to display Checkouts and Deadline timers. The addon makes no server requests to Plandalf and needs no API key.

If you use a content security policy, allow the configured script origin. The addon uses Laravel Vite's CSP nonce when present. Exclude pages using per-request nonces from static HTML caching.

## Test before you sell

Test needs your site's address in Plandalf under **Settings → Advanced → Test domains**, and a Stripe test account. Without both, buyers get a live checkout even when the mode is Test. Look for the yellow **Test mode** strip before you pay with a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).

## Development

Run `composer test` for the standalone checks.

Released under the [MIT license](LICENSE).
