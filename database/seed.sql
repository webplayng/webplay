-- Starting content. Plans are copied from the 2012 website: update them before launch.
SET NAMES utf8mb4;

INSERT IGNORE INTO plans (slug,name,tagline,price_naira,disk_mb,bandwidth_gb,db_count,email_count,is_recommended,whmcs_pid,sort_order) VALUES
('basic','Basic','For a first website',3500,200,1,2,10,0,1,1),
('standard','Standard','For a growing business',5000,1000,5,5,50,1,2,2),
('business','Business','For busy sites and bigger teams',7500,3000,10,10,100,0,3,3);

INSERT IGNORE INTO domain_extensions (ext,rdap_url,sort_order) VALUES
('com','https://rdap.verisign.com/com/v1/',1),
('com.ng','https://rdap.nic.net.ng/',2),
('ng','https://rdap.nic.net.ng/',3),
('org','https://rdap.publicinterestregistry.org/rdap/',4),
('net','https://rdap.verisign.com/net/v1/',5);

INSERT IGNORE INTO faqs (question,answer,sort_order) VALUES
('What is the difference between a domain and hosting?','A domain is your address, such as yourname.ng. Hosting is the space where your website and email live. You need both, and every hosting plan here comes with a free domain name.',1),
('Can I get email addresses with my own domain?','Yes. Every plan includes them, from 10 addresses on Basic to 100 on Business, so you can use info@yourname.ng in place of a free email account.',2),
('I don''t have a website yet. Can you build one?','Yes. Our website package is ₦25,000 for 5 to 7 pages and takes about 3 days. Send us a message and tell us about your business.',3),
('How do I manage my hosting?','Every plan comes with cPanel, where you create email addresses, upload files and set up databases from your browser.',4),
('Can I sell hosting to my own customers?','Yes. That is what a reseller account is for. You get your own cPanel reseller account, set your own prices and look after your own customers.',5);

INSERT IGNORE INTO clients (name,logo,sort_order) VALUES
('Astra Polaris Bank',NULL,1),
('Tonimas Group',NULL,2),
('Desteward Group',NULL,3),
('360 Lounge & Bar',NULL,4),
('Olden Nig Ltd',NULL,5),
('Voice of Freedom Ministries',NULL,6),
('TravelNow Logistics','travelnow.webp',7),
('SevenStar Intl Schools Abuja',NULL,8);
