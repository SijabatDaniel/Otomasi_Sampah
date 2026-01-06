import RPi.GPIO as GPIO
import time
import requests

# ===== PIN =====
PIN_PROX = 17
TRIG = 23
ECHO = 24

# ===== API =====
URL = "http://192.168.159.53/store"

GPIO.setmode(GPIO.BCM)
GPIO.setup(PIN_PROX, GPIO.IN)
GPIO.setup(TRIG, GPIO.OUT)
GPIO.setup(ECHO, GPIO.IN)

GPIO.output(TRIG, False)
time.sleep(2)

def get_distance(timeout_sec=1):
    """Mengukur jarak ultrasonic dengan timeout"""
    GPIO.output(TRIG, True)
    time.sleep(0.00001)
    GPIO.output(TRIG, False)

    start = time.time()
    stop = time.time()
    timeout = time.time() + timeout_sec

    while GPIO.input(ECHO) == 0:
        start = time.time()
        if time.time() > timeout:
            return -1  # gagal membaca jarak

    timeout = time.time() + timeout_sec
    while GPIO.input(ECHO) == 1:
        stop = time.time()
        if time.time() > timeout:
            return -1

    elapsed = stop - start
    distance = elapsed * 17150
    return round(distance, 2)

print("Sensor aktif...")

try:
    while True:
        # ===== SENSOR LOGAM =====
        raw_logam = GPIO.input(PIN_PROX)   # 0 / 1
        logam = 50 if raw_logam == 1 else 0

        # ===== SENSOR ULTRASONIK =====
        jarak = get_distance()

        # ===== TERMINAL OUTPUT =====
        status_logam = "TERDETEKSI" if logam == 50 else "TIDAK"
        if jarak == -1:
            print(f"Logam: {status_logam} | Jarak: gagal terbaca")
        else:
            print(f"Logam: {status_logam} | Jarak: {jarak} cm")

        # ===== KIRIM KE API =====
        data = {
            "logam": logam,
            "jarak": jarak
        }

        try:
            requests.get(URL, params=data, timeout=3)
            print("Data terkirim")
        except Exception as e:
            print(f"Gagal kirim: {e}")

        time.sleep(2)

except KeyboardInterrupt:
    GPIO.cleanup()
    print("Program berhenti")