# TÀI LIỆU ĐẶC TẢ KỸ THUẬT TÍCH HỢP RESTFUL API
## HỆ THỐNG CỔNG TUYỂN SINH - ĐẠI HỌC HÙNG VƯƠNG (HVU)

> **Phiên bản:** 1.0.0  
> **Áp dụng cho:** Phiên bản API `v1`  
> **Đối tượng:** Đội ngũ phát triển phần mềm bên thứ ba (Hệ thống Quản lý Đào tạo - SIS, Phần mềm Kế toán, Cổng thanh toán / Ngân hàng).

---

## 1. TỔNG QUAN KIẾN TRÚC & MỤC ĐÍCH

Hệ thống Tuyển sinh Đại học Hùng Vương cung cấp giao diện lập trình ứng dụng RESTful API chuẩn mực nhằm tự động hóa quy trình trao đổi dữ liệu hai chiều:
1. **Hệ thống Quản lý Đào tạo (SIS):** Tiếp nhận danh sách thí sinh trúng tuyển, thông tin hồ sơ nhập học; đồng thời đồng bộ ngược lại Mã sinh viên (MSSV) và Lớp sinh hoạt về cổng tuyển sinh.
2. **Hệ thống Kế toán & Ngân hàng / Cổng thanh toán:** Tra cứu nghĩa vụ kinh phí nhập học của thí sinh theo CCCD và tiếp nhận Webhook ghi nhận kết quả thanh toán theo thời gian thực.
3. **Phần mềm tra cứu / Cổng thông tin:** Khai thác danh mục ngành tuyển sinh, tổ hợp môn, chỉ tiêu, điểm sàn và số liệu thống kê tiến độ.

---

## 2. QUY TRÌNH CẤP PHÁT KHÓA & BẢO MẬT (AUTHENTICATION)

Để kết nối với API Tuyển sinh HVU, mỗi phần mềm đối tác phải được Quản trị viên Nhà trường khởi tạo và cấp phát tài khoản định danh trên trang Quản trị (`/admin/settings/api-clients`).

```
+-------------------------------------------------------------+
|               TRANG QUẢN TRỊ TUYỂN SINH HVU                 |
|               (Admin Portal: /admin/settings/api-clients)   |
+-------------------------------------------------------------+
                              |
       Cấp phát: Client Key, Secret Token, Scopes, IP Whitelist
                              v
+-------------------------------------------------------------+
|              HỆ THỐNG ĐỐI TÁC (SIS / Kế toán / Bank)        |
+-------------------------------------------------------------+
                              |
       Gửi Request kèm: Header "Authorization: Bearer <token>"
                              v
+-------------------------------------------------------------+
|              API GATEWAY & AUTH MIDDLEWARE HVU              |
| 1. Kiểm tra Secret Token & Client Key                       |
| 2. Kiểm tra IP Whitelist (IP đối tác có hợp lệ?)             |
| 3. Kiểm tra Phân quyền Scopes (Được gọi endpoint này không?) |
| 4. Kiểm tra Rate Limiting (Có vượt ngưỡng req/min?)         |
| 5. Ghi nhật ký (Audit Log) & Trả lời JSON                   |
+-------------------------------------------------------------+
```

### 2.1. Bộ thông tin cấp phát cho đối tác
Khi đối tác được cấp quyền, Nhà trường sẽ cung cấp 2 thông số bảo mật:
1. **Client ID / Client Key:** (Ví dụ: `hvu_sis_23d0a95b9576a0f9`) - Định danh phần mềm đối tác.
2. **Secret Token:** (Chuỗi Hex bí mật 64 ký tự) - Dùng làm Bearer Token xác thực.  
   *(Khóa này tương đương mật khẩu cấp cao, tuyệt đối không để lộ trong mã nguồn phía frontend/client-side).*

### 2.2. Phương thức truyền Token xác thực
Mọi yêu cầu gửi đến các endpoint API bắt buộc phải kèm theo Header HTTP:

```http
Authorization: Bearer <SECRET_TOKEN>
X-Client-Id: <CLIENT_KEY>
Content-Type: application/json
Accept: application/json
```

