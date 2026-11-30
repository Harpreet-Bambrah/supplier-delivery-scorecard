# Supplier Delivery Scorecard

A read-only PHP and MySQL dashboard for tracking supplier delivery performance. Includes 12 fictional purchase orders. The frontend uses Bootstrap 5, CSS and vanilla JavaScript.

## Run on XAMPP

1. Extract the project into `C:\xampp\htdocs\supplier-delivery-scorecard`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. In phpMyAdmin, import `schema.sql` first and then `seed.sql`. The schema creates the `supplier_scorecard` database.
4. Open `http://localhost/supplier-delivery-scorecard/`.

The defaults match a local XAMPP installation with MySQL on port 3306 and the default root account without a password. If yours differs, set `SCORECARD_DSN`, `SCORECARD_DB_USER`, and `SCORECARD_DB_PASSWORD` in your PHP server environment. Use a dedicated read-only database account on a hosted deployment. Bootstrap styling loads from a CDN.

## How the numbers work

- The month filter uses the promised delivery date.
- A delivery is on time if it arrives on or before the promised date.
- Three on-time deliveries out of four give a 75% rate. Open orders are excluded from this calculation.
- An open order is overdue once its promised date is earlier than today in Asia/Kolkata.
- Demo dates are relative to the month when you first import the seed. Use the month filter to revisit that month later. The previous month always includes completed and overdue examples immediately after import.

## Publish on GitHub

Upload the extracted files to a repository named `supplier-delivery-scorecard`. Use a PHP/MySQL host for a live demo. GitHub Pages serves static sites and cannot execute PHP. Add a screenshot of the dashboard after importing the demo data.

Suggested first commit: `feat: add supplier delivery scorecard and fictional purchase orders`
