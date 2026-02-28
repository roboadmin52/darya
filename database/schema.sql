-- Dayra Space Database Schema

SET FOREIGN_KEY_CHECKS = 0;

-- 1. staff
CREATE TABLE IF NOT EXISTS `staff` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `pin_hash` VARCHAR(255) NOT NULL,
    `role` TEXT NOT NULL DEFAULT 'receptionist',
    `phone` VARCHAR(20),
    `email` VARCHAR(255),
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. shifts
CREATE TABLE IF NOT EXISTS `shifts` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `staff_id` INT NOT NULL,
    `opened_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `closed_at` DATETIME NULL,
    `opening_cash` DECIMAL(12,2) DEFAULT 0,
    `counted_cash` DECIMAL(12,2) DEFAULT 0,
    `expected_cash` DECIMAL(12,2) DEFAULT 0,
    `difference` DECIMAL(12,2) DEFAULT 0,
    `status` TEXT DEFAULT 'open',
    `close_notes` TEXT,
    `override_reason` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. customers
CREATE TABLE IF NOT EXISTS `customers` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NOT NULL UNIQUE,
    `email` VARCHAR(255),
    `qr_code_key` VARCHAR(64) UNIQUE,
    `is_member` TINYINT DEFAULT 0,
    `membership_discount_rate` DECIMAL(5,2) DEFAULT 0,
    `total_visits` INT DEFAULT 0,
    `total_spending` DECIMAL(12,2) DEFAULT 0,
    `loyalty_points` INT DEFAULT 0,
    `lifetime_points` INT DEFAULT 0,
    `store_credit_balance` DECIMAL(10,2) DEFAULT 0,
    `is_blacklisted` TINYINT DEFAULT 0,
    `blacklisted_at` DATETIME NULL,
    `blacklist_reason` TEXT,
    `last_visit_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. store_credit_transactions
CREATE TABLE IF NOT EXISTS `store_credit_transactions` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `type` TEXT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `balance_after` DECIMAL(10,2) NOT NULL,
    `reference_type` VARCHAR(50),
    `reference_id` INT,
    `description` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. membership_plans
CREATE TABLE IF NOT EXISTS `membership_plans` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `duration_days` INT NOT NULL,
    `free_entries` INT DEFAULT 1,
    `discount_rate` DECIMAL(5,2) DEFAULT 0,
    `description` TEXT,
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. customer_memberships
CREATE TABLE IF NOT EXISTS `customer_memberships` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `plan_id` INT NOT NULL,
    `started_at` DATETIME NULL,
    `expires_at` DATETIME NULL,
    `free_entries_used` INT DEFAULT 0,
    `free_entries_total` INT DEFAULT 0,
    `status` TEXT DEFAULT 'active',
    `paid_amount` DECIMAL(10,2) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`plan_id`) REFERENCES `membership_plans`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. customer_accounts
CREATE TABLE IF NOT EXISTS `customer_accounts` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `phone` VARCHAR(20) NOT NULL UNIQUE,
    `otp_code` VARCHAR(10),
    `otp_expires_at` DATETIME NULL,
    `last_login_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. rooms
CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `booking_mode` TEXT NOT NULL,
    `price_per_hour` DECIMAL(10,2) DEFAULT 0,
    `full_day_price` DECIMAL(10,2) DEFAULT 0,
    `full_day_hours_threshold` INT DEFAULT 3,
    `use_full_day_pricing` TINYINT DEFAULT 0,
    `full_booking_price_per_hour` DECIMAL(10,2) DEFAULT 0,
    `full_booking_full_day_price` DECIMAL(10,2) DEFAULT 0,
    `full_booking_full_day_threshold` INT DEFAULT 3,
    `included_people` INT DEFAULT 0,
    `extra_person_price_per_hour` DECIMAL(10,2) DEFAULT 0,
    `extra_person_full_day_price` DECIMAL(10,2) DEFAULT 0,
    `max_people` INT DEFAULT 0,
    `allow_party_size_change` TINYINT DEFAULT 1,
    `alert_on_extra_people` TINYINT DEFAULT 1,
    `require_pin_for_extra` TINYINT DEFAULT 0,
    `capacity_soft` INT DEFAULT 10,
    `capacity_hard` INT DEFAULT 15,
    `status` TEXT DEFAULT 'active',
    `cleaning_status` TEXT DEFAULT 'ready',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. room_images
CREATE TABLE IF NOT EXISTS `room_images` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `room_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `sort_order` INT DEFAULT 0,
    `is_primary` TINYINT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. room_pricing_rules
