

-- جدول الإعدادات
CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  school_name VARCHAR(255) DEFAULT 'مدرستي',
  school_year VARCHAR(20) DEFAULT '2025'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول الصفوف
CREATE TABLE IF NOT EXISTS classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  fee DECIMAL(12,2) DEFAULT 0,
  sections TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول الطلاب
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(50),
  parent_name VARCHAR(255),
  parent_phone VARCHAR(50),
  parent_address TEXT,
  class_id INT,
  section VARCHAR(20),
  annual_fee DECIMAL(12,2) DEFAULT 0,
  total_paid DECIMAL(12,2) DEFAULT 0,
  year VARCHAR(20),
  photo VARCHAR(255),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول المدفوعات (أقساط الطلاب)
CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  amount DECIMAL(12,2) NOT NULL,
  date DATE NOT NULL,
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول الموظفين
CREATE TABLE IF NOT EXISTS staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(50),
  role VARCHAR(120),
  salary DECIMAL(12,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول السلفيات / الدفعات للموظفين
CREATE TABLE IF NOT EXISTS advances (
  id INT AUTO_INCREMENT PRIMARY KEY,
  staff_id INT,
  amount DECIMAL(12,2),
  date DATE,
  note TEXT,
  FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول المخزون
CREATE TABLE IF NOT EXISTS inventory (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item VARCHAR(255),
  qty INT,
  cost DECIMAL(12,2),
  date DATE,
  `type` ENUM('in','out') DEFAULT 'in'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول الحضور
CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  `date` DATE,
  status ENUM('present','absent','late') DEFAULT 'absent',
  subject VARCHAR(120) DEFAULT NULL,
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- بيانات افتراضية
INSERT INTO settings (school_name, school_year) VALUES ('مدرستي النموذجية','2025')
ON DUPLICATE KEY UPDATE school_year=VALUES(school_year);

INSERT INTO classes (name, fee, sections) VALUES
('الصف الأول', 10000, 'أ,ب'),
('الصف الثاني', 12000, 'أ,ب')
ON DUPLICATE KEY UPDATE fee=VALUES(fee);
