API_URL="http://localhost:8080/Assessment%20Test%20Fomotoko/Task%201/api.php"
TOTAL_REQUESTS=10

echo "Pengujian dimulai!"

for i in $(seq 1 $TOTAL_REQUESTS); do
   curl -s -X POST "$API_URL" \
        -H "Content-Type: application/json" \
        -d "{\"product_id\": 1, \"quantity\": 1}" &
done

wait 

echo "Pengujian selesai!"