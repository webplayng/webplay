# Webplay website

The public website for Webplay hosting: plain PHP 8.2+ and MySQL, hand-written HTML, CSS and JavaScript. There is no framework and nothing to compile.

## Where things are

| Folder | What is in it |
| --- | --- |
| `public/` | Everything browsers can reach: `index.php`, styles, scripts, pictures |
| `app/views/` | The HTML of each page |
| `app/lib/` | Database, domain search and contact form code |
| `app/bootstrap.php` | Company name, phone numbers, email, address |
| `database/` | `schema.sql` makes the tables, `seed.sql` fills in the starting content |
| `tools/artwork/` | The source of the 3D pictures. Not needed on the server |

## Put it on a cPanel server

1. Create a MySQL database and user, then import `database/schema.sql` and `database/seed.sql` in phpMyAdmin.
2. Upload `app/` to your home folder, next to `public_html` and not inside it.
3. Upload the contents of `public/` into `public_html`, including the hidden `.htaccess` file.
4. Copy `app/config.sample.php` to `app/config.php` and fill in the database details and a long random `secret`.
5. Choose PHP 8.2 or newer, with the `curl`, `mbstring` and `pdo_mysql` extensions.

For a subdomain, keep `app/` beside that subdomain's folder in the same way.

`app/config.php` holds your password and is ignored by git. Never add it to this public repository.

## Everyday changes

- **Hosting plans and prices:** the `plans` table. Prices are in naira a year.
- **Domain extensions and prices:** the `domain_extensions` table. An empty price is not shown.
- **Questions and answers:** the `faqs` table. Its `page` column says where each one appears: `home`, `domains`, `transfer` or `whois`.
- **Dollar prices:** naira price plus 15%, converted at the market rate, which the site refreshes once a day (free public data, saved in `exchange_rate`). To set your own rate, use `naira_per_dollar` in `app/config.php`. The 15% is in `app/lib/currency.php`.
- **Who sees naira:** visitors with a Nigerian internet address. Everyone can change it with the switch. Refresh the address list yearly with `tools/update-nigeria-ips.php`.
- **Header and footer:** every page includes the same two files, `app/views/header.php` and `app/views/footer.php`, so one change shows everywhere.
- **Menus:** `app/pages.php`. It also lists the pages that are not built yet.
- **Client logos:** put the picture in `public/assets/img/clients/` and its file name in the `clients` table. Clients without one show a placeholder.
- **Newsletter sign-ups:** the `subscribers` table.
- **Messages from the contact form:** the `enquiries` table.
- **Web design price:** `app/views/home.php`, and the answer about it in `faqs`.
- **Colours:** the first lines of `public/assets/css/site.css`.

## How the domain searches work

The site asks the official registries directly (RDAP, the replacement for whois), so it needs no key or paid service and does not depend on WHMCS. `app/lib/domains.php` checks the extensions in `domain_extensions`. `app/lib/whois.php` reads the details and runs the transfer check. Whois Search also covers extensions we don't sell, using IANA's list of registries, which is saved in `whois_servers` and refreshed weekly. Answers are kept for 10 minutes, and each visitor can make 15 searches a minute.

## Run it on your computer

Fill in `app/config.php`, then run `php -S localhost:8000 -t public` and open http://localhost:8000.

## Credits

Inter and Plus Jakarta Sans typefaces (SIL Open Font License, see `public/assets/fonts`). Icons from Lucide (ISC licence). The photos of people are AI-generated, not real staff or customers.
