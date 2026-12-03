import requests
import json
url = "http://localhost/CRM/invite/dfc93be1ce90dc7e88d6eeaa49e8fb79630041beed4031e321dd9c406a941310"
payload = {
    "name": "Test User",
    "email": "test@gmail.com",
    "phone": "9999999999",
    "password": "Password123",
    "username": "testuser",
    "bank_name": "PNB",
    "account_no": "123",
    "ifsc_code": "PUNB",
    "upi_id": "",
    "aadhar_no": "123",
    "pan_no": "123"
}
r = requests.post(url, json=payload)
print(r.text)
