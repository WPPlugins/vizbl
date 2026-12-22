=== Vizbl — Room Visualizer & Virtual Try-On for online stores ===
Contributors: vizbl
Tags: room visualizer, virtual try-on, augmented reality, 3d, woocommerce
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI-powered: assistant, room view, try-on and cart in one widget.

== Description ==

Vizbl adds a button to your WooCommerce product pages. A shopper presses it and sees the product:

* **3D & AR** (Vizbl Core AR): the product's 3D model on the page, and in AR through the phone camera.
* **Rugs and flooring** (Vizbl Room Viewer): the product in a photo of the shopper's own room, at its real size.
* **AI try-on**: clothing, eyewear and accessories on a photo of the shopper.

The widgets are a service of Vizbl (https://vizbl.com) and need a Vizbl account. You connect the account from the plugin in one step: no keys to copy. Once connected, the plugin sends your published products to Vizbl, so you can link each product to its 3D model, rug, flooring or image on the Products screen of the plugin. Try-on products can be linked from the product image on their own.

What the plugin gives you in WooCommerce → Vizbl:

* **Home**: the setup steps and Claire, an assistant that answers questions about your buttons, products and storefront.
* **Products**: which products show a button, and what each one opens.
* **Buttons**: which buttons show to shoppers, their text, style, and where they go on the product page: after Add to cart, under the price, as a floating button, or wherever you put the "Vizbl" block or the `[vizbl_button]` shortcode.
* **Billing**: your Vizbl token balance. Tokens are bought in your Vizbl account; the plugin does not take payments.
* **Account**: the connected Vizbl account, and disconnecting it.

The plugin also keeps plain action buttons that need no Vizbl account: open a page in a window (a size guide, a booking form), download a file, or open a link (WhatsApp, email) with the product name filled in. Another service can add its own page, file or link button through a preset link that you approve; the plugin never loads another service's script.

The plugin is free and every feature in it works without a paid plan. Styling a button uses the plugin's own settings (look, colors, shape, width); no custom CSS is stored or printed.

Buttons follow the selected variation. The storefront script loads on product pages only.

= Source code =

The admin screens and the storefront script in `assets/` are built from human-readable source, published at https://github.com/VIZBL/vizbl-woocommerce with the build steps.

== External services ==

The plugin contacts the services below. Nothing is sent before you connect a Vizbl account or set up a button that needs it. No customer or order data is ever sent.

**Vizbl** (https://vizbl.com), operated by VIZBL Systems. Terms of use: https://vizbl.com/legal/terms-of-use. Privacy policy: https://vizbl.com/legal/privacy-policy.

* **Connecting your account.** When you press Connect, the plugin registers a connection request with the Vizbl API (api.vizbl.com), sending your store address, and opens Vizbl's approval page in a window. After you approve, the plugin exchanges a one-time code for a key bound to your store. Disconnecting tells Vizbl to revoke that key.
* **Your catalog.** While the store is connected, the plugin sends your published products to the Vizbl API in the background, after connecting and whenever a product changes: product and variation ids, title, page address, image addresses and sizes, SKU, price, product type, categories, tags, and variation names and options. When a product is unpublished or deleted, its id is sent so that Vizbl stops showing a button for it.
* **Products, models and balance.** The Products and Billing screens read your Vizbl models, the links between products and models, and your token balance from the Vizbl API.
* **The storefront button.** On a product page that has a Vizbl button, the page loads Vizbl's loader script from Vizbl's CDN (cdn.vizbl.com). The loader sends the store's public key and the id of the product or selected variation to the Vizbl API to learn whether the product has something to show. When a shopper opens a widget, its script loads from the same CDN and works with the same API.
* **Claire, the assistant.** Opening Home sends nothing. Nothing is sent until you ask Claire something. Then your message and what Claire needs to answer it go to the Vizbl app (store-app.vizbl.com), which uses Anthropic's Claude model to answer: your buttons and their placement, the active theme's name, product names, categories, tags, SKUs and variation names, and the names of your custom product fields and attributes with how many products fill them (never their values). Vizbl keeps the conversation so that you can continue it. For a day after you ask something, opening Home also asks the Vizbl app how many of today's questions are left. Anthropic's privacy policy: https://www.anthropic.com/legal/privacy.

**Services you connect yourself.** A preset link you paste is downloaded once to show you what that service asks for. After you approve it, the service may receive signed product events (product id and event type) at the address in its preset. Each such service has its own terms and privacy policy, shown on its preset card before you approve it.

== Installation ==

1. Install and activate the plugin. WooCommerce must be active.
2. Open WooCommerce → Vizbl and press Connect. Sign in to Vizbl, or create an account, and approve the store.
3. On Products, link products to their models. On Buttons, choose where the buttons go on product pages.
4. Open a product page to see the button.

== Frequently Asked Questions ==

= Do I need a Vizbl account? =

For the 3D, AR, room and try-on widgets, yes: they run on Vizbl. Plain buttons (pages, files, links) work without one.

= Does it slow down my store? =

No. One small script loads on product pages only, after the page content. A widget's script loads when a shopper opens it.

= What does it cost? =

What shoppers open is free for now. AI generations (try-on, 3D from photos) are paid in Vizbl tokens. See https://vizbl.com/pricing.

= Can Vizbl change my products? =

No. Vizbl reads the product data listed under External services. It cannot edit products, prices or orders, and it never receives customer or order data.

== Screenshots ==

1. A rug from the store in a room photo, at its real size. The shopper changes the size, the rug or the room.
2. Wall art on a wall, at the print's real size.
3. Flooring laid across a whole room.

== Changelog ==

= 0.1.0 =
* First release: connecting a Vizbl account, catalog sync, product links, the storefront button with placement after Add to cart, under the price, floating, block and shortcode, the token balance, and the Claire assistant.
