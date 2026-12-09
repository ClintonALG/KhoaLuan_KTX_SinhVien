import random
from locust import HttpUser, task, between
from bs4 import BeautifulSoup

# Mật khẩu mặc định trong UserSeeder
DEFAULT_PASSWORD = "password"

class LaravelUser(HttpUser):
    abstract = True
    wait_time = between(2, 5)  # Thời gian nghỉ ngẫu nhiên giữa các request

    def on_start(self):
        self.login()

    def login(self):
        # 1. GET trang login để lấy CSRF token
        response = self.client.get("/login")
        soup = BeautifulSoup(response.text, "html.parser")
        token_input = soup.find("input", {"name": "_token"})
        
        if token_input:
            csrf_token = token_input["value"]
            # 2. POST credentials để đăng nhập
            self.client.post("/login", data={
                "email": self.email,
                "password": DEFAULT_PASSWORD,
                "_token": csrf_token
            }, name="Login")
        else:
            print(f"Failed to find CSRF token for {self.email}")

# ----------------------------------------------------------------
# 1. SUPER ADMIN (1 User)
# ----------------------------------------------------------------
class SuperAdminUser(LaravelUser):
    fixed_count = 1  # Chính xác 1 người

    def on_start(self):
        self.email = "test@example.com" # Email cố định trong UserSeeder
        super().on_start()

    @task(3)
    def dashboard(self):
        self.client.get("/dashboard", name="SuperAdmin: Dashboard")

    @task(1)
    def backup_system(self):
        # Truy cập trang quản lý backup (chỉ Super Admin/Admin cao cấp mới thường vào)
        self.client.get("/backup", name="SuperAdmin: Backup Manager")

    @task(2)
    def manage_users(self):
        self.client.get("/users", name="SuperAdmin: User Management")

    @task(1)
    def settings(self):
        self.client.get("/settings", name="SuperAdmin: Settings")

# ----------------------------------------------------------------
# 2. ADMIN (5 Users)
# ----------------------------------------------------------------
class AdminUser(LaravelUser):
    fixed_count = 5  # Chính xác 5 người

    def on_start(self):
        # Random từ admin01 đến admin05
        user_id = random.randint(1, 5)
        self.email = f"admin{user_id:02d}@huit.edu.com"
        super().on_start()

    @task(3)
    def dashboard(self):
        self.client.get("/dashboard", name="Admin: Dashboard")

    @task(2)
    def view_statistics(self):
        self.client.get("/statistics", name="Admin: Statistics")

    @task(2)
    def manage_rooms(self):
        self.client.get("/rooms", name="Admin: Room Management")

    @task(1)
    def manage_students(self):
        self.client.get("/students", name="Admin: Student Management")

# ----------------------------------------------------------------
# 3. STAFF (30 Users)
# ----------------------------------------------------------------
class StaffUser(LaravelUser):
    fixed_count = 30  # Chính xác 30 người (khớp UserSeeder)

    def on_start(self):
        # Random từ staff01 đến staff30
        user_id = random.randint(1, 30)
        self.email = f"staff{user_id:02d}@huit.edu.com"
        super().on_start()

    @task(3)
    def dashboard(self):
        self.client.get("/dashboard", name="Staff: Dashboard")

    @task(2)
    def view_bookings(self):
        self.client.get("/bookings", name="Staff: Bookings")

    @task(2)
    def view_repairs(self):
        self.client.get("/repairs", name="Staff: Repairs")

    @task(1)
    def create_bill(self):
        # Truy cập trang tạo hóa đơn (chỉ load trang, không submit form)
        # Cần ID user thực tế, ở đây giả lập truy cập danh sách trước
        self.client.get("/students", name="Staff: Student List")

# ----------------------------------------------------------------
# 4. STUDENT (200 Users)
# ----------------------------------------------------------------
class StudentUser(LaravelUser):
    fixed_count = 200 # Giả lập 200 sinh viên truy cập

    def on_start(self):
        # Random từ student001 đến student200
        user_id = random.randint(1, 200)
        self.email = f"student{user_id:03d}@huit.edu.com"
        super().on_start()

    @task(3)
    def view_home(self):
        self.client.get("/student/rooms", name="Student: Browse Rooms")

    @task(2)
    def view_my_bookings(self):
        self.client.get("/student/bookings", name="Student: My Bookings")

    @task(1)
    def view_notifications(self):
        self.client.get("/student/notifications", name="Student: Notifications")

    @task(1)
    def view_profile(self):
        self.client.get("/student/profile", name="Student: Profile")