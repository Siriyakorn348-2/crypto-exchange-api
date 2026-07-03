# Crypto Exchange API

RESTful API สำหรับระบบซื้อขาย Cryptocurrency 


## System Design

### Database ER Diagram

[Click here to view ER Diagram](https://docs.google.com/document/d/1NeYedE_ATH5TwbpDFmE7r4Lu9COsLrLTNnsiTBOiEcc/edit?usp=sharing)

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/Siriyakorn348-2/crypto-exchange-api.git
```

```bash
cd crypto-exchange-api
```

---

### 2. Install Dependencies

```bash
composer install
```

---

### 3. Create Environment File

Linux / macOS

```bash
cp .env.example .env
```

Windows PowerShell

```powershell
Copy-Item .env.example .env
```

---

### 4. Configure Database

## Database Setup
Create a database in MySQL

Edit the `.env` file.

Example

```env
APP_NAME="Crypto Exchange"

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crypto_exchange
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
```

---

### 5. Generate Application Key

```bash
php artisan key:generate
```

---

### 6. Run Database Migration

```bash
php artisan migrate
```

---

### 7. Seed Sample Data

```bash
php artisan db:seed
```

Seeder จะสร้างข้อมูลตัวอย่าง ได้แก่

- Users
- Currencies
- Wallets
- Orders

---

### 8. Start Development Server

```bash
php artisan serve
```

API จะพร้อมใช้งานที่

```
http://127.0.0.1:8000
```

---

## Test Users

| Name | Email | Password |
|------|-------|----------|
| Somchai Trader | somchai@example.com | password |
| Suda Wongsri | suda@example.com | password |
| Anon Newbie | anon@example.com | password |

---

## Authentication

Login

```
POST /api/login
```

Body

```json
{
    "email":"somchai@example.com",
    "password":"password"
}
```

Response

```json
{
    "token":"YOUR_ACCESS_TOKEN"
}
```

นำ Token ไปใส่ใน Header

```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## Main API Endpoints

### Authentication

| Method | Endpoint |
|---------|----------|
| POST | /api/register |
| POST | /api/login |
| POST | /api/logout |

### Wallet

| Method | Endpoint |
|---------|----------|
| GET | /api/wallets |
| GET | /api/wallets/{wallet}/transactions |
| POST | /api/wallets/deposit |

### Orders

| Method | Endpoint |
|---------|----------|
| GET | /api/orders |
| POST | /api/orders |
| GET | /api/orders/{id} |
| PATCH | /api/orders/{id}/cancel |

### Trades

| Method | Endpoint |
|---------|----------|
| POST | /api/orders/{id}/trades |
| PATCH | /api/trades/{id}/confirm-payment |
| PATCH | /api/trades/{id}/release |

### Transfers

| Method | Endpoint |
|---------|----------|
| POST | /api/transfers/internal |
| POST | /api/transfers/external |

---

## Testing

สามารถทดสอบ API ได้ผ่าน

- Postman
- Insomnia
- Thunder Client (VS Code)

ทุก Endpoint ที่ต้อง Login ต้องส่ง Header

```
Authorization: Bearer YOUR_TOKEN
```

---

## Technologies

- Laravel 10
- MySQL
- RESTful API

---

## Author

**Siriyakorn Artyangkam**