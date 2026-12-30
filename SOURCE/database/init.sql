SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS role (
  id_role INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name_role VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `rank` (
  id_rank INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  rank_name VARCHAR(100) NOT NULL,
  min_points INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cinemas (
  id_cinema INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cinema_name VARCHAR(255) NOT NULL,
  contact VARCHAR(255) NULL,
  description TEXT NULL,
  address VARCHAR(255) NULL,
  status TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customer (
  id_customer INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  birthday DATE NULL,
  gender TINYINT NULL,
  password VARCHAR(255) NOT NULL,
  points INT NOT NULL DEFAULT 0,
  id_rank INT UNSIGNED NULL,
  id_role INT UNSIGNED NULL,
  status TINYINT NOT NULL DEFAULT 0,
  reset_token VARCHAR(255) NULL,
  token_expiration DATETIME NULL,
  CONSTRAINT fk_customer_rank FOREIGN KEY (id_rank) REFERENCES `rank`(id_rank),
  CONSTRAINT fk_customer_role FOREIGN KEY (id_role) REFERENCES role(id_role)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS staff (
  id_staff INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  birthday DATE NULL,
  gender TINYINT NULL,
  password VARCHAR(255) NOT NULL,
  id_cinema INT UNSIGNED NULL,
  id_role INT UNSIGNED NULL,
  status TINYINT NOT NULL DEFAULT 1,
  reset_token VARCHAR(255) NULL,
  token_expiration DATETIME NULL,
  CONSTRAINT fk_staff_cinema FOREIGN KEY (id_cinema) REFERENCES cinemas(id_cinema),
  CONSTRAINT fk_staff_role FOREIGN KEY (id_role) REFERENCES role(id_role)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS room_type (
  id_roomType INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  roomType_name VARCHAR(100) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS room (
  id_room INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  room_name VARCHAR(100) NOT NULL,
  number_seat INT UNSIGNED NOT NULL DEFAULT 0,
  id_roomType INT UNSIGNED NOT NULL,
  id_cinema INT UNSIGNED NULL,
  status TINYINT NOT NULL DEFAULT 1,
  CONSTRAINT fk_room_type FOREIGN KEY (id_roomType) REFERENCES room_type(id_roomType),
  CONSTRAINT fk_room_cinema FOREIGN KEY (id_cinema) REFERENCES cinemas(id_cinema)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movie (
  id_movie INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  movie_name VARCHAR(255) NOT NULL,
  genre VARCHAR(255) NULL,
  description TEXT NULL,
  actor VARCHAR(255) NULL,
  director VARCHAR(255) NULL,
  trailer VARCHAR(255) NULL,
  duration INT UNSIGNED NULL,
  release_date DATE NULL,
  nation VARCHAR(100) NULL,
  poster VARCHAR(255) NULL,
  status TINYINT NOT NULL DEFAULT 0,
  color_code VARCHAR(20) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS show_time (
  id_showTime INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  show_date DATE NOT NULL,
  id_movie INT UNSIGNED NOT NULL,
  id_room INT UNSIGNED NOT NULL,
  projection_format VARCHAR(50) NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  single_seat_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  double_seat_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  vip_seat_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  CONSTRAINT fk_show_movie FOREIGN KEY (id_movie) REFERENCES movie(id_movie),
  CONSTRAINT fk_show_room FOREIGN KEY (id_room) REFERENCES room(id_room)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS seats (
  id_seat INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  location VARCHAR(20) NOT NULL,
  id_room INT UNSIGNED NULL,
  id_showTime INT UNSIGNED NULL,
  hold_expiry DATETIME NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  status TINYINT NOT NULL DEFAULT 0,
  CONSTRAINT fk_seat_room FOREIGN KEY (id_room) REFERENCES room(id_room),
  CONSTRAINT fk_seat_show FOREIGN KEY (id_showTime) REFERENCES show_time(id_showTime)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tickets (
  id_ticket INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_seat INT UNSIGNED NOT NULL,
  id_showtime INT UNSIGNED NOT NULL,
  qrcode VARCHAR(255) NULL,
  CONSTRAINT fk_ticket_seat FOREIGN KEY (id_seat) REFERENCES seats(id_seat),
  CONSTRAINT fk_ticket_show FOREIGN KEY (id_showtime) REFERENCES show_time(id_showTime)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoice (
  id_invoice INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_customer INT UNSIGNED NULL,
  id_showTime INT UNSIGNED NULL,
  create_date DATETIME NOT NULL,
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  discount_total DECIMAL(12,2) NOT NULL DEFAULT 0,
  final_total DECIMAL(12,2) NOT NULL DEFAULT 0,
  payment_method VARCHAR(50) NULL,
  CONSTRAINT fk_invoice_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  CONSTRAINT fk_invoice_show FOREIGN KEY (id_showTime) REFERENCES show_time(id_showTime)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoice_detail (
  id_invoice_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_invoice INT UNSIGNED NOT NULL,
  id_ticket INT UNSIGNED NULL,
  id_item INT UNSIGNED NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  CONSTRAINT fk_detail_invoice FOREIGN KEY (id_invoice) REFERENCES invoice(id_invoice),
  CONSTRAINT fk_detail_ticket FOREIGN KEY (id_ticket) REFERENCES tickets(id_ticket)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS menu_items (
  id_item INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS promotion (
  id_promotion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  promotion_name VARCHAR(255) NOT NULL,
  promotion_code VARCHAR(100) NOT NULL,
  description TEXT NULL,
  discount_value DECIMAL(12,2) NOT NULL DEFAULT 0,
  date_start DATE NULL,
  date_end DATE NULL,
  discount_type VARCHAR(50) NULL,
  image VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gifts (
  id_gift INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  gift_name VARCHAR(255) NOT NULL,
  point INT UNSIGNED NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  percent DECIMAL(5,4) NOT NULL DEFAULT 0,
  type VARCHAR(50) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gift_details (
  id_gift_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_customer INT UNSIGNED NOT NULL,
  id_gift INT UNSIGNED NOT NULL,
  status TINYINT NOT NULL DEFAULT 0,
  CONSTRAINT fk_gift_detail_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  CONSTRAINT fk_gift_detail_gift FOREIGN KEY (id_gift) REFERENCES gifts(id_gift)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS showtime_notifications (
  id_notification INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_movie INT UNSIGNED NOT NULL,
  id_customer INT UNSIGNED NOT NULL,
  CONSTRAINT fk_notification_movie FOREIGN KEY (id_movie) REFERENCES movie(id_movie),
  CONSTRAINT fk_notification_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoice_room (
  id_invoiceRoom INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_room INT UNSIGNED NOT NULL,
  id_customer INT UNSIGNED NULL,
  date_rent DATE NULL,
  create_date DATETIME NULL,
  start_time TIME NULL,
  end_time TIME NULL,
  final_total DECIMAL(12,2) NOT NULL DEFAULT 0,
  pay_method VARCHAR(50) NULL,
  company VARCHAR(255) NULL,
  service VARCHAR(255) NULL,
  note TEXT NULL,
  CONSTRAINT fk_invoice_room_room FOREIGN KEY (id_room) REFERENCES room(id_room),
  CONSTRAINT fk_invoice_room_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoice_room_private (
  id_InvoiceRoomPrivate INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_room INT UNSIGNED NOT NULL,
  id_customer INT UNSIGNED NULL,
  id_movie INT UNSIGNED NULL,
  show_date DATE NULL,
  time VARCHAR(50) NULL,
  is_paid TINYINT NOT NULL DEFAULT 0,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  hold_expiry DATETIME NULL,
  CONSTRAINT fk_private_room FOREIGN KEY (id_room) REFERENCES room(id_room),
  CONSTRAINT fk_private_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  CONSTRAINT fk_private_movie FOREIGN KEY (id_movie) REFERENCES movie(id_movie)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoice_detail_private (
  id_detail_private INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_InvoiceRoomPrivate INT UNSIGNED NOT NULL,
  id_item INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  CONSTRAINT fk_detail_private_invoice FOREIGN KEY (id_InvoiceRoomPrivate) REFERENCES invoice_room_private(id_InvoiceRoomPrivate),
  CONSTRAINT fk_detail_private_item FOREIGN KEY (id_item) REFERENCES menu_items(id_item)
) ENGINE=InnoDB;

INSERT INTO role (id_role, name_role) VALUES
  (1, 'Khách hàng'), (2, 'Quản trị viên'), (3, 'Quản lý rạp'), (4, 'Nhân viên'), (5, 'Nhân viên bán vé');

INSERT INTO `rank` (id_rank, rank_name, min_points) VALUES
  (1, 'Thành viên', 0), (2, 'Bạc', 500), (3, 'Vàng', 1000), (4, 'Kim cương', 3000);

INSERT INTO room_type (id_roomType, roomType_name, price) VALUES
  (1, 'Phòng thường', 50000), (2, 'Phòng VIP', 150000), (3, 'Phòng lớn', 250000), (4, 'Phòng 2D', 50000), (5, 'Phòng riêng', 300000);
