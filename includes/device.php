<?php
// Decides which layout to serve: "mobile" or "desktop".
// 1) cookie rr_view (set by the small script in screen-switch.php from the real screen width)
// 2) otherwise the browser's user-agent
function rr_is_mobile() {
    if (isset($_COOKIE['rr_view'])) {
        return $_COOKIE['rr_view'] === 'mobile';
    }
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    return (bool) preg_match('/Mobi|Android|iPhone|iPod|Windows Phone/i', $ua);
}
