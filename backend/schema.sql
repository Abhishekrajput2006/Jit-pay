CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_code VARCHAR(24) NOT NULL UNIQUE,
 full_name VARCHAR(120) NOT NULL,
 mobile VARCHAR(20) NOT NULL UNIQUE,
 email VARCHAR(190) NULL,
 password_hash VARCHAR(255) NOT NULL,
 balance DECIMAL(18,2) NOT NULL DEFAULT 0.00,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_user_mobile(mobile)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admins (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS withdrawals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 request_code VARCHAR(32) NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 amount DECIMAL(18,2) NOT NULL,
 payout_name VARCHAR(120) NOT NULL,
 payout_details VARCHAR(255) NOT NULL,
 status ENUM('Pending','Processing','Approved','Rejected','Completed') NOT NULL DEFAULT 'Processing',
 admin_note VARCHAR(500) NULL,
 processed_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_withdraw_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_withdraw_admin FOREIGN KEY(processed_by) REFERENCES admins(id),
 INDEX idx_withdraw_status(status), INDEX idx_withdraw_user(user_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS wallet_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 admin_id BIGINT UNSIGNED NULL,
 withdrawal_id BIGINT UNSIGNED NULL,
 type ENUM('admin_credit','admin_debit','withdrawal_hold','withdrawal_refund') NOT NULL,
 amount DECIMAL(18,2) NOT NULL,
 balance_after DECIMAL(18,2) NOT NULL,
 reason VARCHAR(500) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_tx_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_tx_admin FOREIGN KEY(admin_id) REFERENCES admins(id),
 CONSTRAINT fk_tx_withdraw FOREIGN KEY(withdrawal_id) REFERENCES withdrawals(id),
 INDEX idx_tx_user(user_id), INDEX idx_tx_created(created_at)
) ENGINE=InnoDB;
