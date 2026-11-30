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
// Resolve the first protected-video lesson of a course dynamically.
$vid_lesson = function($course) {
  $topics = get_posts(array("post_type"=>"topics","post_parent"=>$course,"posts_per_page"=>-1,"fields"=>"ids","orderby"=>"menu_order"));
  if (!$topics) return 0;
  return (int) get_posts(array("post_type"=>"lesson","post_status"=>"publish","posts_per_page"=>1,"fields"=>"ids",
    "post_parent__in"=>$topics, "meta_key"=>"_bice_video_id"))[0] ?? 0;
};
$L18 = $vid_lesson(18);   // course 18 (student 5 enrolled)
$L39 = $vid_lesson(39);   // course 39 (NOT purchased by student 5)
echo "L18=" . $L18 . "\n";
echo "L39=" . $L39 . "\n";
$e = BICE_Video_Guard::playback_url($L18, 5);
parse_str(parse_url($e, PHP_URL_QUERY), $q);
echo "ENROLLED_TOKEN=" . $q["t"] . "\n";

$bad = bice_sign_token("stream", $L39, 5, 600);   // token for a course-39 lesson (not purchased)
echo "NOT_ENROLLED_TOKEN=" . $bad . "\n";

// student A token, student B cookie -> mismatch
$tokA = bice_sign_token("stream", $L18, 5, 600);
echo "TOKEN_A=$tokA\n";

// logged-in cookies
$hash = md5("http://127.0.0.1:8080");
echo "COOKIE_NAME=wordpress_logged_in_" . $hash . "\n";
echo "COOKIE_5=" . wp_generate_auth_cookie(5, time() + 3600, "logged_in") . "\n";
echo "COOKIE_3=" . wp_generate_auth_cookie(3, time() + 3600, "logged_in") . "\n";
' 2>/dev/null)
while IFS='=' read -r k v; do
  case "$k" in
    ENROLLED_TOKEN|NOT_ENROLLED_TOKEN|TOKEN_A|COOKIE_NAME|COOKIE_5|COOKIE_3|L18|L39)
      export "$k=$v"
      ;;
  esac
done <<< "$OUT"

ET="$ENROLLED_TOKEN"; NT="$NOT_ENROLLED_TOKEN"

echo "== HTTP security tests =="
# 1. Anonymous request -> 401
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/bice-stream/?lesson=$L18&t=$ET")
ck "anonymous request rejected (401)" "$CODE" "401"

# 2. Logged-in enrolled student + valid token -> 200 video bytes
CODE=$(curl -s -o /tmp/vid1.mp4 -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=$L18&t=$ET")
ck "enrolled student streams video (200)" "$CODE" "200"
SZ=$(stat -c%s /tmp/vid1.mp4 2>/dev/null || echo 0)
if [ "$SZ" -gt 5000 ]; then PASS=$((PASS+1)); echo "  [PASS] video bytes delivered ($SZ bytes)"; else FAIL=$((FAIL+1)); echo "  [FAIL] video too small ($SZ)"; fi
head -c 12 /tmp/vid1.mp4 | od -c | tr -d "      " | grep -q "ftyp" && { PASS=$((PASS+1)); echo "  [PASS] content is real MP4"; } || { FAIL=$((FAIL+1)); echo "  [FAIL] not MP4"; }

# 3. Range request -> 206 partial content
CODE=$(curl -s -o /tmp/part.mp4 -w "%{http_code}" -H "Range: bytes=0-1023" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=$L18&t=$ET")
ck "Range request returns 206" "$CODE" "206"
PSZ=$(stat -c%s /tmp/part.mp4 2>/dev/null || echo 0)
[ "$PSZ" = "1024" ] && { PASS=$((PASS+1)); echo "  [PASS] partial size correct (1024)"; } || { FAIL=$((FAIL+1)); echo "  [FAIL] partial size $PSZ"; }

# 4. Tampered token -> 403 (append an extra char: guaranteed different bytes;
# replacing the last char is unsafe because base64 padding bits can absorb it)
TAMPERED="${ET}X"
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=$L18&t=$TAMPERED")
ck "tampered token rejected (403)" "$CODE" "403"

# 5. Token from student A + cookie of student 3 (not enrolled) -> 403 not enrolled
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_3" "$BASE/bice-stream/?lesson=$L18&t=$ET")
ck "non-enrolled user rejected (403)" "$CODE" "403"

# 6. Not-enrolled lesson token (course 39 lesson with cookie 5) -> lesson belongs to course 39; student 5 enrolled in 39? no -> 403
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$BASE/bice-stream/?lesson=$L39&t=$NT")
ck "token for non-purchased course rejected (403)" "$CODE" "403"

# 7. Direct secure file access (no server path leak) -> wp-json bypass attempt is impossible; check the file is not guessable via uploads
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/wp-content/bice-secure-media/videos/v1.mp4")
ck "direct file access blocked (403/404)" "$CODE" "403"

# 8. Resource endpoint: anonymous -> 401
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/bice-download/?id=r1&t=abc")
ck "resource endpoint anonymous rejected (401)" "$CODE" "401"

# 8b. Resource endpoint: enrolled student + valid signed token -> 200 PDF
RRES=$($W eval '
$l = get_posts(array("post_type"=>"lesson","post_status"=>"publish","posts_per_page"=>1,"fields"=>"ids",
  "meta_query"=>array(array("key"=>"_bice_resources","value"=>"\"r1\"","compare"=>"LIKE"))));
echo $l[0] ?? 0;' 2>/dev/null | tail -1)
RTOK=$($W eval "echo BICE_Resource_Guard::download_url($RRES, 'r1', 5);" 2>/dev/null | grep -o 'https\?://\S*')
CODE=$(curl -s -o /tmp/res1.pdf -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "$RTOK")
ck "enrolled student downloads resource (200)" "$CODE" "200"
head -c 5 /tmp/res1.pdf 2>/dev/null | grep -q "%PDF" && { PASS=$((PASS+1)); echo "  [PASS] resource is a real PDF"; } || { FAIL=$((FAIL+1)); echo "  [FAIL] resource not a PDF"; }
# 8c. Token minted for r2 must be rejected when used on r1 -> 403
RRES2=$($W eval '
$l = get_posts(array("post_type"=>"lesson","post_status"=>"publish","posts_per_page"=>1,"fields"=>"ids",
  "meta_query"=>array(array("key"=>"_bice_resources","value"=>"\"r2\"","compare"=>"LIKE"))));
echo $l[0] ?? 0;' 2>/dev/null | tail -1)
RTOK2=$($W eval "echo BICE_Resource_Guard::download_url($RRES2, 'r2', 5);" 2>/dev/null | grep -o 'https\?://\S*')
CODE=$(curl -s -o /dev/null -w "%{http_code}" -b "$COOKIE_NAME=$COOKIE_5" "${RTOK2/\&id=r2/\&id=r1}")
ck "token for resource r2 rejected on r1 (403)" "$CODE" "403"

# 9. Auth REST login endpoint: garbage token -> rejected (4xx)
CODE=$(curl -s -o /dev/null -w "%{http_code}" -X POST -H "Content-Type: application/json" -d '{"id_token":"garbage.token.value"}' "$BASE/wp-json/bice-auth/v1/token")
ck "auth login with garbage token rejected" "$CODE" "403"

# 10. Users REST hidden from anonymous (404 keeps the route invisible)
CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/wp-json/wp/v2/users")
ck "user enumeration blocked (404)" "$CODE" "404"

echo ""
echo "RESULT: $PASS passed, $FAIL failed"
[ $FAIL -eq 0 ]
