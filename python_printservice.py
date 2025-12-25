from flask import Flask, request, jsonify
from escpos.printer import Serial
import time

app = Flask(__name__)

# GANTI COM PORT SESUAI PC
PRINTER_PORT = 'USB001'
BAUDRATE = 9600

def print_ticket(data):
    p = Serial(
        port=PRINTER_PORT,
        baudrate=BAUDRATE,
        timeout=1
    )

    p.set(align='center', width=2, height=2)
    p.text(data['queue_number'] + "\n\n")

    p.set(align='left', width=1, height=1)
    p.text("Layanan:\n")
    p.text(data['service_name'] + "\n")
    p.text("--------------------------------\n")

    if data.get('customer_name'):
        p.text(f"Nama : {data['customer_name']}\n")
    if data.get('customer_phone'):
        p.text(f"HP   : {data['customer_phone']}\n")

    p.text(f"Tanggal : {data['date']}\n")
    p.text(f"Jam     : {data['time']}\n")
    p.text(f"Biaya   : {data['price_formatted']}\n\n")

    p.text("Estimasi Tunggu:\n")
    p.text(data['estimated_wait_time_formatted'] + "\n\n")

    p.text("--------------------------------\n")
    p.text("TERIMA KASIH\nSELAMAT JALAN\n\n")

    p.cut()
    p.close()

@app.route('/print', methods=['POST'])
def print_api():
    data = request.json
    print_ticket(data)
    return jsonify({"success": True})

if __name__ == '__main__':
    app.run(host='127.0.0.1', port=9100)
