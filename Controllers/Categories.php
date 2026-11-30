<?php    
	// determine language from cookie (whitelisted) at file scope so other includes can use it
	$site_lang = 'en';
	if (isset($_COOKIE['site_lang'])) {
		$allowed_langs = ['en', 'bn'];
		if (in_array($_COOKIE['site_lang'], $allowed_langs)) {
			$site_lang = $_COOKIE['site_lang'];
		}
	}

	$c_apiUrl = $API_URL.'/api/categories?limit=1000';
	function fetch_Categories($url) {
		global $site_lang;
		// Prefer cURL
		if (function_exists('curl_init')) {
			$ch = curl_init($url);

			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_TIMEOUT        => 15, // safer
				CURLOPT_CONNECTTIMEOUT => 10,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYPEER => true, // IMPORTANT
				CURLOPT_HTTPHEADER     => [
					'x-lang: ' . $site_lang,
					'Accept: application/json'
				],
			]);

			$resp = curl_exec($ch);

			if ($resp === false) {
				$error = curl_error($ch);
				curl_close($ch);
				error_log('cURL Error: ' . $error);
				return false;
			}

			$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);

			if ($code >= 200 && $code < 300) {
				return $resp;
			}

			error_log("API HTTP Error: {$code}");
			return false;
		}

		// Fallback: file_get_contents
		if (ini_get('allow_url_fopen')) {
			$context = stream_context_create([
				'http' => [
					'method'  => 'GET',
					'timeout' => 15,
					'header'  => "x-lang: $site_lang\r\nAccept: application/json\r\n"
				]
			]);

			$resp = @file_get_contents($url, false, $context);

			if ($resp === false) {
				error_log('file_get_contents failed');
				return false;
			}
			return $resp;
		}
		return false;
	}
	function fetch_Categories_with_retry($url, $maxRetries = 2)
	{
		$attempt = 0;

		while ($attempt <= $maxRetries) {
			$response = fetch_Categories($url);

			if ($response !== false) {
				return $response; // success
			}

			$attempt++;
			sleep(1); // small delay before retry (important)
		}

		return false;
	}
	$res = fetch_Categories_with_retry($c_apiUrl, 2);
	if ($res === false) {
		header("Location: ./error");
		exit;
	}
	$data = json_decode($res, true);
	$items = $data["data"]['items'];
	$product_category = [];
	$humanitarian_category = [];

	foreach ($items as $item) {
		if ($item['type'] === 'product') {
			$product_category[] = $item;
		} elseif ($item['type'] === 'humanitarian') {
			$humanitarian_category[] = $item;
		}
	}
    // $per_page = 2;
    // $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    // $total_centers = isset($centers) ? count($centers) : 0;
    // $total_pages = $total_centers ? ceil($total_centers / $per_page) : 1;
    // // $offset = ($page - 1) * $per_page;
    // $humanitarians = $total_centers ? array_slice($centers, $offset, $per_page) : [];
?>