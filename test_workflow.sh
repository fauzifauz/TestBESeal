#!/bin/bash

BASE_URL="http://127.0.0.1:8000/api"

# Create valid JPG
echo "/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wAARCAABAAEDAREAAhEBAxEB/8QAQwABAQAAAAAAAAAAAAAAAAAAAAEBAQAAAAAAAAAAAAAAAAAAAAIBAQAAAAAAAAAAAAAAAAAAAAARAQAAAAAAAAAAAAAAAAAAAAD/2gAMAwEAAhEDEQA/AP/Z" | base64 -d > test.jpg


echo "1. Login as Employee"
EMP_RESPONSE=$(curl -s -X POST $BASE_URL/login -H "Content-Type: application/json" -d '{"email":"employee@example.com", "password":"password"}')
EMP_TOKEN=$(echo $EMP_RESPONSE | grep -o '"token":"[^"]*' | cut -d'"' -f4)
echo "Employee Token: $EMP_TOKEN"

echo "\n2. Login as Admin"
ADM_RESPONSE=$(curl -s -X POST $BASE_URL/login -H "Content-Type: application/json" -d '{"email":"admin@example.com", "password":"password"}')
ADM_TOKEN=$(echo $ADM_RESPONSE | grep -o '"token":"[^"]*' | cut -d'"' -f4)
echo "Admin Token: $ADM_TOKEN"

echo "\n3. Create Leave Request (Employee)"
CREATE_RES=$(curl -s -X POST $BASE_URL/leave-requests \
  -H "Authorization: Bearer $EMP_TOKEN" \
  -H "Accept: application/json" \
  -F "start_date=$(date +%Y-%m-%d)" \
  -F "end_date=$(date -d "+2 days" +%Y-%m-%d)" \
  -F "reason=Vacation" \
  -F "attachment=@test.jpg")
echo "Response: $CREATE_RES"

echo "\n4. Get Leave Requests (Admin)"
GET_RES=$(curl -s -X GET $BASE_URL/leave-requests \
  -H "Authorization: Bearer $ADM_TOKEN" \
  -H "Accept: application/json")
echo "Response: $GET_RES"

# Extract ID from response (basic parsing)
REQ_ID=$(echo $GET_RES | grep -o '"id":[0-9]*' | head -1 | cut -d':' -f2)
echo "\nRequest ID: $REQ_ID"

if [ ! -z "$REQ_ID" ]; then
    echo "\n5. Approve Leave Request (Admin)"
    APPROVE_RES=$(curl -s -X PATCH $BASE_URL/leave-requests/$REQ_ID/status \
      -H "Authorization: Bearer $ADM_TOKEN" \
      -H "Content-Type: application/json" \
      -H "Accept: application/json" \
      -d '{"status":"approved"}')
    echo "Response: $APPROVE_RES"
fi

echo "\n6. Check Employee User Quota"
USER_RES=$(curl -s -X GET $BASE_URL/user \
  -H "Authorization: Bearer $EMP_TOKEN" \
  -H "Accept: application/json")
echo "Response: $USER_RES"
