<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز طبيب - Medical Booking</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
                <span>طبيبي</span>
            </div>
            <nav>
                <a href="#home">الرئيسية</a>
                <a href="#doctors">الأطباء</a>
                <a href="#specialties">التخصصات</a>
                <a href="#hospitals">المستشفيات</a>
            </nav>
            <div class="auth-buttons">
                <button class="btn-login" onclick="showLoginModal()">تسجيل دخول</button>
                <button class="btn-signup" onclick="showRegisterModal()">حساب جديد</button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>احجز موعد مع أفضل الأطباء</h1>
            <p>ابحث عن طبيب واحجز موعدك الآن بسهولة وأمان</p>
            
            <div class="search-box">
                <form action="#doctors" method="get">
                    <div class="search-inputs">
                        <select name="specialty" id="specialty">
                            <option value="">اختر التخصص</option>
<?php
                            $stmt = $pdo->query("SELECT * FROM specialties ORDER BY name_ar");
                            $specialties = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($specialties as $s) {
                                echo '<option value="'.$s['id'].'">'.$s['name_ar'].'</option>';
                            }
                            ?>
                        </select>
                        <select name="city" id="city">
                            <option value="">اختر المدينة</option>
                            <?php
                            foreach($cities as $c) {
                                echo '<option value="'.$c['name_ar'].'">'.$c['name_ar'].'</option>';
                            }
                            ?>
                        </select>
                        <input type="text" name="search" placeholder="ابحث باسم الطبيب">
                        <button type="submit" class="search-btn"><i class="fas fa-search"></i> بحث</button>
                    </div>
                </form>
            </div>
            
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-number"><?php ("SELECT COUNT(*) as cnt FROM doctors")['cnt'] ?? 0; ?></span>
                    <span class="stat-label">طبيب</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php ("SELECT COUNT(*) as cnt FROM hospitals")['cnt'] ?? 0; ?></span>
                    <span class="stat-label">مستشفى</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php ("SELECT COUNT(*) as cnt FROM appointments")['cnt'] ?? 0; ?></span>
                    <span class="stat-label">موعد</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Specialties Section -->
    <section class="specialties" id="specialties">
        <div class="container">
            <h2 class="section-title">تصفح حسب التخصص</h2>
            <div class="specialties-grid">
                <?php
                $specialties = ("SELECT * FROM specialties ORDER BY name_ar");
                 {
                    $count = ("SELECT COUNT(*) as cnt FROM doctors WHERE specialty_id = ".$s['id'])['cnt'];
                     '<div class="specialty-card" onclick="searchBySpecialty('.$s['id'].')">
                        <i class="fas fa-heart"></i>
                        <h3>'.$s['name_ar'].'</h3>
                        <span>'.$count.' طبيب</span>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Doctors Section -->
    <section class="top-doctors" id="doctors">
        <div class="container">
            <h2 class="section-title">أفضل الأطباء</h2>
            <div class="doctors-grid" id="doctors-container">
                <?php
                $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name
                        FROM doctors d 
                        LEFT JOIN specialties s ON d.specialty_id = s.id 
                        LEFT JOIN doctor_branches db ON d.id = db.doctor_id
                        LEFT JOIN hospitals h ON db.hospital_id = h.id
                        WHERE d.is_available = 1
                        ORDER BY d.rating DESC
                        LIMIT 8";
                
                
                foreach($doctors as $doc) {
                    echo '<div class="doctor-card">
                        <div class="doctor-img">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="doctor-info">
                            <h3>'.$doc['name'].'</h3>
                            <p class="specialty">'.$doc['title'].' - '.$doc['specialty_name'].'</p>
                            <p class="hospital"><i class="fas fa-hospital"></i> '.$doc['hospital_name'].'</p>
                            <div class="rating">';
                    
                    $rating = round($doc['rating']);
                    for($i=1; $i<=5; $i++) {
                        if($i <= $rating) {
                            echo '<i class="fas fa-star"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    echo '<span>('.$doc['review_count'].')</span>
                            </div>
                            <div class="price">
                                <span class="new-price">'.$doc['price'].' ج.م</span>
                            </div>
                            <button class="btn-book" onclick="bookAppointment('.$doc['id'].', \''.$doc['name'].'\')">احجز الآن</button>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Hospitals Section -->
    <section class="hospitals" id="hospitals">
        <div class="container">
            <h2 class="section-title">المستشفيات والعيادات</h2>
            <div class="hospitals-grid">
                <?php
                $hospitals = ("SELECT * FROM hospitals ORDER BY rating DESC LIMIT 6");
                
                    echo '<div class="hospital-card">
                        <div class="hospital-img">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="hospital-info">
                            <h3>'.$h['name'].'</h3>
                            <p><i class="fas fa-map-marker-alt"></i> '.$h['address'].'</p>
                            <p><i class="fas fa-phone"></i> '.$h['phone'].'</p>
                            <div class="hospital-rating">
                                <i class="fas fa-star"></i>
                                <span>'.$h['rating'].'</span>
                            </div>
                        </div>
                    </div>';
                
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="logo">
                        <i class="fas fa-heartbeat"></i>
                        <span>طبيبي</span>
                    </div>
                    <p>منصة حجز المواعيد الطبية الأولى في مصر</p>
                </div>
                <div class="footer-section">
                    <h4>روابط سريعة</h4>
                    <ul>
                        <li><a href="#">عن المنصة</a></li>
                        <li><a href="#">الأطباء</a></li>
                        <li><a href="#">المستشفيات</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>تواصل معنا</h4>
                    <p><i class="fas fa-phone"></i> 15000</p>
                    <p><i class="fas fa-envelope"></i> info@tabibi.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 طبيبي. جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('loginModal')">&times;</span>
            <h2>تسجيل دخول</h2>
            <form onsubmit="return handleLogin(event)">
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">تسجيل دخول</button>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('registerModal')">&times;</span>
            <h2>حساب جديد</h2>
            <form onsubmit="return handleRegister(event)">
                <div class="form-group">
                    <label>الاسم</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">إنشاء حساب</button>
            </form>
        </div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('bookingModal')">&times;</span>
            <h2>حجز موعد</h2>
            <form onsubmit="return handleBooking(event)">
                <input type="hidden" id="bookingDoctorId" name="doctor_id">
                <div class="form-group">
                    <label>الطبيب</label>
                    <input type="text" id="bookingDoctorName" readonly>
                </div>
                <div class="form-group">
                    <label>تاريخ الموعد</label>
                    <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>الوقت</label>
                    <select name="time" required>
                        <option value="">اختر الوقت</option>
                        <option value="09:00">09:00 صباحاً</option>
                        <option value="09:30">09:30 صباحاً</option>
                        <option value="10:00">10:00 صباحاً</option>
                        <option value="10:30">10:30 صباحاً</option>
                        <option value="11:00">11:00 صباحاً</option>
                        <option value="11:30">11:30 صباحاً</option>
                        <option value="12:00">12:00 ظهراً</option>
                        <option value="14:00">02:00 ظهراً</option>
                        <option value="14:30">02:30 ظهراً</option>
                        <option value="15:00">03:00 ظهراً</option>
                        <option value="15:30">03:30 ظهراً</option>
                        <option value="16:00">04:00 ظهراً</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>اسم المريض</label>
                    <input type="text" name="patient_name" required>
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="tel" name="patient_phone" required>
                </div>
                <button type="submit" class="btn-submit">تأكيد الحجز</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // عرض نوافذ الـ Modal
        function showLoginModal() {
            document.getElementById('loginModal').style.display = 'flex';
        }
        
        function showRegisterModal() {
            document.getElementById('registerModal').style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        function bookAppointment(doctorId, doctorName) {
            document.getElementById('bookingDoctorId').value = doctorId;
            document.getElementById('bookingDoctorName').value = doctorName;
            document.getElementById('bookingModal').style.display = 'flex';
        }
        
        // إغلاق النافذة عند النقر خارجها
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
        
        // معالجة تسجيل الدخول
        function handleLogin(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'login');
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    alert('مرحباً ' + data.data.name);
                    closeModal('loginModal');
                    localStorage.setItem('user_id', data.data.id);
                    localStorage.setItem('user_name', data.data.name);
                } else {
                    alert(data.message);
                }
            });
            return false;
        }
        
        // معالجة التسجيل
        function handleRegister(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'register');
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if(data.status === 'success') {
                    closeModal('registerModal');
                }
            });
            return false;
        }
        
        // معالجة الحجز
        function handleBooking(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'book');
            
            // استخدام patient_id من localStorage أو قيمة افتراضية
            const patientId = localStorage.getItem('user_id') || 1;
            formData.append('patient_id', patientId);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if(data.status === 'success') {
                    closeModal('bookingModal');
                    event.target.reset();
                }
            });
            return false;
        }
        
        // البحث بالتخصص
        function searchBySpecialty(specialtyId) {
            window.location.href = '?specialty=' + specialtyId + '#doctors';

        }
        <?php