*(Hệ thống cũng hỗ trợ truyền dự phòng qua header `X-API-KEY: <SECRET_TOKEN>` nếu hệ thống của đối tác không cấu hình được Bearer Auth).*

### 2.3. Ma trận Phân quyền (Scopes Matrix)
Mỗi đối tác chỉ được cấp phát các quyền tương ứng với nghiệp vụ của mình. Hệ thống sẽ chặn `403 Forbidden` nếu gọi endpoint nằm ngoài phạm vi được duyệt:

| Mã Quyền (Scope) | Tên quyền | Áp dụng cho đối tác | Mô tả |
| :--- | :--- | :--- | :--- |
| `read:admitted` | Đọc danh sách trúng tuyển | Phần mềm QLĐT (SIS) | Đọc thông tin hồ sơ, điểm số, ngành trúng tuyển, thông tin liên lạc của thí sinh |
| `write:student_code` | Cập nhật MSSV & Lớp | Phần mềm QLĐT (SIS) | Đẩy ngược Mã sinh viên và lớp sinh hoạt vào dữ liệu hồ sơ |
| `read:fee` | Tra cứu nghĩa vụ học phí | Kế toán, Ngân hàng | Tra cứu số tiền kinh phí nhập học phải nộp và số tài khoản chỉ định |
| `write:fee` | Webhook xác nhận nộp tiền | Cổng thanh toán, Ngân hàng | Ghi nhận thí sinh đã thanh toán thành công kinh phí nhập học |
| `read:catalog` | Đọc danh mục công khai | Cổng thông tin, Báo chí | Tra cứu danh mục ngành, tổ hợp, phương thức xét tuyển, số liệu thống kê |

### 2.4. Kiểm soát An toàn (IP Whitelist & Rate Limiting)
- **IP Whitelist:** Đối tác cần đăng ký trước danh sách địa chỉ IP Public của máy chủ gửi request (Ví dụ: `118.70.12.34, 14.162.55.99`). Yêu cầu gửi từ IP ngoài danh sách sẽ bị từ chối ngay lập tức.
- **Tần suất gọi (Rate Limiting):** Mặc định mỗi khóa API được cấp phép gọi tối đa **120 đến 300 yêu cầu / phút**. Nếu vượt quá, hệ thống sẽ trả về mã `429 Too Many Requests`.

---

## 3. QUY ƯỚC DỮ LIỆU & MÃ LỖI (RESPONSE FORMAT)

### 3.1. Cấu trúc phản hồi thành công (HTTP 200 / 201)
```json
{
    "status": 200,
    "success": true,
    "message": "Thông điệp kết quả",
    "timestamp": "2026-11-11T16:53:14+07:00",
    "meta": {
        "total": 9822,
        "page": 1,
        "limit": 50,
        "total_pages": 197,
        "has_more": true
    },
    "data": [ ... ]
}
```

### 3.2. Cấu trúc phản hồi lỗi
```json
{
    "status": 401,
    "success": false,
    "message": "Xác thực thất bại: Token hoặc Client Key không hợp lệ hoặc đã bị vô hiệu hóa.",
    "timestamp": "2026-11-11T16:53:14+07:00"
}
```

### 3.3. Các mã trạng thái HTTP tiêu chuẩn
- `200 OK`: Xử lý thành công và trả về dữ liệu.
- `400 Bad Request`: Dữ liệu gửi lên sai định dạng hoặc thiếu thông tin hợp lệ.
- `401 Unauthorized`: Chưa truyền Token hoặc Token đã hết hạn / bị vô hiệu hóa.
- `403 Forbidden`: IP không nằm trong Whitelist hoặc Tài khoản không có Scope tương ứng.
- `404 Not Found`: Không tìm thấy tài nguyên (ví dụ: Không có thí sinh với số CCCD này).
- `422 Unprocessable Entity`: Dữ liệu đầu vào vi phạm ràng buộc nghiệp vụ.
- `429 Too Many Requests`: Vượt quá số lần gọi cho phép trong 1 phút.
- `500 Internal Server Error`: Lỗi hệ thống nội bộ từ máy chủ tuyển sinh.

