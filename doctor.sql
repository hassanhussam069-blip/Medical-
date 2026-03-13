

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS medical_booking;
USE medical_booking;

-- جدول المستخدمين
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('patient', 'doctor', 'admin') DEFAULT 'patient',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول التخصصات الطبية
CREATE TABLE specialties (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_ar VARCHAR(100) NOT NULL,
    name_en VARCHAR(100),
    icon VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الأطباء
CREATE TABLE doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    specialty_id INT,
    name VARCHAR(100) NOT NULL,
    title VARCHAR(100),
    qualifications TEXT,
    experience_years INT,
    bio TEXT,
    photo VARCHAR(255),
    price DECIMAL(10,2),
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (specialty_id) REFERENCES specialties(id)
);

-- جدول المستشفيات/العيادات
CREATE TABLE hospitals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    type ENUM('hospital', 'clinic', 'medical_center') DEFAULT 'clinic',
    address VARCHAR(255),
    city VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    website VARCHAR(100),
    photo VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول فروع الأطباء في المستشفيات
CREATE TABLE doctor_branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    doctor_id INT NOT NULL,
    hospital_id INT NOT NULL,
    address VARCHAR(255),
    city VARCHAR(100),
    phone VARCHAR(20),
    examination_price DECIMAL(10,2),
    waiting_time INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id)
);

-- جدول مواعيد الأطباء
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,
    doctor_id INT,
    hospital_id INT,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed', 'no_show') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id)
);

-- جدول تقييمات الأطباء
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,
    doctor_id INT,
    hospital_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id),
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id)
);

-- جدول المدن
CREATE TABLE cities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_ar VARCHAR(100) NOT NULL,
    name_en VARCHAR(100),
    country VARCHAR(50) DEFAULT 'مصر',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المناطق
CREATE TABLE areas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    city_id INT,
    name_ar VARCHAR(100) NOT NULL,
    name_en VARCHAR(100),
    FOREIGN KEY (city_id) REFERENCES cities(id)
);

-- جدول إشعارات المستخدمين
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(200),
    message TEXT,
    type ENUM('appointment', 'reminder', 'offer', 'system') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- جدول الكوبونات والخصومات
CREATE TABLE coupons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_percentage DECIMAL(5,2),
    discount_amount DECIMAL(10,2),
    valid_from DATE,
    valid_until DATE,
    usage_limit INT,
    usage_count INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الحجوزات المدفوعة
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'vodafone', 'instapay') DEFAULT 'cash',
    status ENUM('pending', 'paid', 'refunded', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id)
);

-- إدخال بيانات تجريبية - التخصصات
INSERT INTO specialties (name_ar, name_en, icon) VALUES 
('أمراض القلب', 'Cardiology', 'fa-heart'),
('الطب العام', 'General Practice', 'fa-user-md'),
('العظام', 'Orthopedics', 'fa-bone'),
('الأطفال', 'Pediatrics', 'fa-baby'),
('الأعصاب', 'Neurology', 'fa-brain'),
('العيون', 'Ophthalmology', 'fa-eye'),
('الأسنان', 'Dentistry', 'fa-tooth'),
('الجلدية', 'Dermatology', 'fa-skin'),
('النساء والولادة', 'Gynecology', 'fa-female'),
('الأنف والأذن والحنجرة', 'ENT', 'fa-ear');

-- إدخال بيانات تجريبية - المدن
INSERT INTO cities (name_ar, name_en) VALUES 
('القاهرة', 'Cairo'),
('الإسكندرية', 'Alexandria'),
('الجيزة', 'Giza'),
('الدقهلية', 'Dakahlia'),
('الشرقية', 'Sharqia');

-- إدخال بيانات تجريبية - المستخدمين (أطباء)
INSERT INTO users (name, email, phone, password, role) VALUES 
('د. أحمد محمد', 'ahmed@doctor.com', '01012345678', '123456', 'doctor'),
('د. خالد عمر', 'khaled@doctor.com', '01023456789', '123456', 'doctor'),
('د. نور الدين', 'nour@doctor.com', '01034567890', '123456', 'doctor'),
('د. سارة علي', 'sara@doctor.com', '01045678901', '123456', 'doctor');

-- إدخال بيانات تجريبية - المستخدمين (مرضى)
INSERT INTO users (name, email, phone, password, role) VALUES 
('محمد عبدالله', 'mohamed@patient.com', '01112345678', '123456', 'patient'),
('علياء حسن', 'alia@patient.com', '01123456789', '123456', 'patient');

-- إدخال بيانات تجريبية - المستشفيات
INSERT INTO hospitals (name, type, address, city, phone, rating) VALUES 
('مستشفى السلام الدولي', 'hospital', 'مدينة نصر، القاهرة', 'القاهرة', '0123456789', 4.8),
('مستشفى الأنهار', 'hospital', 'سموحة، الإسكندرية', 'الإسكندرية', '0112345678', 4.6),
('مستشفى الحياة', 'hospital', 'الدقي، الجيزة', 'الجيزة', '0109876543', 4.7),
('مركز الصحة الطبي', 'clinic', 'المهندسين، الجيزة', 'الجيزة', '0105678901', 4.5);

-- إدخال بيانات تجريبية - الأطباء
INSERT INTO doctors (user_id, specialty_id, name, title, price, rating, review_count) VALUES 
(1, 1, 'د. أحمد محمد', 'أستاذ أمراض القلب', 250, 4.8, 120),
(2, 3, 'د. خالد عمر', 'استشاري العظام', 350, 5.0, 85),
(3, 4, 'د. نور الدين', 'أخصائي الأطفال', 150, 4.5, 200),
(4, 8, 'د. سارة علي', 'أخصائية الجلدية', 200, 4.7, 95);
(1, 1, 'د. أحمد محمد', 'أستاذ أمراض القلب', 250, 4.8, 120),
(1, 1, 'د. أحمد محمد', 'أستاذ أمراض القلب', 250, 4.8, 120),
(1, 1, 'د. أحمد محمد', 'أستاذ أمراض القلب', 250, 4.8, 120),
(1, 1, 'د. أحمد محمد', 'أستاذ أمراض القلب', 250, 4.8, 120),


-- إدخال فروع الأطباء في المستشفيات
INSERT INTO doctor_branches (doctor_id, hospital_id, city, phone, examination_price) VALUES 
(1, 1, 'القاهرة', '0123456789', 250),
(2, 2, 'الإسكندرية', '0112345678', 350),
(3, 3, 'الجيزة', '0109876543', 150),
(4, 4, 'الجيزة', '0105678901', 200);

-- إنشاء مستخدم للدخول
CREATE USER IF NOT EXISTS 'medical_user'@'localhost' IDENTIFIED BY 'medical123';
GRANT ALL PRIVILEGES ON medical_booking.* TO 'medical_user'@'localhost';
FLUSH PRIVILEGES;
