CREATE DATABASE IF NOT EXISTS tesla_gfms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tesla_gfms;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  role ENUM('admin','manager','supervisor','operator') NOT NULL DEFAULT 'operator',
  last_login DATETIME NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS system_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  details TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_logs_user (user_id),
  CONSTRAINT fk_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS departments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employees (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employee_code VARCHAR(20) NOT NULL UNIQUE,
  first_name VARCHAR(60) NOT NULL,
  last_name VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NULL,
  department_id INT UNSIGNED NULL,
  position VARCHAR(100) NULL,
  hire_date DATE NOT NULL,
  salary DECIMAL(10,2) NULL,
  status ENUM('active','inactive','on_leave') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_emp_dept (department_id),
  CONSTRAINT fk_emp_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS production_lines (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT NULL,
  capacity_per_hour INT NOT NULL DEFAULT 0,
  current_status ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(200) NOT NULL,
  category VARCHAR(80) NULL,
  unit_price DECIMAL(10,2) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inventory (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(200) NOT NULL,
  category VARCHAR(80) NULL,
  current_stock INT NOT NULL DEFAULT 0,
  minimum_stock INT NOT NULL DEFAULT 10,
  unit VARCHAR(40) NOT NULL DEFAULT 'pcs',
  unit_cost DECIMAL(10,2) NULL,
  supplier VARCHAR(120) NULL,
  last_restocked DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS production_orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(50) NOT NULL UNIQUE,
  product_id INT UNSIGNED NOT NULL,
  quantity_ordered INT NOT NULL,
  quantity_produced INT NOT NULL DEFAULT 0,
  priority ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  status ENUM('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  production_line_id INT UNSIGNED NULL,
  start_date DATE NULL,
  due_date DATE NULL,
  completion_date DATE NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_po_product (product_id),
  INDEX idx_po_line (production_line_id),
  CONSTRAINT fk_po_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
  CONSTRAINT fk_po_line FOREIGN KEY (production_line_id) REFERENCES production_lines(id) ON DELETE SET NULL,
  CONSTRAINT fk_po_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quality_checks (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  production_order_id INT UNSIGNED NOT NULL,
  check_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  inspector_id INT UNSIGNED NULL,
  status ENUM('pass','fail','pending') NOT NULL DEFAULT 'pending',
  defects_found INT NOT NULL DEFAULT 0,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_qc_order (production_order_id),
  CONSTRAINT fk_qc_order FOREIGN KEY (production_order_id) REFERENCES production_orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_qc_inspector FOREIGN KEY (inspector_id) REFERENCES employees(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO departments (id, name, description) VALUES
(1,'Production','Main production operations'),
(2,'Quality','Inspection and testing'),
(3,'Maintenance','Equipment maintenance'),
(4,'Inventory','Materials and parts'),
(5,'HR','Human resources');

INSERT IGNORE INTO production_lines (id, name, description, capacity_per_hour, current_status) VALUES
(1,'Battery Line A','Battery pack assembly',50,'active'),
(2,'Motor Line B','Drive unit assembly',30,'active'),
(3,'Final Assembly','Vehicle assembly',15,'active');

INSERT IGNORE INTO products (id, product_code, name, category, unit_price) VALUES
(1,'MODEL3-BAT','Model 3 Battery Pack','Batteries',7500.00),
(2,'MODEL3-MOT','Model 3 Motor','Motors',3200.00),
(3,'MODELY-BAT','Model Y Battery Pack','Batteries',8200.00);