---

## 4. CHI TIẾT CÁC ENDPOINT TÍCH HỢP

### Phân hệ 1: Quản lý Đào tạo (SIS)

#### 4.1. Lấy danh sách thí sinh trúng tuyển / nhập học
- **Endpoint:** `GET /api/v1/admitted-students`
- **Quyền yêu cầu (Scope):** `read:admitted`
- **Tham số truy vấn (Query Params):**
  - `page` *(int, mặc định: 1)*: Trang hiện tại.
  - `limit` *(int, mặc định: 50, tối đa: 200)*: Số bản ghi trên 1 trang.
  - `session_id` *(int, tùy chọn)*: ID đợt tuyển sinh.
  - `nam` *(int, tùy chọn)*: Năm tuyển sinh (ví dụ: `2026`).
  - `ma_nganh` *(string, tùy chọn)*: Lọc theo mã ngành (ví dụ: `7140206`).
  - `status` *(string, tùy chọn)*: `all` (tất cả), `da_nhap_hoc` (đã xác nhận nhập học), `chua_nhap_hoc` (chưa nhập học).
  - `search` *(string, tùy chọn)*: Tìm kiếm theo CCCD, Họ tên, SBD hoặc Mã sinh viên.

**Dữ liệu trả về (Data Object):**
```json
{
    "status": 200,
    "success": true,
    "message": "Lấy danh sách thí sinh trúng tuyển thành công",
    "meta": {
        "total": 1,
        "page": 1,
        "limit": 50,
        "total_pages": 1,
        "has_more": false
    },
    "data": [
        {
            "id": 32210,
            "session_id": 9,
            "ten_dot_tuyen_sinh": "Tuyển sinh đợt 1 - Chính thức",
            "nam_tuyen_sinh": 2026,
            "so_cccd": "025204001234",
            "ho_ten": "NGUYỄN VĂN AN",
            "ngay_sinh": "15/08/2008",
            "gioi_tinh": "Nam",
            "dan_toc": "Kinh",
            "dien_thoai": "0987654321",
            "email": "nguyenvanan@gmail.com",
            "dia_chi_chi_tiet": "Phường Tiên Cát, Thành phố Việt Trì, Phú Thọ",
            "so_bao_danh": "THV00123",
            "khu_vuc": "KV1",
            "doi_tuong": "01",
            "ma_nganh": "7480201",
            "ten_nganh": "Công nghệ thông tin",
            "to_hop": "A00",
            "phuong_thuc": "Xét học bạ THPT",
            "diem_xet_tuyen": 26.50,
            "diem_mon_1": 9.0,
            "diem_mon_2": 8.5,
            "diem_mon_3": 9.0,
            "diem_uu_tien": 0.0,
            "so_giay_bao": "HVU/2026/00123",
            "ma_sinh_vien": "2611010045",
            "lop_sinh_hoat": "K24_CNTT_A",
            "trang_thai_nhap_hoc": "da_nhap_hoc",
            "da_nop_tien": true,
            "ngay_nhap_hoc": "2026-08-25 09:30:00"
        }
    ]
}
```

---

#### 4.2. Đồng bộ Mã sinh viên (MSSV) và Lớp sinh hoạt từ SIS về Tuyển sinh
- **Endpoint:** `POST /api/v1/students/sync-status`
- **Quyền yêu cầu (Scope):** `write:student_code`
- **Header:** `Content-Type: application/json`
- **Request Body (JSON):**
```json
{
    "cccd": "025204001234",
    "ma_sinh_vien": "2611010045",
    "lop_sinh_hoat": "K24_CNTT_A",
    "ghi_chu": "Đã tiếp nhận hồ sơ gốc và cấp thẻ SV",
    "trang_thai_ho_so_goc": "DU_HO_SO"
}
```
**Dữ liệu trả về:**
```json
{
    "status": 200,
    "success": true,
    "message": "Đồng bộ thông tin sinh viên từ Quản lý Đào tạo thành công",
    "data": {
        "cccd": "025204001234",
        "ho_ten": "NGUYỄN VĂN AN",
        "ma_sinh_vien": "2611010045",
        "lop_sinh_hoat": "K24_CNTT_A",
        "updated_at": "2026-11-11T16:50:00+07:00"
    }
}
```

