<?
ini_set('session.cache_expire',86400);
ini_set('session.gc_maxlifetime',86400);
ini_set('session.use_trans_sid', 0);
ini_set('url_rewriter.tags','');
ini_set("session.gc_probability", 1);
ini_set("session.gc_divisor", 100);

session_cache_limiter('nocache, must_revalidate');
session_set_cookie_params(0, "/");
session_start();
/**
 * 현재 페이지의 URL에서 특정 파라메터가 변경된 URL을 리턴한다.
 * 문자열이 파라메터를 포함하지 않는다면 뒤에 파라메터가 추가된다.
 *
 * @param string $keyName 변경할 키 이름
 * @param string $newValue 변경할 값
 * @param boolean $httpsFlag true이면 URL의 https, http를 체크해서 반환한다.
 *    false이면 http를 반환한다.
 *
 * @return 특정 파라메터가 변경된 URL
 */
function replaceUrlParam($keyName, $newValue, $httpsFlag)
{
	if ($httpsFlag) {
		$url = (isset($_SERVER['HTTPS']) ? "https" : "http") .
			"://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	} else {
		$url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	}

	$pattern     = "/{$keyName}=[^&]+(.*)/";
	$replacement = "{$keyName}={$newValue}";

	if (preg_match($pattern, $url, $matches)) {
		$newUrl = preg_replace($pattern, $replacement, $url);
	} else {
		$sep = count($_GET) == 0 ? "?" : "&";
		$newUrl = $url . "{$sep}{$replacement}";
	}
	return $newUrl;
}

if (!$_SESSION['dark_mode']) {
	$_SESSION['dark_mode'] = 'w';
}
if ($_GET['dark_mode'] == 'd') {
	$_SESSION['dark_mode'] = 'd';
} else if ($_GET['dark_mode'] == 'w') {
	$_SESSION['dark_mode'] = 'w';
}