CREATE TABLE IF NOT EXISTS `room_pricing_rules` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `room_id` INT NOT NULL,
    `name` VARCHAR(255),
    `day_type` TEXT DEFAULT 'all',
    `specific_date` DATE NULL,
    `start_time` TIME,
    `end_time` TIME,
    `pricing_type` TEXT DEFAULT 'multiplier',
    `multiplier` DECIMAL(5,2) DEFAULT 1.00,
    `fixed_price` DECIMAL(10,2) NULL,
    `priority` INT DEFAULT 0,
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. bookings
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `room_id` INT NOT NULL,
    `staff_id` INT NULL,
    `booking_token` VARCHAR(64) UNIQUE,
    `start_time` DATETIME NULL,
    `end_time` DATETIME NULL,
    `party_size` INT DEFAULT 1,
    `is_full_booking` TINYINT DEFAULT 0,
    `notes` TEXT,
    `status` TEXT DEFAULT 'pending',
    `rejection_reason` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. sessions
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `room_id` INT NOT NULL,
    `booking_id` INT NULL,
    `staff_opened_id` INT NOT NULL,
    `staff_closed_id` INT NULL,
    `shift_id` INT NOT NULL,
    `party_size` INT DEFAULT 1,
    `is_full_booking` TINYINT DEFAULT 0,
    `is_free_entry` TINYINT DEFAULT 0,
    `free_entry_plan_id` INT NULL,
    `included_people_snapshot` INT DEFAULT 0,
    `extra_person_rate_snapshot` DECIMAL(10,2) DEFAULT 0,
    `extra_person_full_day_snapshot` DECIMAL(10,2) DEFAULT 0,
    `opened_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `closed_at` DATETIME NULL,
    `status` TEXT DEFAULT 'open',
    `member_discount_amount` DECIMAL(10,2) DEFAULT 0,
    `manual_discount_amount` DECIMAL(10,2) DEFAULT 0,
    `manual_discount_note` TEXT,
    `coupon_discount_amount` DECIMAL(10,2) DEFAULT 0,
    `coupon_code_id` INT NULL,
    `points_discount_amount` DECIMAL(10,2) DEFAULT 0,
    `points_redeemed` INT DEFAULT 0,
    `time_cost` DECIMAL(10,2) DEFAULT 0,
    `products_cost` DECIMAL(10,2) DEFAULT 0,
    `gross_total` DECIMAL(10,2) DEFAULT 0,
    `tax_amount` DECIMAL(10,2) DEFAULT 0,
    `net_total` DECIMAL(10,2) DEFAULT 0,
    `full_day_price_policy` VARCHAR(20) DEFAULT 'last_room',
    `reopened` TINYINT DEFAULT 0,
    `reopen_reason` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`),
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`),
    FOREIGN KEY (`staff_opened_id`) REFERENCES `staff`(`id`),
    FOREIGN KEY (`staff_closed_id`) REFERENCES `staff`(`id`),
    FOREIGN KEY (`shift_id`) REFERENCES `shifts`(`id`),
    FOREIGN KEY (`free_entry_plan_id`) REFERENCES `membership_plans`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. session_room_segments
CREATE TABLE IF NOT EXISTS `session_room_segments` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `room_id` INT NOT NULL,
    `start_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `end_time` DATETIME NULL,
    `price_per_hour_snapshot` DECIMAL(10,2) DEFAULT 0,
    `full_day_price_snapshot` DECIMAL(10,2) DEFAULT 0,
    `full_booking_price_snapshot` DECIMAL(10,2) DEFAULT 0,
    `is_full_booking_segment` TINYINT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. session_guests
CREATE TABLE IF NOT EXISTS `session_guests` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `label` VARCHAR(50),
    `joined_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `left_at` DATETIME NULL,
    `closed_at` DATETIME NULL,
    `is_extra_person` TINYINT DEFAULT 0,
    `extra_person_rate_snapshot` DECIMAL(10,2) DEFAULT 0,
    `extra_person_full_day_snapshot` DECIMAL(10,2) DEFAULT 0,
    `party_change_id` INT NULL,
    `time_cost` DECIMAL(10,2) DEFAULT 0,
    `products_cost` DECIMAL(10,2) DEFAULT 0,
    `discount_amount` DECIMAL(10,2) DEFAULT 0,
    `tax_amount` DECIMAL(10,2) DEFAULT 0,
    `total` DECIMAL(10,2) DEFAULT 0,
    `is_paid` TINYINT DEFAULT 0,
    `payment_method` VARCHAR(20) NULL,
    `unpaid_note` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. party_changes
CREATE TABLE IF NOT EXISTS `party_changes` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `previous_count` INT,
    `new_count` INT,
    `change` INT,
    `changed_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `staff_id` INT,
    `notes` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. product_categories
