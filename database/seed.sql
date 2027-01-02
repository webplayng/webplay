-- Starting content.
SET NAMES utf8mb4;

INSERT IGNORE INTO plans (slug,name,tagline,price_naira,disk_mb,bandwidth_gb,db_count,email_count,is_recommended,whmcs_pid,sort_order) VALUES
('starter','Starter','For a first website, a portfolio or a small shop',30000,2000,10,10,20,0,NULL,1),
('standard','Standard','For growing businesses that need more room and more email',60000,5000,20,20,50,1,NULL,2),
('business','Business','For busy websites, bigger teams and several projects',90000,8000,40,50,100,0,NULL,3);

-- An empty price is not shown on the site.
INSERT IGNORE INTO domain_extensions (ext,tagline,rdap_url,price_naira,sort_order) VALUES
('com','Known everywhere. A strong first choice if you sell to customers around the world.','https://rdap.verisign.com/com/v1/',25000,1),
('com.ng','The familiar choice for Nigerian businesses. Free with every hosting plan.','https://rdap.nic.net.ng/',10000,2),
('ng','Short, modern and clearly Nigerian. Good for brands, startups and creators.','https://rdap.nic.net.ng/',20000,3),
('co.uk','The one British customers know best. Good if you trade in the UK.','https://rdap.nominet.uk/uk/',NULL,4),
('org','Trusted for charities, churches, associations and community projects.','https://rdap.publicinterestregistry.org/rdap/',NULL,5),
('net','A solid alternative when the .com is taken, popular with technology companies.','https://rdap.verisign.com/net/v1/',NULL,6),
('info','Clear and neutral. Good for guides, directories and news.','https://rdap.identitydigital.services/rdap/',NULL,7);

INSERT IGNORE INTO faqs (question,answer,sort_order) VALUES
('What is the difference between a domain and hosting?','A domain is your address, such as yourname.ng. Hosting is the space where your website and email live. You need both, and every hosting plan here comes with a free .com.ng domain.',1),
('Can I get email addresses with my own domain?','Yes. Every plan includes them, from 20 addresses on Starter to 100 on Business, so you can use info@yourname.ng in place of a free email account.',2),
('I don''t have a website yet. Can you build one?','Yes. Websites start from {280000}, and the final price depends on what you need. Send us a message about your business and we will give you a quote.',3),
('How do I manage my hosting?','Every plan comes with cPanel, where you create email addresses, upload files and set up databases from your browser. WordPress is included too, so you can build and edit your website without writing code.',4),
('Can I sell hosting to my own customers?','Yes. That is what a reseller account is for. You get your own cPanel reseller account, set your own prices and look after your own customers.',5);

INSERT IGNORE INTO faqs (page,question,answer,sort_order) VALUES
('domains','Should I choose .ng, .com.ng or .com?','If your customers are mostly in Nigeria, .ng or .com.ng tells them straight away that you are local. If you sell to other countries too, .com is the one most people remember. Many businesses register more than one and point them all to the same website.',1),
('domains','What if the name I want is already taken?','Try another ending, or add a short word such as your city or what you do. You can also open the whois details beside a taken name to see when it expires.',2),
('domains','Do I need hosting before I can register a domain?','No. You can register the name today to keep it safe and add hosting whenever you are ready. If you are buying both, every hosting plan already includes a free .com.ng domain.',3),
('domains','How long can I keep my domain?','For as long as you renew it. Domains are registered by the year, and the name stays yours as long as it is renewed before it expires.',4),
('transfer','Will my website or email stop working during the move?','A transfer changes the company that manages your domain, not where your website and email live. They keep working as long as your nameservers stay the same. If your old company also hosts your website or email, tell us first, so we can move those before anything is switched off.',1),
('transfer','What is a transfer code?','It is a password for your domain, also called an EPP code or authorisation code. It proves that you agree to the move. Your current company must give it to you when you ask. Keep it private and do not send it in the form on this page. We will tell you when it is needed.',2),
('transfer','How long does a transfer take?','A .ng or .com.ng domain can move in about a day once it is unlocked and the code is correct. For .com, .net, .org and .info, allow five to seven days.',3),
('transfer','Why can''t I move my domain yet?','The usual reasons are that it is locked, it was registered or moved in the last 60 days, or its owner details were changed in the last 60 days. Domains that are close to expiring are safer to renew first.',4),
('transfer','Is a .co.uk domain different?','Yes. At the moment a .co.uk domain moves when your current company changes its IPS tag to ours, so there is no transfer code. Send us the name and we will give you the tag to pass on.',5),
('whois','What is whois?','Whois is the public record of a domain name. It shows the company that manages it, when it was registered, when it expires and which nameservers it uses.',1),
('whois','Why is the owner hidden?','Most registries and registrars now keep personal details private to protect owners from spam and fraud. When the owner''s name is public, we show it.',2),
('whois','The domain I want is taken. Can I still get it?','Sometimes. You can check the expiry date here and try again if the owner does not renew it, or contact the owner through the company that manages the domain. It is usually quicker to register a similar name.',3),
('whois','My own details are wrong. How do I correct them?','Ask the company that manages your domain to update them. If that is Webplay, send us a message and we will help.',4);

INSERT IGNORE INTO clients (name,logo,sort_order) VALUES
('Astra Polaris Bank',NULL,1),
('Tonimas Group',NULL,2),
('Desteward Group',NULL,3),
('360 Lounge & Bar',NULL,4),
('Olden Nig Ltd',NULL,5),
('Voice of Freedom Ministries',NULL,6),
('TravelNow Logistics','travelnow.webp',7),
('SevenStar Intl Schools Abuja',NULL,8);

-- The rate on 2 January 2027. It updates itself from here.
INSERT IGNORE INTO exchange_rate (id,rate,checked_at) VALUES (1,1393.8541,'2027-01-02 00:00:00');
