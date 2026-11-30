USE supplier_scorecard;
SET @month_start = CURRENT_DATE - INTERVAL (DAYOFMONTH(CURRENT_DATE) - 1) DAY;
SET @previous_month = @month_start - INTERVAL 1 MONTH;

INSERT IGNORE INTO purchase_orders (reference, supplier, promised_on, delivered_on) VALUES
('DEMO-01', 'Orbit Fasteners', @month_start, @month_start),
('DEMO-02', 'Orbit Fasteners', @month_start + INTERVAL 4 DAY, @month_start + INTERVAL 6 DAY),
('DEMO-03', 'Orbit Fasteners', @month_start + INTERVAL 8 DAY, @month_start + INTERVAL 7 DAY),
('DEMO-04', 'Orbit Fasteners', @month_start + INTERVAL 12 DAY, @month_start + INTERVAL 12 DAY),
('DEMO-05', 'Cedar Packaging', @month_start, @month_start),
('DEMO-06', 'Cedar Packaging', @month_start + INTERVAL 18 DAY, NULL),
('DEMO-07', 'Rivetwell Supplies', @month_start, NULL),
('DEMO-08', 'Rivetwell Supplies', @month_start + INTERVAL 23 DAY, NULL),
('DEMO-09', 'Orbit Fasteners', @previous_month + INTERVAL 3 DAY, @previous_month + INTERVAL 5 DAY),
('DEMO-10', 'Cedar Packaging', @previous_month + INTERVAL 6 DAY, @previous_month + INTERVAL 6 DAY),
('DEMO-11', 'Cedar Packaging', @previous_month + INTERVAL 15 DAY, @previous_month + INTERVAL 12 DAY),
('DEMO-12', 'Rivetwell Supplies', @previous_month + INTERVAL 20 DAY, NULL);

-- Treat fictional deliveries dated after import day as still open.
UPDATE purchase_orders SET delivered_on = NULL
WHERE reference IN ('DEMO-02', 'DEMO-03', 'DEMO-04') AND delivered_on > CURRENT_DATE;