---

### Phân hệ 2: Kế toán & Thu học phí / Cổng thanh toán

#### 4.3. Tra cứu nghĩa vụ kinh phí nhập học của thí sinh
- **Endpoint:** `GET /api/v1/fee-inquiry?cccd=025204001234`
- **Quyền yêu cầu (Scope):** `read:fee`
- **Tham số truy vấn (Query Params):**
  - `cccd` *(bắt buộc)*: Số Căn cước công dân của thí sinh.

**Dữ liệu trả về:**
```json
{
    "status": 200,
    "success": true,
    "message": "Tra cứu thông tin kinh phí nhập học thành công",
    "data": {
        "thi_sinh": {
            "so_cccd": "025204001234",
            "ho_ten": "NGUYỄN VĂN AN",
            "ngay_sinh": "15/08/2008",
            "nganh_trung_tuyen": {
                "ma_nganh": "7480201",
                "ten_nganh": "Công nghệ thông tin"
            },
            "dot_tuyen_sinh": "Tuyển sinh đợt 1 - Chính thức",
            "nam_tuyen_sinh": 2026
        },
        "tai_chinh": {
            "so_tien_phai_nop": 6850000,
            "so_tien_da_nop": 0,
            "con_thieu": 6850000,
            "trang_thai_thanh_toan": "CHƯA THANH TOÁN",
            "da_nop_du": false,
            "thong_tin_chuyen_khoan": {
                "so_tai_khoan": "2800201008888",
                "ngan_hang": "Agribank - Chi nhánh Phú Thọ",
                "noi_dung_chuyen_khoan": "HVU 025204001234 NOP KINH PHI NHAP HOC"
            }
        },
        "nhap_hoc": {
            "trang_thai": "chua_nhap_hoc",
            "ngay_nhap_hoc": null
        }
    }
}
```

---

#### 4.4. Webhook tiếp nhận kết quả thanh toán từ Ngân hàng / Cổng thanh toán
- **Endpoint:** `POST /api/v1/payment-callback`
- **Quyền yêu cầu (Scope):** `write:fee`
- **Request Body (JSON):**
```json
{
    "cccd": "025204001234",
    "so_tien": 6850000,
    "ma_giao_dich": "FT263159981245",
    "ngan_hang": "VietinBank",
    "ghi_chu": "Thanh toan truc tuyen qua cong VNPAY-QR"
}
```
**Dữ liệu trả về:**
```json
{
    "status": 200,
    "success": true,
    "message": "Ghi nhận thanh toán kinh phí nhập học thành công qua API Webhook",
    "data": {
        "so_cccd": "025204001234",
        "ho_ten": "NGUYỄN VĂN AN",
        "so_tien_ghi_nhan": 6850000,
        "ma_giao_dich": "FT263159981245",
        "trang_thai": "THANH_TOAN_THANH_CONG",
        "updated_at": "2026-11-11T16:55:00+07:00"
    }
}
```

---

### Phân hệ 3: Danh mục & Thống kê tuyển sinh

#### 4.5. Lấy danh mục Ngành, chỉ tiêu, điểm sàn & tổ hợp
- **Endpoint:** `GET /api/v1/public/majors?nam=2026`
- **Quyền yêu cầu (Scope):** `read:catalog`
- **Tham số:** `nam` *(tùy chọn)*.

#### 4.6. Lấy danh mục Tổ hợp xét tuyển
- **Endpoint:** `GET /api/v1/public/combinations`
- **Quyền yêu cầu (Scope):** `read:catalog`

#### 4.7. Lấy danh mục Phương thức xét tuyển
- **Endpoint:** `GET /api/v1/public/methods`
- **Quyền yêu cầu (Scope):** `read:catalog`

