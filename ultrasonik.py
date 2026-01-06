import RPi.GPIO as GPIO
import time

# Pin GPIO
TRIG = 23  # TRIG ke GPIO23 (Pin 16)
ECHO = 24  # ECHO ke GPIO24 (Pin 18)

# Setup GPIO
GPIO.setmode(GPIO.BCM)
GPIO.setup(TRIG, GPIO.OUT)
GPIO.setup(ECHO, GPIO.IN)

def measure_distance():
    # Pastikan TRIG low
    GPIO.output(TRIG, False)
    time.sleep(0.5)  # Delay stabilisasi

    # Kirim pulsa TRIG 10 mikrodetik
    GPIO.output(TRIG, True)
    time.sleep(0.00001)
    GPIO.output(TRIG, False)

    # Tunggu echo high
    pulse_start = time.time()
    timeout = pulse_start + 0.02  # timeout 20ms
    while GPIO.input(ECHO) == 0:
        pulse_start = time.time()
        if pulse_start > timeout:
            return None  # Timeout

    # Tunggu echo low
    pulse_end = time.time()
    timeout = pulse_end + 0.02
    while GPIO.input(ECHO) == 1:
        pulse_end = time.time()
        if pulse_end > timeout:
            return None  # Timeout

    pulse_duration = pulse_end - pulse_start
    distance_cm = pulse_duration * 17150  # Konversi ke cm
    distance_cm = round(distance_cm, 2)
    return distance_cm

try:
    while True:
        distance = measure_distance()
        if distance is None:
            print("Sensor tidak terbaca!")
        else:
            print(f"Jarak: {distance} cm")
        time.sleep(1)

except KeyboardInterrupt:
    print("Program dihentikan")

finally:
    GPIO.cleanup()