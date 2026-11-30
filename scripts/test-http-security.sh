#!/bin/bash
# HTTP-layer security tests for the protected streaming endpoint.
set -u
BASE=http://127.0.0.1:8080
PHP=/home/z/my-project/runtime/php-bulk/bin/php
W="$PHP /home/z/my-project/runtime/wp-cli.phar --path=/home/z/my-project/wp-local"
PASS=0; FAIL=0
ck() { if [ "$2" = "$3" ]; then PASS=$((PASS+1)); echo "  [PASS] $1"; else FAIL=$((FAIL+1)); echo "  [FAIL] $1 (got $2, want $3)"; fi; }

# Mint tokens + cookies for tests via wp-cli (site secret is stable).
OUT=$($W eval '
// Ensure student 5 is enrolled in course 18 (idempotent) for the stream test.
$en = Tutor\Models\EnrollmentModel::do_enroll(18, 0, 5);
$e = BICE_Video_Guard::playback_url(20, 5);          // student 5 = enrolled (course 18)
parse_str(parse_url($e, PHP_URL_QUERY), $q);
echo "ENROLLED_TOKEN=" . $q["t"] . "\n";

$bad = bice_sign_token("stream", 44, 5, 600);   // crafted token for lesson 44 (course 39 - not purchased)
echo "NOT_ENROLLED_TOKEN=" . $bad . "\n";

// student A token, student B cookie -> mismatch
$tokA = bice_sign_token("stream", 20, 5, 600);
echo "TOKEN_A=$tokA\n";

// logged-in cookies
$hash = md5("http://127.0.0.1:8080");
echo "COOKIE_NAME=wordpress_logged_in_" . $hash . "\n";
echo "COOKIE_5=" . wp_generate_auth_cookie(5, time() + 3600, "logged_in") . "\n";
echo "COOKIE_3=" . wp_generate_auth_cookie(3, time() + 3600, "logged_in") . "\n";
' 2>/dev/null)
while IFS='=' read -r k v; do
  case "$k" in
    ENROLLED_TOKEN|NOT_ENROLLED_TOKEN|TOKEN_A|COOKIE_NAME|COOKIE_5|COOKIE_3)
      export "$k=$v"
      ;;
  esac
done <<< "$OUT"

ET="$ENROLLED_TOKEN"; NT="$NOT_ENROLLED_TOKEN"

echo "== HTTP security tests =="
# 1. Anonymous request -> 401
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/bice-stream/?lesson=20&t=$ET")
ck "anonymous request rejected (401)" "$CODE" "401"

# 2. Logged-in enrolled student + valid token -> 200 video bytes
CODE=$(curl -s -o /tmp/vid1.mp4 -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=20&t=$ET")
ck "enrolled student streams video (200)" "$CODE" "200"
SZ=$(stat -c%s /tmp/vid1.mp4 2>/dev/null || echo 0)
if [ "$SZ" -gt 5000 ]; then PASS=$((PASS+1)); echo "  [PASS] video bytes delivered ($SZ bytes)"; else FAIL=$((FAIL+1)); echo "  [FAIL] video too small ($SZ)"; fi
head -c 12 /tmp/vid1.mp4 | od -c | tr -d " 	" | grep -q "ftyp" && { PASS=$((PASS+1)); echo "  [PASS] content is real MP4"; } || { FAIL=$((FAIL+1)); echo "  [FAIL] not MP4"; }

# 3. Range request -> 206 partial content
CODE=$(curl -s -o /tmp/part.mp4 -w "%{http_code}" -H "Range: bytes=0-1023" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=20&t=$ET")
ck "Range request returns 206" "$CODE" "206"
PSZ=$(stat -c%s /tmp/part.mp4 2>/dev/null || echo 0)
[ "$PSZ" = "1024" ] && { PASS=$((PASS+1)); echo "  [PASS] partial size correct (1024)"; } || { FAIL=$((FAIL+1)); echo "  [FAIL] partial size $PSZ"; }

# 4. Tampered token -> 403
TAMPERED="${ET%?}X"
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=20&t=$TAMPERED")
ck "tampered token rejected (403)" "$CODE" "403"

# 5. Token from student A + cookie of student 3 (not enrolled) -> 403 not enrolled
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_3" "$BASE/bice-stream/?lesson=20&t=$ET")
ck "non-enrolled user rejected (403)" "$CODE" "403"

# 6. Not-enrolled lesson token (course 39 lesson with cookie 5) -> lesson belongs to course 39; student 5 enrolled in 39? no -> 403
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=44&t=$NT")
ck "token for non-purchased course rejected (403)" "$CODE" "403"

# 7. Direct secure file access (no server path leak) -> wp-json bypass attempt is impossible; check the file is not guessable via uploads
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/wp-content/bice-secure-media/videos/v1.mp4")
ck "direct file access blocked (403/404)" "$CODE" "403"

# 8. Resource endpoint: anonymous -> 401
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/bice-download/?id=r1&t=abc")
ck "resource endpoint anonymous rejected (401)" "$CODE" "401"

# 9. Auth REST login endpoint: garbage token -> 401/400
CODE=$(curl -s -o /dev/null -w "%{http_code}" -X POST -H "Content-Type: application/json" -d '{"id_token":"garbage.token.value"}' "$BASE/wp-json/bice/v1/auth/login")
ck "auth login with garbage token rejected" "$CODE" "401"

# 10. Users REST hidden from anonymous (404 keeps the route invisible)
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/wp-json/wp/v2/users")
ck "user enumeration blocked (404)" "$CODE" "404"

echo ""
echo "RESULT: $PASS passed, $FAIL failed"
[ $FAIL -eq 0 ]
