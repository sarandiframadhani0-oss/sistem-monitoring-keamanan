# Sistem Monitoring Keamanan Ruangan

🔐 **Sistem deteksi jarak dan keamanan ruangan berbasis IoT menggunakan ESP32 dan sensor ultrasonik.**

## 📋 Fitur Utama

- ✅ **Real-time Distance Monitoring** - Pemantauan jarak real-time dengan sensor ultrasonik HC-SR04
- ✅ **Automatic Alert System** - Sistem alarm otomatis saat terdeteksi intrusi (jarak ≤ 3cm)
- ✅ **Web Dashboard** - Dashboard modern dengan Chart.js untuk visualisasi data
- ✅ **Buzzer Control** - Kontrol alarm buzzer via web interface
- ✅ **Data Logging** - Pencatatan otomatis semua data sensor ke database
- ✅ **API REST** - Backend API untuk integrasi dengan sistem lain

## 🏗️ Arsitektur Sistem

```
┌─────────────┐         ┌──────────────┐         ┌─────────────────┐
│   ESP32     │◄────────┤   Backend    │◄────────┤   Web Dashboard │
│  + Sensor   │         │    (PHP)     │         │   (HTML/JS)     │
└─────────────┘         └──────────────┘         └─────────────────┘
                              │
                              │
                        ┌─────▼─────┐
                        │   MySQL   │
                        │ Database  │
                        └───────────┘
```

## 📁 Struktur File

```
sistem-monitoring-keamanan/
├── api/
│   ├── get_sensor.php          # GET data sensor
│   ├── insert_sensor.php       # POST data dari ESP32
│   ├── device_control.php      # POST command buzzer
│   └── get_control.php         # GET command untuk ESP32
├── config/
│   ├── config.php              # Database configuration
│   └── database.sql            # SQL schema
├── public/
│   └── index.html              # Web dashboard
├── .env.example                # Environment template
├── .gitignore                  # Git ignore rules
└── README.md                   # Dokumentasi
```

## 🚀 Quick Start

### 1. Setup Database

```bash
mysql -u root -p < config/database.sql
```

### 2. Configure Environment

```bash
cp .env.example .env
# Edit .env dengan kredensial database kamu
```

### 3. Upload ke Server

Upload semua file ke web server dengan struktur folder yang sama.

### 4. Access Dashboard

```
http://your-domain.com/public/index.html
```

## 📡 ESP32 Setup

### Arduino Sketch (Pseudocode)

```cpp
#include <WiFi.h>
#include <HTTPClient.h>

const char* ssid = "YOUR_WIFI";
const char* password = "YOUR_PASSWORD";
const char* serverUrl = "http://your-domain.com/api/insert_sensor.php";
const char* controlUrl = "http://your-domain.com/api/get_control.php";

const int trigPin = 32;
const int echoPin = 33;
const int buzzerPin = 25;

void setup() {
    Serial.begin(115200);
    WiFi.begin(ssid, password);
    pinMode(trigPin, OUTPUT);
    pinMode(echoPin, INPUT);
    pinMode(buzzerPin, OUTPUT);
}

void loop() {
    // Measure distance
    float distance = measureDistance();
    
    // Send to server
    sendSensorData(distance);
    
    // Get command
    getDeviceCommand();
    
    delay(1000);
}

float measureDistance() {
    digitalWrite(trigPin, LOW);
    delayMicroseconds(2);
    digitalWrite(trigPin, HIGH);
    delayMicroseconds(10);
    digitalWrite(trigPin, LOW);
    
    long duration = pulseIn(echoPin, HIGH);
    return duration * 0.034 / 2;
}

void sendSensorData(float distance) {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(serverUrl);
        http.addHeader("Content-Type", "application/x-www-form-urlencoded");
        
        String payload = "distance=" + String(distance);
        int httpCode = http.POST(payload);
        
        http.end();
    }
}

void getDeviceCommand() {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(controlUrl);
        
        int httpCode = http.GET();
        if (httpCode == 200) {
            String response = http.getString();
            // Parse JSON dan extract command
            // Jika command = "buzzer_on", nyalakan buzzer
            // Jika command = "buzzer_off", matikan buzzer
        }
        
        http.end();
    }
}
```

## 🔒 Security Features

- ✅ Prepared statements untuk mencegah SQL injection
- ✅ Input validation & sanitization
- ✅ API key authentication (optional)
- ✅ CORS security headers
- ✅ Environment variables untuk sensitive data

## 📊 API Endpoints

### 1. GET Sensor Data
```bash
GET /api/get_sensor.php?limit=20&status=aman
```

**Response:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "distance": 25.5,
            "status": "aman",
            "created_at": "2024-01-15 10:30:45"
        }
    ]
}
```

### 2. POST Sensor Data (dari ESP32)
```bash
POST /api/insert_sensor.php
Content-Type: application/x-www-form-urlencoded

distance=15.5&status=aman
```

### 3. POST Device Command (dari Dashboard)
```bash
POST /api/device_control.php
Content-Type: application/x-www-form-urlencoded

command=buzzer_on
```

### 4. GET Device Command (ESP32 ambil perintah)
```bash
GET /api/get_control.php
```

**Response:**
```json
{
    "status": "success",
    "command": "buzzer_on"
}
```

## 🚀 Deployment ke Render

### 1. Push ke GitHub
```bash
git add .
git commit -m "Initial commit"
git push origin main
```

### 2. Connect ke Render
1. Login ke [Render.com](https://render.com)
2. Klik "New" → "Web Service"
3. Connect GitHub repository
4. Pilih branch `main`
5. Build command: `echo 'No build needed'`
6. Start command: `php -S 0.0.0.0:3000`

### 3. Setup Environment Variables
Tambahkan di Render dashboard:
```
DB_HOST=your-mysql-host
DB_USER=your-mysql-user
DB_PASS=your-mysql-password
DB_NAME=sistem_deteksi_jarak
ALLOWED_ORIGINS=https://your-render-url.com
API_KEY=your-secret-key
APP_ENV=production
```

## 📝 License

MIT License - Feel free to use this project for personal or commercial use.

## 📧 Support

Untuk pertanyaan atau laporan bug, silakan buat issue di repository ini.

---

**Made with ❤️ for IoT Security**
