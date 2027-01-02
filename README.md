# Webplay website

The public website for Webplay hosting: plain PHP 8.2+ and MySQL, hand-written HTML, CSS and JavaScript. There is no framework and nothing to compile.

## Where things are

Every page is its own PHP file in this folder, and the whole folder goes on the server as it is.

| File or folder | What it is |
| --- | --- |
| `index.php` | The home page |
| `domains.php`, `domain-transfer.php`, `whois.php` | The Domains pages |
| `vps.php`, `esim.php`, `about.php` and so on | Pages in the menu that still show a short "on the way" message |
| `app/views/` | Parts that pages share: `header.php`, `footer.php`, the search box, the contact form |
| `app/pages.php` | The header and footer menus |
| `app/bootstrap.php` | Company name, phone, email and address. Every page includes it first |
| `app/lib/` | Database, domain search, currency and form code |
| `assets/` | Styles, scripts, fonts and pictures |
| `search.php`, `newsletter.php` | Answer the search boxes and the newsletter form |
| `database/` | `schema.sql` makes the tables, `seed.sql` fills in the starting content |
| `setup.php` | Sets up the site once. Delete it afterwards |
| `tools/` | Not needed on the server |

## Put it on a cPanel server

1. Create a subdomain for testing, such as `new.yourdomain.com`, and give it PHP 8.2 or newer in "MultiPHP Manager".
2. Upload all the files into the subdomain's folder, including the hidden `.htaccess` file.
3. In "MySQL Databases", create a database and a user, and add the user to the database with all privileges.
4. Open `setup.php` on the subdomain in your browser and type in those details.
5. Delete `setup.php`.

The site always uses https, so run "SSL/TLS Status" > "Run AutoSSL" in cPanel if the browser warns about the certificate.

`app/config.php` holds your password and is ignored by git. Never add it to this public repository.

## Everyday changes

- **Hosting plans and prices:** the `plans` table. Prices are in naira a year.
- **Domain extensions and prices:** the `domain_extensions` table. An empty price is not shown.
- **Questions and answers:** the `faqs` table. Its `page` column says where each one appears: `home`, `domains`, `transfer` or `whois`.
- **Dollar prices:** naira price plus 15%, converted at the market rate, which the site refreshes once a day (free public data, saved in `exchange_rate`). To set your own rate, use `naira_per_dollar` in `app/config.php`. The 15% is in `app/lib/currency.php`.
- **Who sees naira:** visitors with a Nigerian internet address. Everyone can change it with the switch. Refresh the address list yearly with `tools/update-nigeria-ips.php`.
- **Header and footer:** every page includes the same two files, `app/views/header.php` and `app/views/footer.php`, so one change shows everywhere.
- **Menus:** `app/pages.php`.
- **Client logos:** put the picture in `assets/img/clients/` and its file name in the `clients` table. Clients without one show a placeholder.
- **Newsletter sign-ups:** the `subscribers` table.
- **Messages from the contact form:** the `enquiries` table.
- **Web design price:** `index.php`, and the answer about it in `faqs`.
- **Colours:** the first lines of `assets/css/site.css`.

## How the domain searches work

The site asks the official registries directly (RDAP, the replacement for whois), so it needs no key or paid service and does not depend on WHMCS. `app/lib/domains.php` checks the extensions in `domain_extensions`. `app/lib/whois.php` reads the details and runs the transfer check. Whois Search also covers extensions we don't sell, using IANA's list of registries, which is saved in `whois_servers` and refreshed weekly. When the Nigerian registry's RDAP service does not answer, the site asks its older whois server, which needs outgoing connections on port 43. If .ng names always say "Could not check just now", ask your hosting company to open that port. Answers are kept for 10 minutes, and each visitor can make 15 searches a minute.

## Run it on your computer

Create a MySQL database, run `php -S localhost:8000` in this folder, and open http://localhost:8000/setup.php.

## Credits

Inter and Plus Jakarta Sans typefaces (SIL Open Font License, see `assets/fonts`). Icons from Lucide (ISC licence). The photos of people are AI-generated, not real staff or customers.