#### 4.8. Báo cáo thống kê tiến độ tuyển sinh
- **Endpoint:** `GET /api/v1/public/statistics`
- **Quyền yêu cầu (Scope):** `read:catalog`
- **Tham số:** `session_id` *(tùy chọn)*: Lọc theo đợt tuyển sinh.

---

## 5. CODE MẪU TÍCH HỢP (SAMPLE CODE)

### 5.1. cURL (Dòng lệnh)
```bash
curl -X GET "https://tuyensinh.hvu.edu.vn/api/v1/admitted-students?limit=10" \
     -H "Authorization: Bearer b4b4d41cf91909836436ce012e070859e11b6d05bafe40941d1813f92ee3fdb1" \
     -H "X-Client-Id: hvu_sis_23d0a95b9576a0f9" \
     -H "Accept: application/json"
```

### 5.2. PHP (Guzzle HTTP hoặc cURL)
```php
<?php
$token = 'b4b4d41cf91909836436ce012e070859e11b6d05bafe40941d1813f92ee3fdb1';
$clientId = 'hvu_sis_23d0a95b9576a0f9';
$apiUrl = 'https://tuyensinh.hvu.edu.vn/api/v1/students/sync-status';

$payload = [
    'cccd' => '025204001234',
    'ma_sinh_vien' => '2611010045',
    'lop_sinh_hoat' => 'K24_CNTT_A'
];

$ch = curl_init($apiUrl);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $token",
        "X-Client-Id: $clientId",
        "Content-Type: application/json",
        "Accept: application/json"
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);
if ($httpCode === 200 && $result['success']) {
    echo "Đồng bộ thành công cho sinh viên: " . $result['data']['ho_ten'];
} else {
    echo "Lỗi: " . ($result['message'] ?? 'Không xác định');
}
```

### 5.3. Python (Requests)
```python
import requests

API_URL = "https://tuyensinh.hvu.edu.vn/api/v1/fee-inquiry"
HEADERS = {
    "Authorization": "Bearer b4b4d41cf91909836436ce012e070859e11b6d05bafe40941d1813f92ee3fdb1",
    "X-Client-Id": "hvu_sis_23d0a95b9576a0f9",
    "Accept": "application/json"
}

response = requests.get(API_URL, headers=HEADERS, params={"cccd": "025204001234"})
if response.status_code == 200:
    data = response.json().get("data", {})
    tai_chinh = data.get("tai_chinh", {})
    print(f"Số tiền cần nộp: {tai_chinh.get('so_tien_phai_nop')} VNĐ")
    print(f"Trạng thái: {tai_chinh.get('trang_thai_thanh_toan')}")
else:
    print(f"Lỗi: {response.json().get('message')}")
```

### 5.4. Node.js (Axios / Fetch)
```javascript
import axios from 'axios';

const api = axios.create({
    baseURL: 'https://tuyensinh.hvu.edu.vn/api/v1',
    headers: {
        'Authorization': 'Bearer b4b4d41cf91909836436ce012e070859e11b6d05bafe40941d1813f92ee3fdb1',
        'X-Client-Id': 'hvu_sis_23d0a95b9576a0f9',
        'Content-Type': 'application/json'
    }
});

async function syncPayment() {
    try {
        const res = await api.post('/payment-callback', {
            cccd: '025204001234',
            so_tien: 6850000,
            ma_giao_dich: 'GD_20261111_001',
            ngan_hang: 'VietinBank'
        });
        console.log('Thành công:', res.data.message);
    } catch (err) {
        console.error('Lỗi gọi API:', err.response?.data || err.message);
    }
}

syncPayment();
```

---

## 6. HỖ TRỢ KỸ THUẬT & LIÊN HỆ

Mọi thắc mắc về tích hợp kỹ thuật hoặc yêu cầu cấp mới/thay đổi IP Whitelist, vui lòng liên hệ:
- **Đơn vị quản lý:** Trung tâm Công nghệ thông tin & Thư viện - Trường Đại học Hùng Vương
- **Hệ thống Quản trị:** Menu `HỆ THỐNG` $\rightarrow$ `Quản lý Khóa API` trên trang Quản trị Tuyển sinh.