// API للتواصل بين الموقع وقاعدة البيانات
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// تضمين ملف الإعدادات
include 'config.php';
global $pdo;

// دالة معالجة طلبات GET
function handleGet() {
    global $pdo;
    $action = $_GET['action'] ?? '';
    
    switch($action) {
        case 'specialties':
            $result = fetchAll($pdo, "SELECT * FROM specialties ORDER BY name_ar");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'doctors':
            $specialty = $_GET['specialty'] ?? '';
            $city = $_GET['city'] ?? '';
            $search = $_GET['search'] ?? '';
            
            $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name
                    FROM doctors d 
                    LEFT JOIN specialties s ON d.specialty_id = s.id 
                    LEFT JOIN doctor_branches db ON d.id = db.doctor_id
                    LEFT JOIN hospitals h ON db.hospital_id = h.id
                    WHERE d.is_available = 1";
            
            if ($specialty) $sql .= " AND d.specialty_id = $specialty";
            if ($search) $sql .= " AND d.name LIKE '%$search%'";
            if ($city) $sql .= " AND h.city LIKE '%$city%'";
            
            $sql .= " ORDER BY d.rating DESC";
            $result = fetchAll($pdo, $sql);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'doctor':
            $id = $_GET['id'] ?? 0;
            $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name
                    FROM doctors d 
                    LEFT JOIN specialties s ON d.specialty_id = s.id 
                    LEFT JOIN doctor_branches db ON d.id = db.doctor_id
                    LEFT JOIN hospitals h ON db.hospital_id = h.id
                    WHERE d.id = $id";
            $result = fetch($pdo, $sql);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'hospitals':
            $result = fetchAll($pdo, "SELECT * FROM hospitals ORDER BY rating DESC");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'cities':
            $result = fetchAll($pdo, "SELECT * FROM cities ORDER BY name_ar");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'doctor_times':
            $doctor_id = $_GET['doctor_id'] ?? 0;
            $date = $_GET['date'] ?? date('Y-m-d');
            $times = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '14:00', '14:30', '15:00', '15:30', '16:00'];
            $booked = fetchAll($pdo, "SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status != 'cancelled'", [$doctor_id, $date]);
            $booked_times = array_column($booked, 'appointment_time');
            $available = array_diff($times, $booked_times);
            echo json_encode(['status' => 'success', 'data' => array_values($available)]);
            break;
            
        case 'reviews':
            $doctor_id = $_GET['doctor_id'] ?? 0;
            $result = fetchAll($pdo, "SELECT r.*, u.name as patient_name FROM reviews r LEFT JOIN users u ON r.patient_id = u.id WHERE r.doctor_id = ? ORDER BY r.created_at DESC", [$doctor_id]);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        default:
            echo json_encode(['status' => 'error', 'message' => 'إجراء غير معروف']);
    }
}