CREATE TABLE IF NOT EXISTS `product_categories` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `icon` VARCHAR(50),
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. products
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `category_id` INT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `cost_price` DECIMAL(10,2) DEFAULT 0,
    `image` VARCHAR(255) NULL,
    `is_active` TINYINT DEFAULT 1,
    `track_inventory` TINYINT DEFAULT 0,
    `stock_quantity` INT DEFAULT 0,
    `low_stock_threshold` INT DEFAULT 5,
    `sku` VARCHAR(50) NULL,
    `sort_order` INT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `product_categories`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. product_variants
CREATE TABLE IF NOT EXISTS `product_variants` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `product_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `price_adjustment` DECIMAL(10,2) DEFAULT 0,
    `sku` VARCHAR(50) NULL,
    `is_active` TINYINT DEFAULT 1,
    `sort_order` INT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. product_modifier_groups
CREATE TABLE IF NOT EXISTS `product_modifier_groups` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `selection_type` TEXT DEFAULT 'single',
    `is_required` TINYINT DEFAULT 0,
    `max_selections` INT NULL,
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 20. product_modifiers
CREATE TABLE IF NOT EXISTS `product_modifiers` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `modifier_group_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `price` DECIMAL(10,2) DEFAULT 0,
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`modifier_group_id`) REFERENCES `product_modifier_groups`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 21. product_modifier_group_pivot
CREATE TABLE IF NOT EXISTS `product_modifier_group_pivot` (
    `product_id` INT NOT NULL,
    `modifier_group_id` INT NOT NULL,
    PRIMARY KEY (`product_id`, `modifier_group_id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`),
    FOREIGN KEY (`modifier_group_id`) REFERENCES `product_modifier_groups`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 22. orders
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `product_variant_id` INT NULL,
    `quantity` INT NOT NULL,
    `price_at_purchase` DECIMAL(10,2) NOT NULL,
    `qty_remaining` INT NOT NULL,
    `modifiers_data` JSON NULL,
    `modifiers_total` DECIMAL(10,2) DEFAULT 0,
    `line_total` DECIMAL(10,2) NOT NULL,
    `staff_id` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`),
    FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants`(`id`),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 23. order_allocations
CREATE TABLE IF NOT EXISTS `order_allocations` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `session_guest_id` INT NOT NULL,
    `qty_allocated` INT NOT NULL,
    `unit_price_snapshot` DECIMAL(10,2) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`),
    FOREIGN KEY (`session_guest_id`) REFERENCES `session_guests`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 24. quick_sales
CREATE TABLE IF NOT EXISTS `quick_sales` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `staff_id` INT NOT NULL,
    `shift_id` INT NOT NULL,
    `customer_id` INT NULL,
    `coupon_code_id` INT NULL,
    `receipt_number` VARCHAR(30) UNIQUE,
    `subtotal` DECIMAL(10,2) NOT NULL,
    `discount_amount` DECIMAL(10,2) DEFAULT 0,
    `coupon_discount` DECIMAL(10,2) DEFAULT 0,
    `points_discount` DECIMAL(10,2) DEFAULT 0,
    `tax_amount` DECIMAL(10,2) DEFAULT 0,
    `total` DECIMAL(10,2) NOT NULL,
    `payment_method` VARCHAR(20),
    `status` TEXT DEFAULT 'completed',
    `notes` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`),
    FOREIGN KEY (`shift_id`) REFERENCES `shifts`(`id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 25. quick_sale_items
CREATE TABLE IF NOT EXISTS `quick_sale_items` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `quick_sale_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `product_variant_id` INT NULL,
    `quantity` INT NOT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `modifiers_data` JSON,
    `modifiers_total` DECIMAL(10,2) DEFAULT 0,
    `line_total` DECIMAL(10,2) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`quick_sale_id`) REFERENCES `quick_sales`(`id`),
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`),
    FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 26. payments
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `payable_type` VARCHAR(50),
    `payable_id` INT,
    `staff_id` INT NOT NULL,
    `shift_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `tax_amount` DECIMAL(10,2) DEFAULT 0,
    `payment_method` VARCHAR(20),
    `status` TEXT DEFAULT 'completed',
    `refunded_amount` DECIMAL(10,2) DEFAULT 0,
    `notes` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_payable(payable_type, payable_id),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`),
    FOREIGN KEY (`shift_id`) REFERENCES `shifts`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 27. payment_splits
CREATE TABLE IF NOT EXISTS `payment_splits` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `payment_id` INT NOT NULL,
    `method` VARCHAR(20) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `reference` VARCHAR(100) NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`payment_id`) REFERENCES `payments`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 28. refunds
CREATE TABLE IF NOT EXISTS `refunds` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `payment_id` INT NOT NULL,
    `staff_id` INT NOT NULL,
    `type` TEXT NOT NULL,
    `method` TEXT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `tax_amount` DECIMAL(10,2) DEFAULT 0,
    `points_reversed` INT DEFAULT 0,
    `reason` TEXT,
    `status` TEXT DEFAULT 'completed',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`payment_id`) REFERENCES `payments`(`id`),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 29. coupon_codes
CREATE TABLE IF NOT EXISTS `coupon_codes` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `type` TEXT DEFAULT 'discount',
    `discount_type` TEXT NOT NULL,
    `discount_value` DECIMAL(10,2) NOT NULL,
    `discount_scope` TEXT DEFAULT 'total',
    `valid_from` DATE NULL,
    `valid_to` DATE NULL,
    `max_uses` INT DEFAULT 0,
    `current_uses` INT DEFAULT 0,
    `max_uses_per_customer` INT DEFAULT 0,
    `min_session_total` DECIMAL(10,2) DEFAULT 0,
    `commission_rate` DECIMAL(5,2) DEFAULT 0,
    `is_active` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 30. coupon_usages
CREATE TABLE IF NOT EXISTS `coupon_usages` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `coupon_code_id` INT NOT NULL,
    `customer_id` INT NOT NULL,
    `session_id` INT NULL,
    `quick_sale_id` INT NULL,
    `discount_amount` DECIMAL(10,2) NOT NULL,
    `commission_amount` DECIMAL(10,2) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`coupon_code_id`) REFERENCES `coupon_codes`(`id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 31. loyalty_settings
