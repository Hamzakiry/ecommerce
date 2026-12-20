# Yeummy | PHP storefront

A responsive catalogue with keyword search, category filtering, a price ceiling and stable sorting. Filtered pages have shareable URLs. Product pages suggest up to four other items from the same category, ordered by price proximity. This is a rule-based recommendation.

![Catalogue preview](screenshots/catalog.png)

[Mobile search and filters](screenshots/catalog-mobile.png)

## Try the catalogue locally

With PHP 7.4+ and PDO SQLite, run from the repository root:

~~~sh
php tests/catalog.php
cd src
php -S 127.0.0.1:8787 preview.php
~~~

Open http://127.0.0.1:8787/products. Try searching for "tote" with the Bags category and a budget of 300 DH. The preview uses the storefront catalogue and product views with nine fictional products, original SVG illustrations and a session cart. It does not connect to MySQL, send email or take payments.

The catalogue uses bound SQL parameters and an allowlist for sorting. When an item is added, the server reads its price and description from the database and checks the quantity and session token. Automated tests cover filters, page bounds, literal wildcard handling, sorting and related products.

## Original application and MySQL setup


# ![php](https://img.shields.io/badge/Php-8993BE?style=for-the-badge&logo=php&logoColor=white) E-commerce Website
E-commerce web application built using php routing. Instead of relying on the web server to map the request path to a file, all requests are forwarded to [index.php](/src/index.php) which has defined routes and callbacks registered to each route. If the request URI is a valid route, the callback returns a page to the user else, redirected to the 404 page.



## Features
- Login and registration system
- Password reset
- Ordering system
- Update profile
- Order history
- CSRF protection
- Input sanitisation
- Sends invoice to user's email using ([sendgrid](https://sendgrid.com))
- Livechat ([intercom](https://intercom.com))
    #### Admin Panel
- Create, modify and delete products, customers and faq
- Unlimited product pictures
- Image compression ([php_gd](https://php.net/manual/en/book.image.php)): 50%
- Image magic bytes verification
- Create or select product category
- Export/Import database
- Last 7 days sales and revenue stats using Chartjs
- Modify contact details and privacy policy
- Send email to users ([sendgrid](https://sendgrid.com))



## Admin Credentials
```
uri: /admin/login
username: admin
password: 123456
```

## Screenshots

![Home](screenshots/home.png)




![Admin Login](screenshots/admin-login.png)
![Admin Home](screenshots/admin-home1.png)
![Admin Home](screenshots/admin-home2.png)

![Admin Reset Password](screenshots/admin-reset-password.png)

