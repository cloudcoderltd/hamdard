<?php
	// determine language from cookie (whitelisted) at file scope so other includes can use it
	$site_lang = 'en';
	if (isset($_COOKIE['site_lang'])) {
		$allowed_langs = ['en', 'bn'];
		if (in_array($_COOKIE['site_lang'], $allowed_langs)) {
			$site_lang = $_COOKIE['site_lang'];
		}
	}

    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $per_page = 12;
	$tags_filter=isset($_GET['tag']) ? '&tags='.$_GET['tag'] : '';
	$cate_id = isset($_GET['id']) ? 'id='.$_GET['id'].'&' : '';
	$category_filter=isset($_GET['id']) ? '&category='.$_GET['id'] : '';
	$search_text = $_GET['search'] ? $_GET['search'] : '';
	$search_filter = $search_text ? '&title='. urlencode($search_text) : '';
	$apiUrl = $API_URL.'/api/publications/all-info?status=active&page='.$page."&limit=".$per_page.$category_filter.$tags_filter.$search_filter;
	function fetch_publications($url) {
		global $site_lang;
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

	function fetch_publications_with_retry($url, $maxRetries = 2){
		$attempt = 0;
		while ($attempt <= $maxRetries) {
			$response = fetch_publications($url);
			if ($response !== false) {
				return $response; // success
			}
			$attempt++;
			sleep(1); // small delay before retry (important)
		}
		return false;
	}

	$raw = fetch_publications_with_retry($apiUrl, 2);
	if ($raw === false) {
		header("Location: ./error");
		exit;
	}
	$data = json_decode($raw, true);
	$centers = $data["data"]['items'];
    $total_centers = isset($data['data']['total']) ? $data['data']['total'] : 0;
    $total_pages = isset($data['data']['pages']) ? $data['data']['pages'] : 0;
    $publications = $total_centers ? $centers : [];
	$pub_categoryCounts = $data["data"]['categoryCounts']	??	[];
	$pub_latestPublications =$data["data"]['latestPublications']	??	[];
	$pub_uniqueTags =$data["data"]['uniqueTags']	??	[];
	$searchPublications = $data["data"]['searchPublications'] ?? [];
?>