CREATE TABLE IF NOT EXISTS `loyalty_settings` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `earning_enabled` TINYINT DEFAULT 1,
    `redemption_enabled` TINYINT DEFAULT 1,
    `points_per_amount` DECIMAL(10,2) DEFAULT 10.00,
    `amount_per_point_redeem` DECIMAL(10,4) DEFAULT 0.1000,
    `min_redeem_points` INT DEFAULT 50,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 32. loyalty_transactions
CREATE TABLE IF NOT EXISTS `loyalty_transactions` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `type` TEXT NOT NULL,
    `points` INT NOT NULL,
    `balance_after` INT NOT NULL,
    `session_id` INT NULL,
    `payment_id` INT NULL,
    `quick_sale_id` INT NULL,
    `description` VARCHAR(255),
    `staff_id` INT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 33. stock_movements
CREATE TABLE IF NOT EXISTS `stock_movements` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `product_id` INT NOT NULL,
    `type` TEXT NOT NULL,
    `quantity` INT NOT NULL,
    `balance_after` INT NOT NULL,
    `reference_type` VARCHAR(50) NULL,
    `reference_id` INT NULL,
    `cost_per_unit` DECIMAL(10,2) DEFAULT 0,
    `staff_id` INT NOT NULL,
    `notes` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`),
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 34. expenses
CREATE TABLE IF NOT EXISTS `expenses` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `category` TEXT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `date` DATE NOT NULL,
    `description` TEXT,
    `receipt_image` VARCHAR(255) NULL,
    `staff_id` INT NOT NULL,
    `vendor` VARCHAR(255) NULL,
    `payment_method` TEXT NOT NULL,
    `is_recurring` TINYINT DEFAULT 0,
    `recurring_frequency` TEXT NULL,
    `recurring_end_date` DATE NULL,
    `is_approved` TINYINT DEFAULT 0,
    `approved_by` INT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`),
    FOREIGN KEY (`approved_by`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 35. audit_logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `staff_id` INT NULL,
    `action` VARCHAR(100) NOT NULL,
    `model_type` VARCHAR(50),
    `model_id` INT,
    `old_values` JSON NULL,
    `new_values` JSON NULL,
    `ip_address` VARCHAR(45),
    `description` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 36. feedbacks
CREATE TABLE IF NOT EXISTS `feedbacks` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `customer_id` INT NOT NULL,
    `token` VARCHAR(64) UNIQUE,
    `token_expires_at` DATETIME NULL,
    `overall_rating` TINYINT NULL,
    `quiet_rating` TINYINT NULL,
    `internet_rating` TINYINT NULL,
    `comments` TEXT NULL,
    `is_submitted` TINYINT DEFAULT 0,
    `submitted_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`session_id`) REFERENCES `sessions`(`id`),
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 37. notifications
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `type` VARCHAR(50) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `body` TEXT,
    `icon` VARCHAR(50),
    `link` VARCHAR(255) NULL,
    `target_role` TEXT DEFAULT 'all',
    `is_read` TINYINT DEFAULT 0,
    `read_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 38. settings
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTOINCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default settings
INSERT INTO `settings` (`key`, `value`) VALUES
('tax_enabled', '1'),
('tax_rate', '0.14'),
('tax_inclusive', '1'),
('discount_stacking_mode', 'parallel'),
('max_total_discount_percentage', '50'),
('feedback_token_days', '7'),
('low_rating_threshold', '3'),
('whatsapp_enabled', '0'),
('session_alert_hours', '4');

SET FOREIGN_KEY_CHECKS = 1;
