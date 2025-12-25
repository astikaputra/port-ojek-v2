from flask import Flask, request, jsonify
import win32print
import win32api

app = Flask(__name__)

PRINTER_NAME = "POS80 Printer"  # HARUS sama dengan di Devices & Printers

def raw_print(data):
    hPrinter = win32print.OpenPrinter(PRINTER_NAME)
    try:
        hJob = win32print.StartDocPrinter(hPrinter, 1, ("KIOSK", None, "RAW"))
        win32print.StartPagePrinter(hPrinter)

        win32print.WritePrinter(hPrinter, data.encode('cp437'))

        win32print.EndPagePrinter(hPrinter)
        win32print.EndDocPrinter(hPrinter)
    finally:
        win32print.ClosePrinter(hPrinter)

@app.route('/print', methods=['POST'])
def print_api():
    payload = request.get_json(force=True)

    ESC = "\x1B"
    GS  = "\x1D"

    text = ""
    text += ESC + "@"
    text += ESC + "a" + chr(1)
    text += "PORT OJEK\n"
    text += "==============================\n\n"

    text += ESC + "!" + chr(56)
    text += payload.get("queue_number", "A000") + "\n"
    text += ESC + "!" + chr(0)

    text += ESC + "a" + chr(0)
    text += payload.get("service_name", "TEST") + "\n\n"

    text += "TERIMA KASIH\n\n\n"
    text += GS + "V" + chr(0)  # CUT

    raw_print(text)

    return jsonify({"success": True})

if __name__ == '__main__':
    app.run(port=9100)
