CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE فواتير (
  id INT AUTO_INCREMENT,
  customer_id INT,
  payment_id INT,
  invoice_date DATE,
  due_date DATE,
  total DECIMAL(10, 2),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (customer_id) REFERENCES عملاء(id),
  FOREIGN KEY (payment_id) REFERENCES دفعات(id)
);

CREATE TABLE عملاء (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE دفعات (
  id INT AUTO_INCREMENT,
  invoice_id INT,
  payment_date DATE,
  amount DECIMAL(10, 2),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (invoice_id) REFERENCES فواتير(id)
);

CREATE TABLE page_permissions (
  id INT AUTO_INCREMENT,
  user_id INT,
  page_name VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO عملاء (name, email, phone, address) VALUES ('Customer 1', 'customer1@example.com', '0123456789', 'Address 1');
INSERT INTO عملاء (name, email, phone, address) VALUES ('Customer 2', 'customer2@example.com', '0123456789', 'Address 2');

INSERT INTO فواتير (customer_id, payment_id, invoice_date, due_date, total) VALUES (1, 1, '2022-01-01', '2022-01-15', 100.00);
INSERT INTO فواتير (customer_id, payment_id, invoice_date, due_date, total) VALUES (2, 2, '2022-02-01', '2022-02-15', 200.00);

INSERT INTO دفعات (invoice_id, payment_date, amount) VALUES (1, '2022-01-05', 50.00);
INSERT INTO دفعات (invoice_id, payment_date, amount) VALUES (2, '2022-02-05', 100.00);

INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة الدخول');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة تسجيل الدخول');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة قائمة الفواتير');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة قائمة العملاء');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة قائمة الدفعات');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة إضافة فاتورة');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة تحديث فاتورة');
INSERT INTO page_permissions (user_id, page_name) VALUES (1, 'صفحة حذف فاتورة');