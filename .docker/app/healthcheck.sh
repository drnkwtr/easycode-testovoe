#!/bin/sh
set -u

response=$(REQUEST_METHOD=GET \
    SCRIPT_NAME=/up \
    SCRIPT_FILENAME=/app/public/index.php \
    REQUEST_URI=/up \
    QUERY_STRING= \
    SERVER_PROTOCOL=HTTP/1.1 \
    cgi-fcgi -bind -connect 127.0.0.1:9000 2>/dev/null) || exit 1

[ -n "$response" ] || exit 1
printf '%s' "$response" | grep -qiE '^Status:[[:space:]]*[45]' && exit 1
exit 0
