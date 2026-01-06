import RPi.GPIO as GPIO
import time
import requests

# Alur Wiring Proximity
# Coklat → 5V (Pin 2 Raspberry Pi)
# Biru   → GND (Pin 6)
# Hitam  → GPIO (misal GPIO17)

# Pin Sensor	Koordinat
# VCC	A10
# TRIG	A11
# ECHO	A12
# GND	A13

# Ultrasonik	Raspberry Pi
# VCC	5V
# GND	GND
# TRIG	GPIO23
# ECHO	GPIO24

# ===== PIN =====
PIN_PROX = 17
TRIG = 23
ECHO = 24

# ===== API =====
URL = "http://192.168.159.53/api/store"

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
        logam = GPIO.input(PIN_PROX)
        jarak = get_distance()

        # Tampilkan hasil di terminal
        if jarak == -1:
            print(f"Logam: {logam} | Jarak: gagal terbaca")
        else:
            print(f"Logam: {logam} | Jarak: {jarak} cm")

        # Kirim data ke API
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