// دالة معالجة طلبات POST
function handlePost() {
    global $pdo;
    $action = $_POST['action'] ?? '';
    
    switch($action) {
        case 'register':
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (registerUser($pdo, $name, $email, $phone, $password)) {
                echo json_encode(['status' => 'success', 'message' => 'تم التسجيل بنجاح']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل التسجيل']);
            }
            break;
            
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = loginUser($pdo, $email, $password);
            if ($user) {
                echo json_encode(['status' => 'success', 'data' => $user]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'بيانات الدخول غير صحيحة']);
            }
            break;
            
        case 'book':
            $patient_id = $_POST['patient_id'] ?? 0;
            $doctor_id = $_POST['doctor_id'] ?? 0;
            $hospital_id = $_POST['hospital_id'] ?? 0;
            $date = $_POST['date'] ?? '';
            $time = $_POST['time'] ?? '';
            
            if (bookAppointment($pdo, $patient_id, $doctor_id, $hospital_id, $date, $time)) {
                echo json_encode(['status' => 'success', 'message' => 'تم الحجز بنجاح']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل الحجز']);
            }
            break;
            
        case 'review':
            $patient_id = $_POST['patient_id'] ?? 0;
            $doctor_id = $_POST['doctor_id'] ?? 0;
            $rating = $_POST['rating'] ?? 5;
            $comment = $_POST['comment'] ?? '';
            
            if (addReview($pdo, $patient_id, $doctor_id, $rating, $comment)) {
                echo json_encode(['status' => 'success', 'message' => 'شكراً لتقييمك']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل إضافة التقييم']);
            }
            break;
            
        default:
            echo json_encode(['status' => 'error', 'message' => 'إجراء غير معروف']);
    }
}

// تحديد نوع الطلب
$method = $_SERVER['REQUEST_METHOD'];

// توجيه الطلبات
switch($method) {
    case 'GET':
        handleGet();
        break;
    case 'POST':
        handlePost();
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'طريقة طلب غير مدعومة']);
}
?>

    </script>
</body>
</html>

