-- Starting content.
SET NAMES utf8mb4;

INSERT IGNORE INTO plans (slug,name,tagline,price_naira,disk_mb,bandwidth_gb,db_count,email_count,is_recommended,whmcs_pid,sort_order) VALUES
('starter','Starter','For a first website, a portfolio or a small shop',30000,2000,10,10,20,0,NULL,1),
('standard','Standard','For growing businesses that need more room and more email',60000,5000,20,20,50,1,NULL,2),
('business','Business','For busy websites, bigger teams and several projects',90000,8000,40,50,100,0,NULL,3);

INSERT IGNORE INTO domain_extensions (ext,rdap_url,sort_order) VALUES
('com','https://rdap.verisign.com/com/v1/',1),
('com.ng','https://rdap.nic.net.ng/',2),
('ng','https://rdap.nic.net.ng/',3),
('org','https://rdap.publicinterestregistry.org/rdap/',4),
('net','https://rdap.verisign.com/net/v1/',5);

INSERT IGNORE INTO faqs (question,answer,sort_order) VALUES
('What is the difference between a domain and hosting?','A domain is your address, such as yourname.ng. Hosting is the space where your website and email live. You need both, and every hosting plan here comes with a free .com.ng domain.',1),
('Can I get email addresses with my own domain?','Yes. Every plan includes them, from 20 addresses on Starter to 100 on Business, so you can use info@yourname.ng in place of a free email account.',2),
('I don''t have a website yet. Can you build one?','Yes. Websites start from {280000}, and the final price depends on what you need. Send us a message about your business and we will give you a quote.',3),
('How do I manage my hosting?','Every plan comes with cPanel, where you create email addresses, upload files and set up databases from your browser. WordPress is included too, so you can build and edit your website without writing code.',4),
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

-- The rate on 2 January 2027. It updates itself from here.
INSERT IGNORE INTO exchange_rate (id,rate,checked_at) VALUES (1,1393.8541,'2027-01-02 00:00:00');
