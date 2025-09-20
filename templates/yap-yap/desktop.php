<?php
defined('_ASTEXE_') or die('No access');


set_time_limit(60); 
ini_set('max_execution_time', 60);


header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// include_once($_SERVER['DOCUMENT_ROOT'].'templates/yap-yap/simpleCachedCurl.inc.php');
include_once('templates/yap-yap/simpleCachedCurl.inc.php');
$cache_dir = $_SERVER["DOCUMENT_ROOT"].'/cache';

if(isset($_SERVER["DOCUMENT_ROOT"]) && !file_exists($cache_dir)) {
	@mkdir($cache_dir, 0755);
}

require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/dp_category_record.php");


$DP_Config = new DP_Config();


try {
    $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
    $db_link->query("SET NAMES utf8;");
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}


function make_ucats_request($url, $timeout = 45) {
    $curlopt=array(
        CURLOPT_RETURNTRANSFER=>1,
        CURLOPT_SSL_VERIFYHOST=>0,
        CURLOPT_SSL_VERIFYPEER=>0,
        CURLOPT_FOLLOWLOCATION=>1,
        CURLOPT_CONNECTTIMEOUT=>5,
        CURLOPT_TIMEOUT=>30,
        CURLOPT_USERAGENT=>'Mozilla/5.0 (compatible; DocPart UCats Client/1.0)',
        CURLOPT_MAXREDIRS=>5,
    );
    $response = simpleCachedCurl($url, 1800, $curlopt);

    // Проверяем, что simpleCachedCurl вернул массив
    if (is_array($response)) {
        $http_code = $response['http_code'];
        if ($response['errno']) {
            $error = 'CURL Error: ' . $response['error'];
            throw new Exception($error);
        }
        
        if ($http_code !== 200) {
            throw new Exception('HTTP Error: ' . $http_code);
        }
        
        return $response['content'];
    } else {
        // Fallback к обычному curl если simpleCachedCurl недоступен
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; DocPart UCats Client/1.0)');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = 'CURL Error: ' . curl_error($ch);
            curl_close($ch);
            throw new Exception($error);
        }
        
        curl_close($ch);
        
        if ($http_code !== 200) {
            throw new Exception('HTTP Error: ' . $http_code);
        }
        
        return $response;
    }
}

function make_ucats_post_request($url, $post_data, $timeout = 45) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; DocPart UCats Client/1.0)');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $effective_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    
    if (curl_errno($ch)) {
        $error = 'CURL Error: ' . curl_error($ch) . ' (URL: ' . $effective_url . ')';
        curl_close($ch);
        throw new Exception($error);
    }
    
    curl_close($ch);
    
    if ($http_code !== 200) {
        $debug_response = strlen($response) > 500 ? substr($response, 0, 500) . '...' : $response;
        throw new Exception('HTTP Error ' . $http_code . ' for URL: ' . $effective_url . '. Response: ' . $debug_response);
    }
    
    return $response;
}


function get_ucats_product_direct($ucats_url, $login, $password, $endpoint, $product_id, $group = null) {
    $url = $ucats_url . "ucats/{$endpoint}/get_product.php?login=" . urlencode($login) . "&password=" . urlencode($password) . "&product_id=" . (int)$product_id;
    if (!empty($group)) {
        $url .= "&group=" . urlencode($group);
    }
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HEADER, 0);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 30);
    
    $result = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    
    if ($result === false || $http_code !== 200) {
        throw new Exception('UCats API error: HTTP ' . $http_code);
    }
    
    $data = json_decode($result, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('UCats API JSON parse error: ' . json_last_error_msg());
    }
    
    return $data;
}

function get_single_group_products($ucats_url, $login, $password, $endpoint, $group = null) {
    
    if (empty($ucats_url) || empty($login) || empty($password) || empty($endpoint)) {
        throw new Exception('Отсутствуют обязательные параметры для UCats API');
    }
    
    try {
        
        $ucats_url = rtrim($ucats_url, '/');
        
        
        
        $fields_url = $ucats_url . '/ucats/' . $endpoint . '/get_group_fields.php?login=' . urlencode($login) . '&password=' . urlencode($password);
        if (!empty($group)) {
            $fields_url .= '&group=' . urlencode($group);
        }
        
        $fields_response = make_ucats_request($fields_url);
        $fields_data = json_decode($fields_response, true);
        
        
        $products_query = [];
        if (!empty($group)) {
            $products_query['group'] = $group;
        }
        $products_query['fields'] = [];
        
        if (isset($fields_data['fields']) && is_array($fields_data['fields'])) {
            foreach ($fields_data['fields'] as $field) {
                if (isset($field['name']) && isset($field['values']) && is_array($field['values'])) {
                    $products_query['fields'][] = [
                        'field' => $field['name'],
                        'values' => $field['values'] 
                    ];
                }
            }
        }
        
        $url = $ucats_url . '/ucats/' . $endpoint . '/get_products.php';
        $post_data = 'login=' . urlencode($login) . '&password=' . urlencode($password) . '&products_query=' . urlencode(json_encode($products_query));
        $response = make_ucats_post_request($url, $post_data);
        
        
        if (empty($response)) {
            throw new Exception('UCats API вернул пустой ответ. URL: ' . $url . ', POST data: ' . substr($post_data, 0, 200));
        }
        
        
        $data = json_decode($response, true);
        
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $debug_info = [
                'url' => $url,
                'post_data' => substr($post_data, 0, 200),
                'response_length' => strlen($response),
                'response_start' => substr($response, 0, 300),
                'json_error' => json_last_error_msg()
            ];
            throw new Exception('Ошибка парсинга JSON от UCats: ' . json_last_error_msg() . '. Debug info: ' . json_encode($debug_info));
        }
        

        
        
        if (isset($data['products']) && is_array($data['products'])) {
            return $data['products'];
        }
        
        if (!is_array($data)) {
            throw new Exception('UCats API вернул не массив: ' . gettype($data));
        }
        
        return $data;
        
    } catch (Exception $e) {
        throw new Exception('Ошибка получения товаров UCats: ' . $e->getMessage());
    }
}


if (isset($_GET['action']) && $_GET['action'] === 'search_article_prices') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        $article = $_GET['article'] ?? '';
        $manufacturer = $_GET['manufacturer'] ?? '';
        
        
        if (empty($article)) {
            throw new Exception('Не указан артикул товара (article)');
        }
        
        
        $cleaned_article = preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]/u", "", $article);
        
        if (empty($cleaned_article)) {
            throw new Exception('Артикул содержит только недопустимые символы');
        }
        
        
        if (file_exists($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php")) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        }
        if (file_exists($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php")) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
        }
        
        
        $customer_offices = [];
        try {
            if (isset($DP_User) && function_exists('get_customer_offices')) {
                $customer_offices = get_customer_offices($DP_User, $DP_Config);
            }
            if (empty($customer_offices)) {
                $customer_offices = [1]; 
            }
        } catch (Exception $e) {
            $customer_offices = [1]; 
        }
        
        
        function search_article_prices_from_contractors($article, $manufacturer, $customer_offices, $db_link, $DP_Config) {
            $results = [];
            
            
            $query_data = [
                'article' => $article,
                'searsch_str' => $article,
                'manufacturers' => [],
                'analogs' => [],
                'office_storage_bunches' => []
            ];
            
            
            if (!empty($manufacturer)) {
                $query_data['manufacturers'][] = [
                    'manufacturer' => ucfirst(strtolower($manufacturer)), 
                    'manufacturer_id' => 32420923,
                    'manufacturer_show' => strtoupper($manufacturer), 
                    'name' => 'К-кт колпаков декоративных для ' . ucfirst(strtolower($manufacturer)) . ' TransitTourneo Connect 2014>',
                    'storage_id' => '6',
                    'office_id' => '1',
                    'synonyms_single_query' => true,
                    'params' => null,
                    'valid' => true
                ];
            }
            
            $office_id = $customer_offices[0] ?? 1;
            
            
            $post_fields = [
                'geo_id' => 3,
                'async' => 1,
                'tech_key' => $DP_Config->tech_key ?? 'qGbnTZBo4AMxLlu7KEg3ej25up0elPbEtEUm1Hmyj3ocD7vOj1TPME9RlOcr1SFTCB4eqdcgrL8',
                'user_id' => 0,
                'group_id' => 2,
                'office_id' => $office_id,
                'storage_id' => 6, 
                'query' => json_encode($query_data),
                'flag_first' => 'true'
            ];
            
            
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
            $url = $protocol . $host . '/content/shop/docpart/ajax_getProductsOfBunch.php';
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_fields));
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Mobile Safari/537.36');
            
            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($curl);
            curl_close($curl);
            
            if ($http_code === 200 && !empty($response)) {
                $result = json_decode($response, true);
                
                if (isset($result['result']) && $result['result'] == 1 && !empty($result['Products'])) {
                    foreach ($result['Products'] as $product) {
                        $product_article = $product['article'] ?? '';
                        $product_exist = (int)($product['exist'] ?? 0);
                        $product_price = (float)($product['price'] ?? 0);
                        
                        
                        
                        
                        $is_exact_match = ($product_article === $article);
                        $is_in_stock = ($product_exist > 0);
                        
                        
                        $final_price = ($is_exact_match && $is_in_stock && $product_price > 0) ? $product_price : 0;
                        
                        
                        $results[] = [
                            'storage_id' => 6,
                            'storage_name' => 'Основная точка обслуживания',
                            'office_id' => $office_id,
                            'article' => $product_article,
                            'manufacturer' => $product['manufacturer'] ?? $manufacturer,
                            'name' => $product['name'] ?? '',
                            'price' => $final_price,
                            'exist' => $product_exist,
                            'time_to_exe' => (int)($product['time_to_exe'] ?? 0),
                            'storage' => $product['storage'] ?? '',
                            'probability' => (int)($product['probability'] ?? 0),
                            'min_order' => (int)($product['min_order'] ?? 1),
                            'currency' => 'RUB',
                            'is_exact_match' => $is_exact_match,
                            'original_price' => $product_price 
                        ];
                    }
                }
            }
            
            return $results;
        }
        
        
        $price_offers = search_article_prices_from_contractors($cleaned_article, $manufacturer, $customer_offices, $db_link, $DP_Config);
        
        
        
        $best_price = null;
        $best_offer = null;
        
        
        $valid_offers = array_filter($price_offers, function($offer) {
            return $offer['price'] > 0;
        });
        
        
        foreach ($valid_offers as $offer) {
            if ($best_price === null || $offer['price'] < $best_price) {
                $best_price = $offer['price'];
                $best_offer = $offer;
            }
        }
        
        
        $stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
        $stmt->bindValue(':iso_code', $DP_Config->shop_currency);
        $stmt->execute();
        $currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
        $currency_sign = $currency_record["sign"] ?? 'руб.';
        
        
        $debug_info = [];
        if (isset($_GET['debug']) && $_GET['debug'] === '1') {
            
            $storages_count_query = $db_link->prepare('SELECT COUNT(*) as count FROM `shop_storages` WHERE `active` = 1');
            $storages_count_query->execute();
            $storages_count = $storages_count_query->fetch(PDO::FETCH_ASSOC)['count'];
            
            $debug_info = [
                'active_storages_count' => $storages_count,
                'customer_offices' => $customer_offices,
                'query_data' => [
                    'article' => $cleaned_article,
                    'searsch_str' => $cleaned_article,
                    'manufacturers' => !empty($manufacturer) ? [[
                        'manufacturer' => $manufacturer,
                        'manufacturer_show' => strtoupper($manufacturer)
                    ]] : [],
                ]
            ];
        }
        
        
        $response = [
            'success' => true,
            'article' => $article,
            'cleaned_article' => $cleaned_article,
            'manufacturer' => $manufacturer,
            'total_offers' => count($price_offers),
            'best_price' => $best_offer ? [
                'price' => $best_offer['price'],
                'price_formatted' => number_format($best_offer['price'], 2, '.', ' ') . ' ' . $currency_sign,
                'storage_name' => $best_offer['storage_name'],
                'exist' => $best_offer['exist'],
                'time_to_exe' => $best_offer['time_to_exe'],
                'manufacturer' => $best_offer['manufacturer'],
                'name' => $best_offer['name']
            ] : null,
            'price_offers' => array_map(function($offer) use ($currency_sign) {
                $result = [
                    'storage_id' => $offer['storage_id'],
                    'storage_name' => $offer['storage_name'],
                    'article' => $offer['article'],
                    'manufacturer' => $offer['manufacturer'],
                    'name' => $offer['name'],
                    'price' => $offer['price'],
                    'price_formatted' => $offer['price'] > 0 ? number_format($offer['price'], 2, '.', ' ') . ' ' . $currency_sign : 'Цена скрыта',
                    'exist' => $offer['exist'],
                    'time_to_exe' => $offer['time_to_exe'],
                    'storage' => $offer['storage'],
                    'probability' => $offer['probability'],
                    'min_order' => $offer['min_order']
                ];
                
                
                if (isset($offer['is_exact_match'])) {
                    $result['is_exact_match'] = $offer['is_exact_match'];
                }
                if (isset($offer['original_price'])) {
                    $result['original_price'] = $offer['original_price'];
                }
                
                return $result;
            }, $price_offers)
        ];
        
        
        if (!empty($debug_info)) {
            $response['debug'] = $debug_info;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Ошибка сервера: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_ucats_product') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        $ucats_product_id = $_GET['id'] ?? '';
        $catalog_type = $_GET['catalog_type'] ?? '';
        $group = $_GET['group'] ?? '';
        
        
        if (empty($ucats_product_id)) {
            throw new Exception('Не указан ID товара UCats (id)');
        }
        if (empty($catalog_type)) {
            throw new Exception('Не указан тип каталога (catalog_type)');
        }
        
        
        $catalog_type_aliases = [
            'bolty' => 'bolty_gayki_prostavki'
        ];
        
        if (isset($catalog_type_aliases[$catalog_type])) {
            $catalog_type = $catalog_type_aliases[$catalog_type];
        }
        
        
        if ($catalog_type === 'to') {
            
            if (preg_match('/^ucats_to_(\d+)_(\d+)_(\d+)_(\d+)$/', $ucats_product_id, $matches)) {
                $to_mark_id = (int)$matches[1];
                $to_model_id = (int)$matches[2];
                $to_type_id = (int)$matches[3];
                $to_product_id = (int)$matches[4];
                
                
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_parts.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&type_id=" . urlencode($to_type_id));
                curl_setopt($curl, CURLOPT_HEADER, 0);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                
                $curl_result = curl_exec($curl);
                $curl_error = curl_error($curl);
                curl_close($curl);
                
                if ($curl_error) {
                    throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
                }
                
                $result = json_decode($curl_result, true);
                
                if (!$result || $result["status"] !== "ok") {
                    throw new Exception('Ошибка получения товаров из каталога ТО');
                }
                
                $raw_products = $result["list"] ?? [];
                
                
                $found_product = null;
                foreach ($raw_products as $index => $product) {
                    if (($product['id'] ?? $index) == $to_product_id) {
                        $found_product = $product;
                        break;
                    }
                }
                
                if (!$found_product) {
                    throw new Exception('Товар UCats с ID ' . $ucats_product_id . ' не найден в каталоге ' . $catalog_type);
                }
                
                
                $image_path = '/content/files/images/catalog_photos/catalog_to.png'; 
                if (!empty($found_product['img'])) {
                    $image_path = $found_product['img'];
                }
                
                
                $article = $found_product['search'] ?? $found_product['article'] ?? '';
                $manufacturer = $found_product['manufacturer'] ?? '';
                
                
                if (isset($_GET['debug']) || isset($_POST['debug'])) {
                    error_log('TO Product Debug: ' . json_encode($found_product));
                }
                
                
                $price_offers = [[
                    'price' => 0,
                    'price_formatted' => 'Цена по запросу',
                    'exist' => 0,
                    'time_to_exe' => 0
                ]];
                
                if (!empty($article) && !empty($manufacturer)) {
                    try {
                        
                        $customer_offices = [];
                        
                        
                        if (isset($_SESSION['user_id'])) {
                            $user_id = (int)$_SESSION['user_id'];
                            $db_link = $DP_Config->dbLink;
                            
                            $offices_query = $db_link->prepare('SELECT office_id FROM shop_offices_users WHERE user_id = ?;');
                            $offices_query->execute([$user_id]);
                            while ($office = $offices_query->fetch()) {
                                $customer_offices[] = (int)$office['office_id'];
                            }
                        }
                        
                        
                        if (empty($customer_offices)) {
                            $customer_offices = [1]; 
                        }
                        
                        
                        $docpart_price_info = get_ucats_product_price_from_docpart_system($manufacturer, $article, $customer_offices);
                        
                        if ($docpart_price_info['price'] > 0) {
                            $price_offers = [[
                                'price' => $docpart_price_info['price'],
                                'price_formatted' => number_format($docpart_price_info['price'], 0, '.', ' ') . ' ₽',
                                'exist' => $docpart_price_info['exist'],
                                'time_to_exe' => $docpart_price_info['time_to_exe'],
                                'office_id' => $docpart_price_info['office_id'],
                                'storage_id' => $docpart_price_info['storage_id'],
                                'storage_record_id' => $docpart_price_info['storage_record_id']
                            ]];
                        }
                    } catch (Exception $e) {
                        
                    }
                }
                
                
                $product_data = [
                    'id' => $ucats_product_id,
                    'name' => $found_product['descr'] ?? $found_product['name'] ?? 'Товар ТО',
                    'alias' => $ucats_product_id,
                    'url' => '/shop/katalogi-ucats/to/' . $to_mark_id . '/' . $to_model_id . '/' . $to_type_id . '/' . $ucats_product_id,
                    'description' => $found_product['comment'] ?? $found_product['description'] ?? '',
                    'article' => $article,
                    'manufacturer' => $manufacturer,
                    'catalog_type' => 'to',
                    'category' => [
                        'id' => 'ucats_to',
                        'name' => 'Каталог ТО',
                        'url' => '/shop/katalogi-ucats/to'
                    ],
                    'images' => [[
                        'id' => 1,
                        'url' => $image_path,
                        'filename' => basename($image_path)
                    ]],
                    'properties' => [],
                    'price_offers' => $price_offers,
                    'published' => true,
                    'source' => 'ucats_to',
                    'to_mark_id' => $to_mark_id,
                    'to_model_id' => $to_model_id,
                    'to_type_id' => $to_type_id
                ];
                
                
                foreach ($found_product as $key => $value) {
                    if (!in_array($key, ['id', 'name', 'descr', 'description', 'comment', 'article', 'search', 'manufacturer', 'img'])) {
                        $product_data['properties'][] = [
                            'name' => $key,
                            'value' => $value
                        ];
                    }
                }
                
                
                echo json_encode([
                    'success' => true,
                    'product' => $product_data
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                exit();
            } else {
                throw new Exception('Неверный формат ID товара ТО: ' . $ucats_product_id . '. Ожидаемый формат: ucats_to_mark_model_type_product_id');
            }
        }
        
        
        
        
        
        $product_index = null;
        
        
        if (preg_match('/^ucats_' . preg_quote($catalog_type, '/') . '_(\d+)$/', $ucats_product_id, $matches)) {
            $ucats_real_id = $matches[1]; 
        }
        
        elseif (preg_match('/^ucats_' . preg_quote($catalog_type, '/') . '_(.+)_(\d+)$/', $ucats_product_id, $matches)) {
            $ucats_real_id = $matches[2]; 
            
            if (empty($group)) {
                $group = $matches[1];
            }
        }
        
        if (!isset($ucats_real_id)) {
            throw new Exception('Неверный формат ID товара UCats: ' . $ucats_product_id . '. Ожидаемые форматы: ucats_' . $catalog_type . '_ucats_id или ucats_' . $catalog_type . '_group_ucats_id');
        }
        
        
        $ucats_product_data = null;
        $found_by_search = false;
        
        
        if (!empty($group)) {
            try {
                $product_response = get_ucats_product_direct($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, $catalog_type, $ucats_real_id, $group);
                if (!empty($product_response) && $product_response['status'] === 'ok' && !empty($product_response['product'])) {
                    $ucats_product_data = $product_response['product'];
                }
            } catch (Exception $e) {
                
            }
        }
        
        
        if (empty($ucats_product_data) && in_array($catalog_type, ['shiny', 'disky', 'bolty_gayki_prostavki', 'oil'])) {
            $groups_to_try = [];
            if ($catalog_type === 'shiny') {
                $groups_to_try = ['shiny_letnie', 'shiny_zimnie', 'shiny_vsesezonnye', 'shiny_mototsikletnie'];
            } elseif ($catalog_type === 'disky') {
                $groups_to_try = ['disky_litye', 'disky_shtampovannye'];
            } elseif ($catalog_type === 'bolty_gayki_prostavki') {
                $groups_to_try = ['gayki', 'bolty', 'prostavki'];
            }
            
            foreach ($groups_to_try as $try_group) {
                try {
                    $product_response = get_ucats_product_direct($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, $catalog_type, $ucats_real_id, $try_group);
                    if (!empty($product_response) && $product_response['status'] === 'ok' && !empty($product_response['product'])) {
                        $ucats_product_data = $product_response['product'];
                        $group = $try_group; 
                        $found_by_search = true;
                        break;
                    }
                } catch (Exception $e) {
                    
                    continue;
                }
            }
        }
        
        
        if (empty($ucats_product_data)) {
            try {
                $product_response = get_ucats_product_direct($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, $catalog_type, $ucats_real_id, null);
                if (!empty($product_response) && $product_response['status'] === 'ok' && !empty($product_response['product'])) {
                    $ucats_product_data = $product_response['product'];
                    $found_by_search = true;
                }
            } catch (Exception $e) {
                
            }
        }
        
        
        if (empty($ucats_product_data)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Product not found',
                'message' => 'Товар UCats с ID ' . $ucats_product_id . ' не найден в каталоге ' . $catalog_type
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        $image_path = '/content/files/images/no_image.png'; 
        
        
        if (!empty($ucats_product_data['img']['value'])) {
            $image_path = $ucats_product_data['img']['value'];
        } 
        
        elseif (!empty($ucats_product_data['img']) && is_string($ucats_product_data['img'])) {
            $image_path = $ucats_product_data['img'];
        }
        
        else {
            $img_detect_type = '';
            switch ($catalog_type) {
                case 'shiny':
                    $img_detect_type = 'shin';
                    break;
                case 'disky':
                    $img_detect_type = 'rim';
                    break;
                case 'oil':
                    $img_detect_type = 'oil';
                    break;
                case 'akb':
                    $img_detect_type = 'akb';
                    break;
                case 'accessories':
                    $img_detect_type = 'accessory';
                    break;
                case 'kolpaki':
                    $img_detect_type = 'kolpak';
                    break;
                case 'bolty_gayki_prostavki':
                case 'bolty':
                    $img_detect_type = 'bolt';
                    break;
            }
            
            if ($img_detect_type) {
                $image_path = 'https://ucats.ru/ucats/img_detect/img_detect.php?type=' . $img_detect_type . '&login=' . urlencode($DP_Config->ucats_login);
            }
            
            elseif ($catalog_type == 'shiny') {
                $image_path = '/templates/expan/img/ucats/tires.png';
            } elseif ($catalog_type == 'disky') {
                $image_path = '/templates/expan/img/ucats/disks.png';
            } elseif ($catalog_type == 'oil') {
                $image_path = '/templates/expan/img/ucats/oil.png';
            } else {
                $image_path = '/templates/expan/img/ucats/accessories.png';
            }
        }
        
        
        $related_products = [];
        try {
            
            $related_ucats_products = null;
            $debug_related_branch = null;
            if (!empty($group)) {
                $debug_related_branch = 'group_branch';
                
                $related_ucats_products = get_single_group_products(
                    $DP_Config->ucats_url, 
                    $DP_Config->ucats_login, 
                    $DP_Config->ucats_password, 
                    $catalog_type, 
                    $group
                );
            } else {
                $debug_related_branch = 'no_group_branch';
                
                
                $related_ucats_products = [];
            }
            
            if (is_array($related_ucats_products) && count($related_ucats_products) > 1) {
                    
                    $filtered_products = [];
                    foreach ($related_ucats_products as $idx => $related_product) {
                        $related_real_id = $related_product['id'] ?? $idx;
                        if ($related_real_id != $ucats_real_id) { 
                            $filtered_products[] = [
                                'product' => $related_product,
                                'index' => $idx
                            ];
                        }
                    }
                    
                    
                    shuffle($filtered_products);
                    $selected_products = array_slice($filtered_products, 0, 10);
                    
                    foreach ($selected_products as $item) {
                        $related_product = $item['product'];
                        $related_index = $item['index'];
                        
                        
                        $related_ucats_id = $related_product['id'] ?? $related_index;
                        $related_id = 'ucats_' . $catalog_type;
                        if (!empty($group)) {
                            $related_id .= '_' . $group;
                        }
                        $related_id .= '_' . $related_ucats_id;
                        
                        
                        $related_image = '/content/files/images/no_image.png';
                        if (!empty($related_product['img']['value'])) {
                            $related_image = $related_product['img']['value'];
                        } elseif (!empty($related_product['img']) && is_string($related_product['img'])) {
                            $related_image = $related_product['img'];
                        }
                        
                        $related_products[] = [
                            'id' => $related_id,
                            'name' => $related_product['name']['value'] ?? ($related_product['name'] ?? 'Товар UCats'),
                            'alias' => $related_id,
                            'url' => '/shop/katalogi-ucats/' . $catalog_type . '/' . $related_id,
                            'image' => $related_image,
                            'article' => $related_product['article']['value'] ?? ($related_product['article'] ?? ''),
                            'manufacturer' => $related_product['manufacturer']['value'] ?? ($related_product['manufacturer'] ?? '')
                        ];
                    }
                }
        } catch (Exception $e) {
            
            
            if (isset($_GET['debug'])) {
                error_log('Ошибка получения связанных товаров UCats: ' . $e->getMessage());
            }
            $related_products = []; 
        }

        
        $debug_info = [];
        if (isset($_GET['debug'])) {
            $debug_info = [
                'ucats_product_data_keys' => array_keys($ucats_product_data),
                'ucats_product_data' => $ucats_product_data,
                'ucats_real_id' => $ucats_real_id,
                'group' => $group,
                'found_by_search' => $found_by_search ?? false,
                'related_products_count' => is_array($related_products) ? count($related_products) : 'NOT_ARRAY',
                'related_products_type' => gettype($related_products),
                'related_products_debug' => is_array($related_products) ? array_slice($related_products, 0, 3) : $related_products,
                'debug_related_branch' => isset($debug_related_branch) ? $debug_related_branch : 'variable_not_set'
            ];
        }
        
        
        if (!is_array($related_products)) {
            $related_products = [];
        }
        
        
        $response = [
            'success' => true,
            'product' => [
                'id' => $ucats_product_id,
                'name' => $ucats_product_data['name']['value'] ?? 'Товар UCats',
                'alias' => $ucats_product_id,
                'url' => '/shop/katalogi-ucats/' . $catalog_type . '/' . $ucats_product_id,
                'description' => $ucats_product_data['description']['value'] ?? '',
                'article' => $ucats_product_data['article']['value'] ?? '',
                'manufacturer' => $ucats_product_data['manufacturer']['value'] ?? '',
                'catalog_type' => $catalog_type, 
                'group' => !empty($group) ? $group : null, 
                'category' => [
                    'id' => $catalog_type,
                    'name' => ucfirst($catalog_type),
                    'url' => 'shop/katalogi-ucats/' . $catalog_type
                ],
                'images' => [[
                    'id' => 1,
                    'url' => $image_path,
                    'filename' => 'product.jpg'
                ]],
                'properties' => [],
                'price_offers' => [[
                    'price' => 0,
                    'price_formatted' => 'Цена по запросу',
                    'exist' => 0,
                    'time_to_exe' => 0
                ]],
                'related_products' => $related_products,
                'reviews' => [
                    'stats' => ['count' => 0, 'average_rating' => 0],
                    'items' => []
                ],
                'published' => true,
                'source' => 'ucats'
            ]
        ];
        
        
        if (isset($_GET['debug'])) {
            $response['debug'] = $debug_info;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage(),
            'error_type' => get_class($e),
            'debug_info' => [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace_first_5_lines' => array_slice(explode("\n", $e->getTraceAsString()), 0, 5),
                'params' => [
                    'id' => $_GET['id'] ?? 'not_set',
                    'catalog_type' => $_GET['catalog_type'] ?? 'not_set',
                    'group' => $_GET['group'] ?? 'not_set'
                ]
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_ucats_product_by_article') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        $article = trim($_GET['article'] ?? '');
        $manufacturer = trim($_GET['manufacturer'] ?? '');
        $catalog_type = trim($_GET['catalog_type'] ?? '');
        
        
        $catalog_type_aliases = [
            'bolty' => 'bolty_gayki_prostavki'
        ];
        
        if (!empty($catalog_type) && isset($catalog_type_aliases[$catalog_type])) {
            $catalog_type = $catalog_type_aliases[$catalog_type];
        }
        
        
        if (empty($article)) {
            throw new Exception('Не указан артикул товара (article)');
        }
        
        
        if (mb_strlen($article) < 2) {
            throw new Exception('Артикул должен содержать минимум 2 символа');
        }
        
        $found_product = null;
        $found_catalog_type = null;
        $found_group = null;
        $debug_info = [];
        
        
        $catalog_endpoints = [
            'akb' => 'akb',
            'disky' => 'disky', 
            'shiny' => 'shiny',
            'kolpaki' => 'kolpaki',
            'bolty_gayki_prostavki' => 'bolty_gayki_prostavki',
            'oil' => 'oil',
            'accessories' => 'accessories',
            'to' => 'to'
        ];
        
        
        if (!empty($catalog_type)) {
            if (!isset($catalog_endpoints[$catalog_type])) {
                throw new Exception('Неподдерживаемый тип каталога: ' . $catalog_type);
            }
            $search_catalogs = [$catalog_type => $catalog_endpoints[$catalog_type]];
        } else {
            
            $search_catalogs = $catalog_endpoints;
        }
        
        
        foreach ($search_catalogs as $search_catalog_type => $endpoint) {
            try {
                $debug_info['searched_catalogs'][$search_catalog_type] = [
                    'endpoint' => $endpoint,
                    'search_method' => 'get_products_with_filter'
                ];
                
                
                $all_products = [];
                
                
                if (in_array($search_catalog_type, ['shiny', 'disky', 'bolty_gayki_prostavki', 'oil'])) {
                    $groups_to_search = [];
                    if ($search_catalog_type === 'shiny') {
                        $groups_to_search = ['shiny_letnie', 'shiny_zimnie', 'shiny_vsesezonnye', 'shiny_mototsikletnie'];
                    } elseif ($search_catalog_type === 'disky') {
                        $groups_to_search = ['disky_litye', 'disky_shtampovannye'];
                    } elseif ($search_catalog_type === 'bolty_gayki_prostavki') {
                        $groups_to_search = ['gayki', 'bolty', 'prostavki'];
                    } elseif ($search_catalog_type === 'oil') {
                        $groups_to_search = ['Масла моторные', 'Масла трансмиссионные', 'Автохимия'];
                    }
                    
                    
                    foreach ($groups_to_search as $group) {
                        try {
                            $group_products = get_single_group_products(
                                $DP_Config->ucats_url, 
                                $DP_Config->ucats_login, 
                                $DP_Config->ucats_password, 
                                $endpoint, 
                                $group
                            );
                            if (is_array($group_products)) {
                                foreach ($group_products as $product) {
                                    $product['ucats_group'] = $group; 
                                    $all_products[] = $product;
                                }
                            }
                        } catch (Exception $e) {
                            
                            continue;
                        }
                    }
                } else if ($search_catalog_type === 'to') {
                    
                    try {
                        $debug_info['searched_catalogs'][$search_catalog_type]['search_method'] = 'to_catalog_search';
                        
                        
                        $to_marks_response = [];
                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_cars.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password));
                        curl_setopt($curl, CURLOPT_HEADER, 0);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                        
                        $curl_result = curl_exec($curl);
                        curl_close($curl);
                        
                        if ($curl_result) {
                            $to_marks_response = json_decode($curl_result, true);
                        }
                        
                        
                        $marks_to_search = [];
                        if (!empty($to_marks_response) && $to_marks_response['status'] === 'ok' && !empty($to_marks_response['list'])) {
                            $marks_to_search = array_slice($to_marks_response['list'], 0, 5);
                        }
                        
                        $debug_info['searched_catalogs'][$search_catalog_type]['marks_count'] = count($marks_to_search);
                        
                        
                        foreach ($marks_to_search as $mark) {
                            $mark_id = $mark['id'];
                            
                            
                            $to_models_response = [];
                            $curl = curl_init();
                            curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_car_models.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&car_id=" . urlencode($mark_id));
                            curl_setopt($curl, CURLOPT_HEADER, 0);
                            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                            
                            $curl_result = curl_exec($curl);
                            curl_close($curl);
                            
                            $to_models_response = [];
                            if ($curl_result) {
                                $to_models_response = json_decode($curl_result, true);
                            }
                            
                            
                            $models_to_search = [];
                            if (!empty($to_models_response) && $to_models_response['status'] === 'ok' && !empty($to_models_response['list'])) {
                                $models_to_search = array_slice($to_models_response['list'], 0, 3);
                            }
                            
                            foreach ($models_to_search as $model) {
                                $model_id = $model['id'];
                                
                                
                                $to_types_response = [];
                                $curl = curl_init();
                                curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_types.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&model_id=" . urlencode($model_id));
                                curl_setopt($curl, CURLOPT_HEADER, 0);
                                curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                                curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                                
                                $curl_result = curl_exec($curl);
                                curl_close($curl);
                                
                                $to_types_response = [];
                                if ($curl_result) {
                                    $to_types_response = json_decode($curl_result, true);
                                }
                                
                                
                                $types_to_search = [];
                                if (!empty($to_types_response) && $to_types_response['status'] === 'ok' && !empty($to_types_response['list'])) {
                                    $types_to_search = array_slice($to_types_response['list'], 0, 2);
                                }
                                
                                foreach ($types_to_search as $type) {
                                    $type_id = $type['id'];
                                    
                                    
                                    $to_products_response = [];
                                    $curl = curl_init();
                                    curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_parts.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&type_id=" . urlencode($type_id));
                                    curl_setopt($curl, CURLOPT_HEADER, 0);
                                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                                    curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                                    
                                    $curl_result = curl_exec($curl);
                                    curl_close($curl);
                                    
                                    $to_products_response = [];
                                    if ($curl_result) {
                                        $to_products_response = json_decode($curl_result, true);
                                    }
                                    
                                    if (!empty($to_products_response) && $to_products_response['status'] === 'ok' && !empty($to_products_response['list'])) {
                                        foreach ($to_products_response['list'] as $product_index => $product) {
                                            
                                            $product['to_mark_id'] = $mark_id;
                                            $product['to_model_id'] = $model_id;
                                            $product['to_type_id'] = $type_id;
                                            $product['mark_name'] = $mark['name'];
                                            $product['model_name'] = $model['name'];
                                            $product['type_name'] = $type['name'];
                                            
                                            
                                            $all_products[] = $product;
                                        }
                                    }
                                }
                            }
                        }
                    } catch (Exception $e) {
                        $debug_info['searched_catalogs'][$search_catalog_type]['error'] = $e->getMessage();
                        continue;
                    }
                } else {
                    
                    try {
                        $all_products = get_single_group_products(
                            $DP_Config->ucats_url, 
                            $DP_Config->ucats_login, 
                            $DP_Config->ucats_password, 
                            $endpoint, 
                            null
                        );
                        if (!is_array($all_products)) {
                            $all_products = [];
                        }
                    } catch (Exception $e) {
                        $debug_info['searched_catalogs'][$search_catalog_type]['error'] = $e->getMessage();
                        continue;
                    }
                }
                
                $debug_info['searched_catalogs'][$search_catalog_type]['total_products'] = count($all_products);
                
                
                $matching_products = [];
                foreach ($all_products as $product) {
                    
                    if ($search_catalog_type === 'to') {
                        $product_article = $product['search'] ?? '';
                        $product_manufacturer = $product['manufacturer'] ?? '';
                    } else {
                        $product_article = isset($product['article']['value']) ? $product['article']['value'] : ($product['article'] ?? '');
                        $product_manufacturer = isset($product['manufacturer']['value']) ? $product['manufacturer']['value'] : ($product['manufacturer'] ?? '');
                    }
                    
                    
                    $article_matches = false;
                    if (!empty($product_article)) {
                        
                        $normalized_search_article = preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]/u", "", strtoupper($article));
                        $normalized_product_article = preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]/u", "", strtoupper($product_article));
                        
                        $article_matches = ($normalized_search_article === $normalized_product_article);
                    }
                    
                    
                    $manufacturer_matches = true; 
                    if (!empty($manufacturer) && !empty($product_manufacturer)) {
                        $manufacturer_matches = (strtoupper($manufacturer) === strtoupper($product_manufacturer));
                    }
                    
                    
                    if ($article_matches && $manufacturer_matches) {
                        $matching_products[] = $product;
                    }
                }
                
                $debug_info['searched_catalogs'][$search_catalog_type]['matching_products'] = count($matching_products);
                
                if (!empty($matching_products)) {
                    
                    $ucats_product = $matching_products[0];
                    $found_product = $ucats_product;
                    $found_catalog_type = $search_catalog_type;
                    
                    if ($search_catalog_type === 'to') {
                        
                        $found_group = null; 
                    } else {
                        $found_group = $ucats_product['ucats_group'] ?? null;
                    }
                    
                    $debug_info['found_in_catalog'] = $search_catalog_type;
                    $debug_info['found_product_raw'] = $ucats_product;
                    
                    
                    break;
                }
                
            } catch (Exception $e) {
                $debug_info['searched_catalogs'][$search_catalog_type]['error'] = $e->getMessage();
                
                continue;
            }
        }
        
        
        if (empty($found_product)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Product not found',
                'message' => 'Товар UCats с артикулом "' . $article . '"' . (!empty($manufacturer) ? ' и производителем "' . $manufacturer . '"' : '') . ' не найден' . (!empty($catalog_type) ? ' в каталоге ' . $catalog_type : ' ни в одном каталоге'),
                'debug' => isset($_GET['debug']) ? $debug_info : null
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        $ucats_real_id = $found_product['id'] ?? 0;
        
        if ($found_catalog_type === 'to') {
            
            $to_mark_id = $found_product['to_mark_id'] ?? 0;
            $to_model_id = $found_product['to_model_id'] ?? 0;
            $to_type_id = $found_product['to_type_id'] ?? 0;
            $product_id = 'ucats_to_' . $to_mark_id . '_' . $to_model_id . '_' . $to_type_id . '_' . $ucats_real_id;
        } else {
            
            $product_id = 'ucats_' . $found_catalog_type;
            if ($found_group) {
                $product_id .= '_' . $found_group;
            }
            $product_id .= '_' . $ucats_real_id;
        }
        
        
        $image_path = '/content/files/images/no_image.png'; 
        
        
        if (!empty($found_product['img'])) {
            $image_path = $found_product['img'];
        } 
        
        elseif (!empty($found_product['img']) && is_string($found_product['img'])) {
            $image_path = $found_product['img'];
        }
        
        else {
            $img_detect_type = '';
            switch ($found_catalog_type) {
                case 'shiny':
                    $img_detect_type = 'shin';
                    break;
                case 'disky':
                    $img_detect_type = 'rim';
                    break;
                case 'oil':
                    $img_detect_type = 'oil';
                    break;
                case 'akb':
                    $img_detect_type = 'akb';
                    break;
                case 'accessories':
                    $img_detect_type = 'accessory';
                    break;
                case 'kolpaki':
                    $img_detect_type = 'kolpak';
                    break;
                case 'bolty_gayki_prostavki':
                    $img_detect_type = 'bolt';
                    break;
            }
            
            if ($img_detect_type) {
                $image_path = 'https://ucats.ru/ucats/img_detect/img_detect.php?type=' . $img_detect_type . '&login=' . urlencode($DP_Config->ucats_login);
            }
            
            elseif ($found_catalog_type == 'shiny') {
                $image_path = '/templates/expan/img/ucats/tires.png';
            } elseif ($found_catalog_type == 'disky') {
                $image_path = '/templates/expan/img/ucats/disks.png';
            } elseif ($found_catalog_type == 'oil') {
                $image_path = '/templates/expan/img/ucats/oil.png';
            } else {
                $image_path = '/templates/expan/img/ucats/accessories.png';
            }
        }
        
        
        $related_products = [];
        try {
            
            $related_ucats_products = null;
            if (!empty($found_group)) {
                
                $related_ucats_products = get_single_group_products(
                    $DP_Config->ucats_url, 
                    $DP_Config->ucats_login, 
                    $DP_Config->ucats_password, 
                    $found_catalog_type, 
                    $found_group
                );
            } else {
                
                $related_ucats_products = [];
            }
            
            if (is_array($related_ucats_products) && count($related_ucats_products) > 1) {
                
                $filtered_products = [];
                foreach ($related_ucats_products as $idx => $related_product) {
                    $related_real_id = $related_product['id'] ?? $idx;
                    if ($related_real_id != $ucats_real_id) { 
                        $filtered_products[] = [
                            'product' => $related_product,
                            'index' => $idx
                        ];
                    }
                }
                
                
                shuffle($filtered_products);
                $selected_products = array_slice($filtered_products, 0, 10);
                
                foreach ($selected_products as $item) {
                    $related_product = $item['product'];
                    $related_index = $item['index'];
                    
                    
                    $related_ucats_id = $related_product['id'] ?? $related_index;
                    $related_id = 'ucats_' . $found_catalog_type;
                    if (!empty($found_group)) {
                        $related_id .= '_' . $found_group;
                    }
                    $related_id .= '_' . $related_ucats_id;
                    
                    
                    $related_image = '/content/files/images/no_image.png';
                    if (!empty($related_product['img']) && is_string($related_product['img'])) {
                        $related_image = $related_product['img'];
                    }
                    
                    $related_products[] = [
                        'id' => $related_id,
                        'name' => $related_product['name'] ?? 'Товар UCats',
                        'alias' => $related_id,
                        'url' => '/shop/katalogi-ucats/' . $found_catalog_type . '/' . $related_id,
                        'image' => $related_image,
                        'article' => $related_product['article'] ?? '',
                        'manufacturer' => $related_product['manufacturer'] ?? ''
                    ];
                }
            }
        } catch (Exception $e) {
            
            $debug_info['related_products_error'] = $e->getMessage();
        }
        
        
        $product_url = '';
        if ($found_catalog_type === 'to') {
            $to_mark_id = $found_product['to_mark_id'] ?? 0;
            $to_model_id = $found_product['to_model_id'] ?? 0;
            $to_type_id = $found_product['to_type_id'] ?? 0;
            $product_url = '/shop/katalogi-ucats/to/' . $to_mark_id . '/' . $to_model_id . '/' . $to_type_id . '/' . $product_id;
        } else {
            $product_url = '/shop/katalogi-ucats/' . $found_catalog_type . '/' . $product_id;
        }
        
        
        $product_name = '';
        $product_description = '';
        $product_article = '';
        $product_manufacturer = '';
        
        if ($found_catalog_type === 'to') {
            $product_name = $found_product['descr'] ?? 'Товар ТО';
            $product_description = $found_product['comment'] ?? '';
            $product_article = $found_product['search'] ?? '';
            $product_manufacturer = $found_product['manufacturer'] ?? '';
        } else {
            $product_name = $found_product['name'] ?? 'Товар UCats';
            $product_description = $found_product['description'] ?? '';
            $product_article = $found_product['article'] ?? '';
            $product_manufacturer = $found_product['manufacturer'] ?? '';
        }
        
        
        $response = [
            'success' => true,
            'product' => [
                'id' => $product_id,
                'name' => $product_name,
                'alias' => $product_id,
                'url' => $product_url,
                'description' => $product_description,
                'article' => $product_article,
                'manufacturer' => $product_manufacturer,
                'catalog_type' => $found_catalog_type, 
                'group' => !empty($found_group) ? $found_group : null, 
                'category' => [
                    'id' => $found_catalog_type,
                    'name' => ucfirst($found_catalog_type),
                    'url' => 'shop/katalogi-ucats/' . $found_catalog_type
                ],
                'images' => [[
                    'id' => 1,
                    'url' => $image_path,
                    'filename' => 'product.jpg'
                ]],
                'properties' => [],
                'price_offers' => [[
                    'price' => 0,
                    'price_formatted' => 'Цена по запросу',
                    'exist' => 0,
                    'time_to_exe' => 0
                ]],
                'related_products' => $related_products,
                'reviews' => [
                    'stats' => ['count' => 0, 'average_rating' => 0],
                    'items' => []
                ],
                'published' => true,
                'source' => 'ucats'
            ],
            'search_params' => [
                'article' => $article,
                'manufacturer' => $manufacturer,
                'catalog_type' => $catalog_type,
                'found_in_catalog' => $found_catalog_type
            ]
        ];
        
        
        if (isset($_GET['debug'])) {
            $response['debug'] = $debug_info;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage(),
            'error_type' => get_class($e),
            'debug_info' => [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace_first_5_lines' => array_slice(explode("\n", $e->getTraceAsString()), 0, 5),
                'params' => [
                    'article' => $_GET['article'] ?? 'not_set',
                    'manufacturer' => $_GET['manufacturer'] ?? 'not_set',
                    'catalog_type' => $_GET['catalog_type'] ?? 'not_set'
                ]
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'create_guest_session') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $session_token = bin2hex(random_bytes(32)); 
        
        
        $current_time = time();
        $expires_time = $current_time + (30 * 24 * 60 * 60); 
        
        
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $client_ip = $_SERVER['REMOTE_ADDR'] ?? '';
        
        
        $client_info = '';
        if (isset($_POST['client_info'])) {
            
            $client_info = $_POST['client_info'];
            
            if (is_string($client_info) && (strpos($client_info, '{') === 0 || strpos($client_info, '[') === 0)) {
                $decoded = json_decode($client_info, true);
                if ($decoded !== null) {
                    $client_info = $decoded;
                }
            }
        } else {
            
            $input = file_get_contents('php://input');
            if (!empty($input)) {
                $json_data = json_decode($input, true);
                if ($json_data && isset($json_data['client_info'])) {
                    $client_info = $json_data['client_info'];
                }
            }
        }
        
        
        if (is_array($client_info) || is_object($client_info)) {
            $client_info_string = json_encode($client_info, JSON_UNESCAPED_UNICODE);
        } else {
            $client_info_string = (string)$client_info;
        }
        
        
        $csrf_guard_key = sha1($DP_Config->secret_succession . $session_token . $_SERVER["REMOTE_ADDR"] . $user_agent);
        
        
        $data_json = json_encode([
            'created_via' => 'api_create_guest_session',
            'client_info' => $client_info, 
            'client_info_raw' => $client_info_string, 
            'api_version' => '1.0',
            'expires_time' => $expires_time,
            'user_agent' => $user_agent,
            'client_ip' => $client_ip
        ], JSON_UNESCAPED_UNICODE);
        
        
        $insert_session_query = $db_link->prepare('
            INSERT INTO `sessions` (
                `session`, 
                `user_id`, 
                `time`, 
                `data`, 
                `last_activiti_time`, 
                `csrf_guard_key`
            ) VALUES (?, ?, ?, ?, ?, ?)
        ');
        
        $insert_result = $insert_session_query->execute([
            $session_token,
            0, 
            $current_time,
            $data_json,
            $current_time,
            $csrf_guard_key
        ]);
        
        if (!$insert_result) {
            $error_info = $insert_session_query->errorInfo();
            throw new Exception('Ошибка при создании сессии в базе данных: ' . $error_info[2]);
        }
        
        $session_id = $db_link->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'session_token' => $session_token,
            'session_id' => (int)$session_id,
            'expires' => $expires_time,
            'expires_formatted' => date('Y-m-d H:i:s', $expires_time),
            'user_id' => 0,
            'message' => 'Гостевая сессия создана успешно'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'session_creation_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_catalog') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET');
    header('Access-Control-Allow-Headers: Content-Type');
    
    try {
        
        
        function getAllSubcategoriesForCount($db_link, $category_id) {
            $subcategories = [$category_id];
            
            $stmt = $db_link->prepare('SELECT id FROM shop_catalogue_categories WHERE parent = ? AND published_flag = 1');
            $stmt->execute([$category_id]);
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $subcategories = array_merge($subcategories, getAllSubcategoriesForCount($db_link, $row['id']));
            }
            
            return $subcategories;
        }
        
        
        function getProductsCount($db_link, $category_id) {
            $all_category_ids = getAllSubcategoriesForCount($db_link, $category_id);
            $placeholders = str_repeat('?,', count($all_category_ids) - 1) . '?';
            
            $stmt = $db_link->prepare("SELECT COUNT(*) as count FROM shop_catalogue_products WHERE category_id IN ($placeholders) AND published_flag = 1");
            $stmt->execute($all_category_ids);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)$result['count'];
        }

        function getCategoriesWithSubcategories($db_link, $parent_id = 0, $max_depth = 3, $current_depth = 0) {
            if ($current_depth >= $max_depth) {
                return [];
            }
            
            $categories_query = $db_link->prepare('
                SELECT * FROM `shop_catalogue_categories` 
                WHERE `published_flag` = ? AND `parent` = ? 
                ORDER BY `order`
            ');
            $categories_query->execute([1, $parent_id]);
            
            $categories = [];
            while ($category = $categories_query->fetch(PDO::FETCH_ASSOC)) {
                
                $image_path = '/content/files/images/no_image.png';
                if (!empty($category['image']) && file_exists($_SERVER["DOCUMENT_ROOT"].'/content/files/images/catalogue_images/'.$category['image'])) {
                    $image_path = '/content/files/images/catalogue_images/'.$category['image'];
                }
                
                
                $products_count = getProductsCount($db_link, $category['id']);
                
                $category_data = [
                    'id' => (int)$category['id'],
                    'name' => $category['value'],
                    'alias' => $category['alias'],
                    'url' => '/' . $category['url'],
                    'image' => $image_path,
                    'count' => $products_count, 
                    'subcategories_count' => (int)$category['count'], 
                    'published' => (bool)$category['published_flag'],
                    'order' => (int)$category['order'],
                    'title_tag' => $category['title_tag'] ?? '',
                    'description_tag' => $category['description_tag'] ?? '',
                    'level' => $current_depth,
                    'parent_id' => (int)$parent_id,
                    'has_subcategories' => (int)$category['count'] > 0,
                    'subcategories' => []
                ];
                
                
                if ((int)$category['count'] > 0) {
                    $category_data['subcategories'] = getCategoriesWithSubcategories(
                        $db_link, 
                        $category['id'], 
                        $max_depth, 
                        $current_depth + 1
                    );
                }
                
                $categories[] = $category_data;
            }
            
            return $categories;
        }
        
        
        
        $max_depth = isset($_GET['max_depth']) ? min(5, max(1, (int)$_GET['max_depth'])) : 3;
        $categories = getCategoriesWithSubcategories($db_link, 0, $max_depth);
        
        echo json_encode([
            'success' => true,
            'data' => $categories,
            'total' => count($categories)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to fetch catalog data',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_category' && isset($_GET['id'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    $category_id = (int)$_GET['id'];
    
    try {
        
        $category_query = $db_link->prepare('SELECT * FROM `shop_catalogue_categories` WHERE `id` = ? AND `published_flag` = ?');
        $category_query->execute([$category_id, 1]);
        $category = $category_query->fetch(PDO::FETCH_ASSOC);
        
        if (!$category) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Category not found'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        $subcategories_query = $db_link->prepare('
            SELECT * FROM `shop_catalogue_categories` 
            WHERE `parent` = ? AND `published_flag` = ? 
            ORDER BY `order`
        ');
        $subcategories_query->execute([$category_id, 1]);
        
        $subcategories = [];
        while ($subcategory = $subcategories_query->fetch(PDO::FETCH_ASSOC)) {
            $image_path = '/content/files/images/no_image.png';
            if (!empty($subcategory['image']) && file_exists($_SERVER["DOCUMENT_ROOT"].'/content/files/images/catalogue_images/'.$subcategory['image'])) {
                $image_path = '/content/files/images/catalogue_images/'.$subcategory['image'];
            }
            
            
            $subcategory_products_count = getProductsCount($db_link, $subcategory['id']);
            
            $subcategories[] = [
                'id' => (int)$subcategory['id'],
                'name' => $subcategory['value'],
                'alias' => $subcategory['alias'],
                'url' => '/' . $subcategory['url'],
                'image' => $image_path,
                'count' => $subcategory_products_count, 
                'subcategories_count' => (int)$subcategory['count'], 
                'published' => (bool)$subcategory['published_flag'],
                'order' => (int)$subcategory['order']
            ];
        }
        
        
        $image_path = '/content/files/images/no_image.png';
        if (!empty($category['image']) && file_exists($_SERVER["DOCUMENT_ROOT"].'/content/files/images/catalogue_images/'.$category['image'])) {
            $image_path = '/content/files/images/catalogue_images/'.$category['image'];
        }
        
        
        $main_category_products_count = getProductsCount($db_link, $category['id']);
        
        echo json_encode([
            'success' => true,
            'category' => [
                'id' => (int)$category['id'],
                'name' => $category['value'],
                'alias' => $category['alias'],
                'url' => '/' . $category['url'],
                'image' => $image_path,
                'count' => $main_category_products_count, 
                'subcategories_count' => (int)$category['count'], 
                'title_tag' => $category['title_tag'] ?? '',
                'description_tag' => $category['description_tag'] ?? ''
            ],
            'subcategories' => $subcategories,
            'total_subcategories' => count($subcategories)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to fetch category data',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_catalog_tree') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        $where_published_flag = true; 
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/get_catalogue_tree.php");
        
        
        $catalogue_tree = json_decode($catalogue_tree_dump_JSON, true);
        
        echo json_encode([
            'success' => true,
            'tree' => $catalogue_tree ?? [],
            'raw_json' => $catalogue_tree_dump_JSON
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to fetch catalog tree',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_discount_products') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 4; 
    $offset = ($page - 1) * $limit;
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
        
        
        $user_session = DP_User::getUserSession();
        $customer_offices = [1]; 
        $group_id = 1; 
        
        
        $stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
        $stmt->bindValue(':iso_code', $DP_Config->shop_currency);
        $stmt->execute();
        $currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
        $currency_sign = $currency_record["sign"] ?? 'руб.';
        
        
        if($DP_Config->currency_show_mode == "no") {
            $currency_indicator = "";
        } else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after") {
            $currency_indicator = $currency_sign;
        } else {
            $currency_indicator = $currency_record["caption_short"] ?? 'руб.';
        }
        
        
        $count_query = $db_link->prepare('
            SELECT COUNT(DISTINCT p.id) as total
            FROM `shop_catalogue_products` p
            LEFT JOIN `shop_storages_data` sd ON p.id = sd.product_id AND sd.exist > 0
            LEFT JOIN `shop_products_stickers` ps ON p.id = ps.product_id
            WHERE p.published_flag = 1 
            AND (
                sd.price_crossed_out > 0 
                OR ps.value LIKE "%скидк%" 
                OR ps.value LIKE "%SALE%" 
                OR ps.value LIKE "%акци%" 
                OR ps.value LIKE "%распродаж%"
                OR ps.value LIKE "%выгодн%"
                OR ps.value LIKE "%цена снижена%"
            )
        ');
        $count_query->execute();
        $total_products = $count_query->fetchColumn();
        
        
        $products_query = $db_link->prepare('
            SELECT DISTINCT
                p.id,
                p.caption,
                p.alias,
                p.category_id,
                (SELECT url FROM shop_catalogue_categories WHERE id = p.category_id) as category_url,
                (SELECT file_name FROM shop_products_images WHERE product_id = p.id LIMIT 1) as image,
                sd.price,
                sd.price_crossed_out,
                sd.exist,
                sd.time_to_exe,
                ps.value as sticker_value,
                ps.color_text as sticker_color_text,
                ps.color_background as sticker_color_background,
                (SELECT value FROM shop_properties_values_text 
                 WHERE product_id = p.id 
                 AND property_id = (SELECT id FROM shop_categories_properties_map 
                                   WHERE category_id = p.category_id 
                                   AND value = "Артикул" 
                                   AND property_type_id = 3 LIMIT 1) LIMIT 1) as article,
                (SELECT value FROM shop_line_lists_items 
                 WHERE id = (SELECT value FROM shop_properties_values_list 
                            WHERE product_id = p.id 
                            AND property_id = (SELECT id FROM shop_categories_properties_map 
                                              WHERE category_id = p.category_id 
                                              AND value = "Производитель" 
                                              AND property_type_id = 5 LIMIT 1) LIMIT 1) LIMIT 1) as manufacturer
            FROM `shop_catalogue_products` p
            LEFT JOIN `shop_storages_data` sd ON p.id = sd.product_id AND sd.exist > 0
            LEFT JOIN `shop_products_stickers` ps ON p.id = ps.product_id
            WHERE p.published_flag = 1 
            AND (
                sd.price_crossed_out > 0 
                OR ps.value LIKE "%скидк%" 
                OR ps.value LIKE "%SALE%" 
                OR ps.value LIKE "%акци%" 
                OR ps.value LIKE "%распродаж%"
                OR ps.value LIKE "%выгодн%"
                OR ps.value LIKE "%цена снижена%"
            )
            ORDER BY 
                CASE WHEN sd.price_crossed_out > 0 THEN 1 ELSE 2 END,
                sd.price ASC
            LIMIT :limit OFFSET :offset
        ');
        
        $products_query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $products_query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $products_query->execute();
        
        $products = [];
        while ($product = $products_query->fetch(PDO::FETCH_ASSOC)) {
            
            $image_path = '/content/files/images/no_image.png';
            if (!empty($product['image']) && file_exists($_SERVER["DOCUMENT_ROOT"].'/content/files/images/products_images/'.$product['image'])) {
                $image_path = '/content/files/images/products_images/'.$product['image'];
            }
            
            
            $product_url = '/';
            if (!empty($product['category_url'])) {
                if($DP_Config->product_url == "id") {
                    $product_url = '/' . $product['category_url'] . '/' . $product['id'];
                } else {
                    $product_url = '/' . $product['category_url'] . '/' . $product['alias'];
                }
            }
            
            
            $discount_percent = 0;
            if ($product['price_crossed_out'] > 0 && $product['price'] > 0) {
                $discount_percent = round((($product['price_crossed_out'] - $product['price']) / $product['price_crossed_out']) * 100);
            }
            
            
            $price_formatted = '';
            $price_crossed_out_formatted = '';
            
            if ($product['price'] > 0) {
                if($DP_Config->currency_show_mode == "sign_before") {
                    $price_formatted = $currency_indicator . ' ' . number_format($product['price'], 0, '.', ' ');
                    if ($product['price_crossed_out'] > 0) {
                        $price_crossed_out_formatted = $currency_indicator . ' ' . number_format($product['price_crossed_out'], 0, '.', ' ');
                    }
                } else {
                    $price_formatted = number_format($product['price'], 0, '.', ' ') . ' ' . $currency_indicator;
                    if ($product['price_crossed_out'] > 0) {
                        $price_crossed_out_formatted = number_format($product['price_crossed_out'], 0, '.', ' ') . ' ' . $currency_indicator;
                    }
                }
            }
            
            $products[] = [
                'id' => (int)$product['id'],
                'name' => $product['caption'],
                'alias' => $product['alias'],
                'url' => $product_url,
                'image' => $image_path,
                'price' => (float)$product['price'],
                'price_formatted' => $price_formatted,
                'price_crossed_out' => (float)$product['price_crossed_out'],
                'price_crossed_out_formatted' => $price_crossed_out_formatted,
                'discount_percent' => $discount_percent,
                'exist' => (int)$product['exist'],
                'time_to_exe' => (int)$product['time_to_exe'],
                'article' => $product['article'] ?? '',
                'manufacturer' => $product['manufacturer'] ?? '',
                'sticker' => [
                    'value' => $product['sticker_value'] ?? '',
                    'color_text' => $product['sticker_color_text'] ?? '',
                    'color_background' => $product['sticker_color_background'] ?? ''
                ],
                'category_id' => (int)$product['category_id'],
                'category_url' => $product['category_url'] ?? ''
            ];
        }
        
        
        $total_pages = ceil($total_products / $limit);
        
        echo json_encode([
            'success' => true,
            'data' => $products,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_products' => (int)$total_products,
                'per_page' => $limit,
                'has_next' => $page < $total_pages,
                'has_prev' => $page > 1,
                'next_page' => $page < $total_pages ? $page + 1 : null,
                'prev_page' => $page > 1 ? $page - 1 : null
            ]
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to fetch discount products',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_product' && isset($_GET['id'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    $product_id = (int)$_GET['id'];
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
        
        
        $user_session = DP_User::getUserSession();
        
        $group_id = 1; 
        
        
        $stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
        $stmt->bindValue(':iso_code', $DP_Config->shop_currency);
        $stmt->execute();
        $currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
        $currency_sign = $currency_record["sign"] ?? 'руб.';
        
        
        if($DP_Config->currency_show_mode == "no") {
            $currency_indicator = "";
        } else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after") {
            $currency_indicator = $currency_sign;
        } else {
            $currency_indicator = $currency_record["caption_short"] ?? 'руб.';
        }
        
        
        $property_types_tables = ["1"=>"int", "2"=>"float", "3"=>"text", "4"=>"bool", "5"=>"list", "6"=>"tree_list"];
        
        
        $product_query = $db_link->prepare('
            SELECT 
                p.id,
                p.caption,
                p.alias,
                p.category_id,
                p.title_tag,
                p.description_tag,
                p.keywords_tag,
                p.robots_tag,
                p.published_flag,
                c.value as category_name,
                c.url as category_url
            FROM `shop_catalogue_products` p
            LEFT JOIN `shop_catalogue_categories` c ON p.category_id = c.id
            WHERE p.id = ? AND p.published_flag = 1
        ');
        $product_query->execute([$product_id]);
        $product = $product_query->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Product not found'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        $category_id = $product['category_id'];
        
        
        $product_url = '/';
        if (!empty($product['category_url'])) {
            if($DP_Config->product_url == "id") {
                $product_url = '/' . $product['category_url'] . '/' . $product['id'];
            } else {
                $product_url = '/' . $product['category_url'] . '/' . $product['alias'];
            }
        }
        
        
        $images = [];
        $images_query = $db_link->prepare('SELECT `id`, `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `id`');
        $images_query->execute([$product_id]);
        while ($image = $images_query->fetch(PDO::FETCH_ASSOC)) {
            $image_path = '/content/files/images/products_images/' . $image['file_name'];
            if (file_exists($_SERVER["DOCUMENT_ROOT"] . $image_path)) {
                $images[] = [
                    'id' => (int)$image['id'],
                    'url' => $image_path,
                    'filename' => $image['file_name']
                ];
            }
        }
        
        
        if (empty($images)) {
            $images[] = [
                'id' => 0,
                'url' => '/content/files/images/no_image.png',
                'filename' => 'no_image.png'
            ];
        }
        
        
        $description = '';
        $text_query = $db_link->prepare('SELECT `content` FROM `shop_products_text` WHERE `product_id` = ?');
        $text_query->execute([$product_id]);
        $text_record = $text_query->fetch(PDO::FETCH_ASSOC);
        if ($text_record) {
            $description = $text_record['content'];
        }
        
        
        $stickers = [];
        $stickers_query = $db_link->prepare('
            SELECT `id`, `value`, `color_text`, `color_background`, `href`, `class_css`, `description` 
            FROM `shop_products_stickers` 
            WHERE `product_id` = ? 
            ORDER BY `order`
        ');
        $stickers_query->execute([$product_id]);
        while ($sticker = $stickers_query->fetch(PDO::FETCH_ASSOC)) {
            $stickers[] = [
                'id' => (int)$sticker['id'],
                'value' => $sticker['value'],
                'color_text' => $sticker['color_text'],
                'color_background' => $sticker['color_background'],
                'href' => $sticker['href'],
                'class_css' => $sticker['class_css'],
                'description' => $sticker['description']
            ];
        }
        
        
        $properties = [];
        $properties_query = $db_link->prepare('
            SELECT * FROM `shop_categories_properties_map` 
            WHERE `category_id` = ? AND `hidden` = 0 
            ORDER BY `order` ASC
        ');
        $properties_query->execute([$category_id]);
        
        while ($property_record = $properties_query->fetch(PDO::FETCH_ASSOC)) {
            $property_id = $property_record["id"];
            $property_type_id = $property_record["property_type_id"];
            $property_caption = $property_record['value'];
            $list_id = $property_record["list_id"]; 
            
            
            $table_postfix = $property_types_tables[(string)$property_type_id];
            $property_value_query = $db_link->prepare('
                SELECT `id`, `value` FROM `shop_properties_values_'.$table_postfix.'` 
                WHERE `product_id` = ? AND `property_id` = ?
            ');
            $property_value_query->execute([$product_id, $property_id]);
            
            $property_value = '';
            $property_values_array = [];
            
            if ($property_value_query->rowCount() > 0) {
                switch($property_type_id) {
                    case 1: 
                    case 2: 
                    case 3: 
                    case 4: 
                        $property_value_record = $property_value_query->fetch(PDO::FETCH_ASSOC);
                        if ($property_type_id == 4) { 
                            $property_value = $property_value_record["value"] == 1 ? "Да" : "Нет";
                        } else {
                            $property_value = $property_value_record["value"];
                        }
                        break;
                    
                    case 5: 
                        
                        $list_property_items = [];
                        while($property_value_record = $property_value_query->fetch(PDO::FETCH_ASSOC)) {
                            $list_property_items[] = (int)$property_value_record["value"];
                        }
                        
                        
                        if (!empty($list_property_items)) {
                            $line_list_items_query = $db_link->prepare('
                                SELECT `id`, `value` FROM `shop_line_lists_items` 
                                WHERE `line_list_id` = ? 
                                ORDER BY `order`
                            ');
                            $line_list_items_query->execute([$list_id]);
                            
                            $line_list_values = [];
                            while ($list_item = $line_list_items_query->fetch(PDO::FETCH_ASSOC)) {
                                if (in_array((int)$list_item["id"], $list_property_items)) {
                                    $line_list_values[] = $list_item["value"];
                                }
                            }
                            $property_value = implode(", ", $line_list_values);
                            $property_values_array = $line_list_values;
                        }
                        break;
                    
                    case 6: 
                        
                        $tree_property_items = [];
                        while($property_value_record = $property_value_query->fetch(PDO::FETCH_ASSOC)) {
                            $tree_property_items[] = (int)$property_value_record["value"];
                        }
                        
                        if (!empty($tree_property_items)) {
                            $tree_list_items_query = $db_link->prepare('
                                SELECT `id`, `value` FROM `shop_tree_lists_items` 
                                WHERE `tree_list_id` = ? 
                                ORDER BY `order`
                            ');
                            $tree_list_items_query->execute([$list_id]);
                            
                            $tree_list_values = [];
                            while ($tree_item = $tree_list_items_query->fetch(PDO::FETCH_ASSOC)) {
                                if (in_array((int)$tree_item["id"], $tree_property_items)) {
                                    $tree_list_values[] = $tree_item["value"];
                                }
                            }
                            $property_value = implode(", ", $tree_list_values);
                            $property_values_array = $tree_list_values;
                        }
                        break;
                }
                
                if (!empty($property_value)) {
                    
                    $type_names = [
                        1 => 'integer',
                        2 => 'float', 
                        3 => 'text',
                        4 => 'boolean',
                        5 => 'list',
                        6 => 'tree_list'
                    ];
                    
                    $properties[] = [
                        'id' => (int)$property_id,
                        'caption' => $property_caption,
                        'value' => $property_value,
                        'values_array' => $property_values_array,
                        'type_id' => (int)$property_type_id,
                        'type_name' => $type_names[$property_type_id] ?? 'unknown'
                    ];
                }
            }
        }
        
        
        $product_block_type = 1; 
        $main_class_of_block = "product-card"; 
        $products_ids_str = $product_id;
        
        
        $propucts_request = [];
        $propucts_request["products_sort_mode"]["field"] = "price";
        $propucts_request["products_sort_mode"]["asc_desc"] = "asc";
        
        
        $product_from = 0;
        $product_max_count = 1; 
        
        
        $price_offers = [];
        
        $prices_query = $db_link->prepare('
            SELECT 
                sd.id as record_id,
                sd.price,
                sd.price_crossed_out,
                sd.exist,
                sd.time_to_exe,
                sd.reserved,
                sd.issued,
                sd.storage_id,
                1 as office_id
            FROM `shop_storages_data` sd
            WHERE sd.product_id = ? AND sd.exist > 0
            ORDER BY sd.price ASC
        ');
        $prices_query->execute([$product_id]);
        
        while ($price_row = $prices_query->fetch(PDO::FETCH_ASSOC)) {
            
            $price_formatted = '';
            $price_crossed_out_formatted = '';
            
            if ($price_row['price'] > 0) {
                if($DP_Config->currency_show_mode == "sign_before") {
                    $price_formatted = '<font class="RUB">&#8381;</font> ' . number_format($price_row['price'], 0, '.', ' ');
                    if ($price_row['price_crossed_out'] > 0) {
                        $price_crossed_out_formatted = '<font class="RUB">&#8381;</font> ' . number_format($price_row['price_crossed_out'], 0, '.', ' ');
                    }
                } else {
                    $price_formatted = number_format($price_row['price'], 0, '.', ' ') . ' <font class="RUB">&#8381;</font>';
                    if ($price_row['price_crossed_out'] > 0) {
                        $price_crossed_out_formatted = number_format($price_row['price_crossed_out'], 0, '.', ' ') . ' <font class="RUB">&#8381;</font>';
                    }
                }
            }
            
            
            $discount_percent = 0;
            if ($price_row['price_crossed_out'] > 0 && $price_row['price'] > 0) {
                $discount_percent = round((($price_row['price_crossed_out'] - $price_row['price']) / $price_row['price_crossed_out']) * 100);
            }
            
            $price_offers[] = [
                'office_id' => (int)$price_row["office_id"],
                'storage_id' => (int)$price_row["storage_id"],
                'storage_record_id' => (int)$price_row["record_id"],
                'price' => (float)$price_row['price'],
                'price_formatted' => $price_formatted,
                'price_crossed_out' => (float)$price_row['price_crossed_out'],
                'price_crossed_out_formatted' => $price_crossed_out_formatted,
                'discount_percent' => $discount_percent,
                'exist' => (int)$price_row['exist'],
                'time_to_exe' => (int)$price_row['time_to_exe'],
                'reserved' => (int)$price_row["reserved"],
                'issued' => (int)$price_row["issued"]
            ];
        }
        
        
        $article = '';
        $manufacturer = '';
        
        foreach ($properties as $prop) {
            if ($prop['caption'] == 'Артикул') {
                $article = $prop['value'];
            }
            if ($prop['caption'] == 'Производитель') {
                $manufacturer = $prop['value'];
            }
        }
        
        
        $related_products = [];
        $related_query = $db_link->prepare('
            SELECT p.id, p.caption, p.alias, c.url as category_url,
                   (SELECT file_name FROM shop_products_images WHERE product_id = p.id LIMIT 1) as image
            FROM `shop_related_products` rp
            LEFT JOIN `shop_catalogue_products` p ON rp.product_id_related = p.id
            LEFT JOIN `shop_catalogue_categories` c ON p.category_id = c.id
            WHERE rp.product_id = ? AND p.published_flag = 1
            ORDER BY rp.`order`
            LIMIT 10
        ');
        $related_query->execute([$product_id]);
        
        while ($related = $related_query->fetch(PDO::FETCH_ASSOC)) {
            $related_image = '/content/files/images/no_image.png';
            if (!empty($related['image']) && file_exists($_SERVER["DOCUMENT_ROOT"].'/content/files/images/products_images/'.$related['image'])) {
                $related_image = '/content/files/images/products_images/'.$related['image'];
            }
            
            $related_url = '/';
            if (!empty($related['category_url'])) {
                if($DP_Config->product_url == "id") {
                    $related_url = '/' . $related['category_url'] . '/' . $related['id'];
                } else {
                    $related_url = '/' . $related['category_url'] . '/' . $related['alias'];
                }
            }
            
            $related_products[] = [
                'id' => (int)$related['id'],
                'name' => $related['caption'],
                'alias' => $related['alias'],
                'url' => $related_url,
                'image' => $related_image
            ];
        }
        
        
        $reviews = [];
        $reviews_stats = ['count' => 0, 'average_rating' => 0];
        
        $reviews_stats_query = $db_link->prepare('
            SELECT COUNT(`id`) AS `marks_count`, 
                   ROUND(AVG(`mark`), 1) AS `general_mark` 
            FROM `shop_products_evaluations` 
            WHERE `product_id` = ?
        ');
        $reviews_stats_query->execute([$product_id]);
        $stats = $reviews_stats_query->fetch(PDO::FETCH_ASSOC);
        
        if ($stats) {
            $reviews_stats = [
                'count' => (int)$stats['marks_count'],
                'average_rating' => (float)$stats['general_mark']
            ];
        }
        
        
        $response = [
            'success' => true,
            'product' => [
                'id' => (int)$product['id'],
                'name' => $product['caption'],
                'alias' => $product['alias'],
                'url' => $product_url,
                'description' => $description,
                'article' => $article,
                'manufacturer' => $manufacturer,
                'category' => [
                    'id' => (int)$product['category_id'],
                    'name' => $product['category_name'],
                    'url' => $product['category_url']
                ],
                'meta' => [
                    'title' => $product['title_tag'],
                    'description' => $product['description_tag'],
                    'keywords' => $product['keywords_tag'],
                    'robots' => $product['robots_tag']
                ],
                'images' => $images,
                'properties' => $properties,
                'stickers' => $stickers,
                'price_offers' => $price_offers,
                'related_products' => $related_products,
                'reviews' => [
                    'stats' => $reviews_stats,
                    'items' => $reviews
                ],
                'published' => (bool)$product['published_flag']
            ]
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to fetch product data',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    
    $log_data = [];
    
    
    $debug_mode = isset($_GET['debug']) && ($_GET['debug'] === 'true' || $_GET['debug'] === '1');
    
    
    function debug_log($message, $data = null) {
        global $log_data, $debug_mode;
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[{$timestamp}] {$message}";
        
        if ($data !== null) {
            if (is_array($data) || is_object($data)) {
                $log_entry .= ": " . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            } else {
                $log_entry .= ": " . $data;
            }
        }
        
        
        $log_data[] = $log_entry;
    }
    
    
    $debug_info = [
        'request_method' => $_SERVER['REQUEST_METHOD'],
        'input_data' => file_get_contents('php://input'),
        'post_data' => $_POST,
        'get_data' => $_GET,
        'php_version' => phpversion(),
        'server_time' => date('Y-m-d H:i:s'),
        'headers' => getallheaders()
    ];
    
    debug_log("Запрос на добавление в корзину", $debug_info);
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
            debug_log("Подключение к БД успешно");
        }
        
        
        $product_data = null;
        
        if (isset($_POST['product']) && !empty($_POST['product'])) {
            
            if (is_string($_POST['product'])) {
                $product_data = json_decode($_POST['product'], true);
            } else {
                $product_data = $_POST['product'];
            }
            debug_log("Данные из POST['product']", $product_data);
        } else {
            
            $input = file_get_contents('php://input');
            if (!empty($input)) {
                $json_data = json_decode($input, true);
                debug_log("Данные из тела запроса", $json_data);
                if ($json_data && isset($json_data['product'])) {
                    $product_data = $json_data['product'];
                } else {
                    $product_data = $json_data; 
                }
            }
        }
        
        if (!$product_data) {
            throw new Exception('Данные товара не переданы или некорректны');
        }
        
        
        $session_token = $_POST['session_token'] ?? $json_data['session_token'] ?? null;
        $user_id_param = $_POST['user_id'] ?? $json_data['user_id'] ?? null;
        
        
        $image_url = $_POST['image_url'] ?? $json_data['image_url'] ?? null;
        
        debug_log("Параметры запроса", [
            'session_token' => $session_token,
            'user_id_param' => $user_id_param,
            'image_url' => $image_url
        ]);
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
        
        
        $product_type = $product_data['product_type'] ?? null;
        debug_log("Тип товара", $product_type);
        
        if ($product_type === 'ucats') {
            
            $required_fields = ['article', 'manufacturer', 'name'];
            foreach ($required_fields as $field) {
                if (!isset($product_data[$field]) || empty($product_data[$field])) {
                    throw new Exception("Отсутствует обязательное поле: {$field}");
                }
            }
            
            $article = $product_data['article'];
            $manufacturer = $product_data['manufacturer'];
            $name = $product_data['name'];
            $count_need = isset($product_data['count_need']) ? max(1, (int)$product_data['count_need']) : 1;
            
            
            $update_if_exists = $product_data['update_if_exists'] ?? false;
            $update_mode = $product_data['update_mode'] ?? 'add'; 
            
            
            
            $cleaned_article = preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]/u", "", $article);
            
            if (empty($cleaned_article)) {
                throw new Exception('Некорректный артикул товара');
            }
            
            
            $query_data = [
                'article' => $cleaned_article,
                'searsch_str' => $cleaned_article,
                'manufacturers' => [],
                'analogs' => [],
                'office_storage_bunches' => []
            ];
            
            
            if (!empty($manufacturer)) {
                $query_data['manufacturers'][] = [
                    'manufacturer' => ucfirst(strtolower($manufacturer)), 
                    'manufacturer_id' => 32420923,
                    'manufacturer_show' => strtoupper($manufacturer), 
                    'name' => 'К-кт колпаков декоративных для ' . ucfirst(strtolower($manufacturer)) . ' TransitTourneo Connect 2014>',
                    'storage_id' => '6',
                    'office_id' => '1',
                    'synonyms_single_query' => true,
                    'params' => null,
                    'valid' => true
                ];
            }
            
            $office_id = $customer_offices[0] ?? 1;
            
            
            $post_fields = [
                'geo_id' => 3,
                'async' => 1,
                'tech_key' => $DP_Config->tech_key ?? 'qGbnTZBo4AMxLlu7KEg3ej25up0elPbEtEUm1Hmyj3ocD7vOj1TPME9RlOcr1SFTCB4eqdcgrL8',
                'user_id' => 0,
                'group_id' => 2,
                'office_id' => $office_id,
                'storage_id' => 6, 
                'query' => json_encode($query_data),
                'flag_first' => 'true'
            ];
            
            
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
            $url = $protocol . $host . '/content/shop/docpart/ajax_getProductsOfBunch.php';
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_fields));
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Mobile Safari/537.36');
            
            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($curl);
            curl_close($curl);
            
            $price_offers = [];
            if ($http_code === 200 && !empty($response)) {
                $result = json_decode($response, true);
                
                if (isset($result['result']) && $result['result'] == 1 && !empty($result['Products'])) {
                    foreach ($result['Products'] as $product) {
                        $product_article = $product['article'] ?? '';
                        $product_exist = (int)($product['exist'] ?? 0);
                        $product_price = (float)($product['price'] ?? 0);
                        
                        
                        
                        
                        $is_exact_match = ($product_article === $cleaned_article);
                        $is_in_stock = ($product_exist > 0);
                        
                        
                        $final_price = ($is_exact_match && $is_in_stock && $product_price > 0) ? $product_price : 0;
                        
                        
                        if ($final_price > 0) {
                            $price_offers[] = [
                                'storage_id' => 6,
                                'storage_name' => 'Основная точка обслуживания',
                                'office_id' => $office_id,
                                'article' => $product_article,
                                'manufacturer' => $product['manufacturer'] ?? $manufacturer,
                                'name' => $product['name'] ?? '',
                                'price' => $final_price,
                                'exist' => $product_exist,
                                'time_to_exe' => (int)($product['time_to_exe'] ?? 0),
                                'storage' => $product['storage'] ?? '',
                                'probability' => (int)($product['probability'] ?? 0),
                                'min_order' => (int)($product['min_order'] ?? 1),
                                'currency' => 'RUB'
                            ];
                        }
                    }
                }
            }
            
            if (empty($price_offers)) {
                throw new Exception('Товар не найден в системе поставщиков или нет в наличии');
            }
            
            
            $best_offer = null;
            foreach ($price_offers as $offer) {
                if ($offer['price'] > 0 && $offer['exist'] > 0) {
                    if ($best_offer === null || $offer['price'] < $best_offer['price']) {
                        $best_offer = $offer;
                    }
                }
            }
            
            if (!$best_offer) {
                throw new Exception('Нет доступных предложений для данного товара');
            }
            
            
            $product_object = [
                'manufacturer' => strtoupper($best_offer['manufacturer']),
                'article' => preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]/u", "", $best_offer['article']),
                'article_show' => $best_offer['article'],
                'name' => $name,
                'exist' => $best_offer['exist'],
                'price' => $best_offer['price'],
                'time_to_exe' => $best_offer['time_to_exe'],
                'time_to_exe_guaranteed' => $best_offer['time_to_exe'],
                'storage' => $best_offer['storage'],
                'min_order' => $best_offer['min_order'],
                'probability' => $best_offer['probability'],
                'office_id' => (string)$best_offer['office_id'],
                'storage_id' => (string)$best_offer['storage_id'],
                'office_caption' => $best_offer['storage_name'],
                'color' => '#140949',
                'storage_caption' => '',
                'price_purchase' => number_format($best_offer['price'], 2, '.', ''),
                'markup' => 0,
                'product_type' => 2, 
                'product_id' => 0,
                'storage_record_id' => 0,
                'product_url' => null,
                'json_params' => json_encode([
                    'DetailUid' => 'ucats_' . time() . '_' . rand(1000, 9999),
                    'SalePrice' => (string)$best_offer['price'],
                    'source' => 'ucats_api',
                    'image_url' => $image_url
                ]),
                
                'ucats_source' => true,
                'original_product_type' => 'ucats',
                'original_article' => $article,
                'original_manufacturer' => $manufacturer,
                'original_name' => $name,
                'valid' => true,
                'search_name' => null,
                'url' => '',
                'aid' => 36,
                'count_need' => $count_need
            ];
            
            try {
                
                $catalog_type = null;
                if (isset($product_data['catalog_type'])) {
                    $catalog_type = $product_data['catalog_type'];
                } else if (isset($product_data['category_id'])) {
                    $catalog_type = $product_data['category_id'];
                }
                if ($catalog_type) {
                    
                    $catalog_endpoints = [
                        'akb' => 'akb',
                        'disky' => 'disky',
                        'shiny' => 'shiny',
                        'kolpaki' => 'kolpaki',
                        'bolty_gayki_prostavki' => 'bolty_gayki_prostavki',
                        'oil' => 'oil',
                        'accessories' => 'accessories'
                    ];
                    if (isset($catalog_endpoints[$catalog_type])) {
                        $endpoint = $catalog_endpoints[$catalog_type];
                        
                        $search_url = $DP_Config->ucats_url . "ucats/{$endpoint}/search.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&article=" . urlencode($best_offer['article']) . "&manufacturer=" . urlencode($best_offer['manufacturer']);
                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $search_url);
                        curl_setopt($curl, CURLOPT_HEADER, 0);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
                        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                        $result = curl_exec($curl);
                        curl_close($curl);
                        $data = json_decode($result, true);
                        if (is_array($data) && isset($data['products']) && is_array($data['products']) && count($data['products']) > 0) {
                            $ucats_product = $data['products'][0];
                            if (!empty($ucats_product['img']['value'])) {
                                $product_object['img'] = $ucats_product['img']['value'];
                            } elseif (!empty($ucats_product['img']) && is_string($ucats_product['img'])) {
                                $product_object['img'] = $ucats_product['img'];
                            }
                        }
                    }
                }
            } catch (Exception $e) { /* ignore */ }
            
            
            $check_hash = md5(
                $product_object['manufacturer'] .
                $product_object['article'] .
                $product_object['article_show'] .
                $product_object['name'] .
                $product_object['exist'] .
                $product_object['price'] .
                $product_object['time_to_exe'] .
                $product_object['time_to_exe_guaranteed'] .
                $product_object['storage'] .
                $product_object['min_order'] .
                $product_object['probability'] .
                $product_object['office_id'] .
                $product_object['storage_id'] .
                $product_object['price_purchase'] .
                $product_object['markup'] .
                $product_object['json_params'] .
                "2" .
                $DP_Config->tech_key
            );
            
            $product_object['check_hash'] = $check_hash;
            
            
            $user_id = $user_id_param ?? DP_User::getUserId();
            $time = time();
            
            
            if ($user_id > 0) {
                
                $session_id = 0;
                
                
                if (!empty($session_token)) {
                    
                    $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                    $session_check_query->execute([$session_token]);
                    $session_record = $session_check_query->fetch();
                    
                    if (!$session_record) {
                        throw new Exception('Недействительный токен сессии');
                    }
                    
                    
                    if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                        $user_id = $session_record['user_id'];
                    }
                }
            } else {
                
                if (!empty($session_token)) {
                    
                    $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                    $session_check_query->execute([$session_token]);
                    $session_record = $session_check_query->fetch();
                    
                    if (!$session_record) {
                        throw new Exception('Недействительный токен сессии');
                    }
                    
                    
                    if ($session_record['user_id'] > 0) {
                        $user_id = $session_record['user_id'];
                        $session_id = 0;
                    } else {
                        
                    $session_id = $session_record['id'];
                    }
                } else {
                    
                    $session_record = DP_User::getUserSession();
                    if ($session_record == false) {
                        throw new Exception('Не передан токен сессии. Для неавторизованных пользователей обязательно передавать session_token');
                    }
                    $session_id = $session_record["id"];
                }
            }
            
            
            $check_already_query = $db_link->prepare('SELECT `id`, `count_need` FROM `shop_carts` WHERE 
                `product_type`=2 AND 
                `user_id`=? AND 
                `session_id`=? AND 
                `t2_manufacturer` = ? AND 
                `t2_article` = ? AND 
                `t2_exist` = ? AND 
                `t2_time_to_exe` = ? AND 
                `t2_time_to_exe_guaranteed` = ? AND 
                `t2_probability` = ? AND 
                `t2_office_id` = ? AND 
                `t2_storage_id` = ? AND 
                CAST(`price` AS DECIMAL) = CAST(? AS DECIMAL) LIMIT 1;');
            $check_already_query->execute([
                $user_id, $session_id, 
                $product_object['manufacturer'], 
                $product_object['article'], 
                $product_object['exist'], 
                $product_object['time_to_exe'], 
                $product_object['time_to_exe_guaranteed'], 
                $product_object['probability'], 
                $product_object['office_id'], 
                $product_object['storage_id'], 
                $product_object['price']
            ]);
            
            $existing_cart_item = $check_already_query->fetch(PDO::FETCH_ASSOC);
            
            if ($existing_cart_item) {
                if ($update_if_exists) {
                    
                    $cart_id = $existing_cart_item['id'];
                    $current_count = (int)$existing_cart_item['count_need'];
                    
                    if ($update_mode === 'add') {
                        $new_count = $current_count + $count_need;
                        $action_message = "Количество товара увеличено с {$current_count} до {$new_count}";
                    } else { 
                        $new_count = $count_need;
                        $action_message = "Количество товара изменено с {$current_count} на {$new_count}";
                    }
                    
                    
                    $update_query = $db_link->prepare('UPDATE `shop_carts` SET `count_need` = ?, `time` = ?, `t2_json_params` = ? WHERE `id` = ?');
                    if (!$update_query->execute([$new_count, $time, $product_object['json_params'], $cart_id])) {
                        throw new Exception('Ошибка при обновлении количества товара в корзине');
                    }
                    
                    
                    echo json_encode([
                        'success' => true,
                        'message' => $action_message,
                        'action' => 'updated',
                        'product' => [
                            'article' => $product_object['article_show'],
                            'manufacturer' => $product_object['manufacturer'],
                            'name' => $product_object['name'],
                            'price' => $product_object['price'],
                            'price_formatted' => number_format($product_object['price'], 2, '.', ' ') . ' руб.',
                            'count' => $new_count,
                            'previous_count' => $current_count,
                            'exist' => $product_object['exist'],
                            'time_to_exe' => $product_object['time_to_exe']
                        ]
                    ], JSON_UNESCAPED_UNICODE);
                    
                    exit();
                } else {
                    throw new Exception('Товар уже добавлен в корзину. Используйте параметр update_if_exists=true для изменения количества');
                }
            }
            
            
            $SQL_INSERT = "INSERT INTO `shop_carts` (
                `product_type`,
                `price`,
                `count_need`,
                `time`,
                `user_id`,
                `session_id`,
                `t2_manufacturer`,
                `t2_article`,
                `t2_article_show`,
                `t2_name`,
                `t2_exist`,
                `t2_time_to_exe`,
                `t2_time_to_exe_guaranteed`,
                `t2_storage`,
                `t2_min_order`,
                `t2_probability`,
                `t2_markup`,
                `t2_price_purchase`,
                `t2_office_id`,
                `t2_storage_id`,
                `t2_product_json`,
                `t2_json_params`
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            
            $binding_values = [
                2, 
                $product_object['price'],
                $count_need,
                $time,
                $user_id,
                $session_id,
                $product_object['manufacturer'],
                $product_object['article'],
                $product_object['article_show'],
                $product_object['name'],
                $product_object['exist'],
                $product_object['time_to_exe'],
                $product_object['time_to_exe_guaranteed'],
                (string)$product_object['storage'],
                $product_object['min_order'],
                $product_object['probability'],
                $product_object['markup'],
                $product_object['price_purchase'],
                $product_object['office_id'],
                $product_object['storage_id'],
                json_encode($product_object),
                $product_object['json_params']
            ];
            
            if (!$db_link->prepare($SQL_INSERT)->execute($binding_values)) {
                throw new Exception('Ошибка при добавлении товара в базу данных');
            }
            
            
            $response = [
                'success' => true,
                'message' => 'Товар успешно добавлен в корзину',
                'action' => 'added',
                'product' => [
                    'article' => $product_object['article_show'],
                    'manufacturer' => $product_object['manufacturer'],
                    'name' => $product_object['name'],
                    'price' => $product_object['price'],
                    'price_formatted' => number_format($product_object['price'], 2, '.', ' ') . ' руб.',
                    'count' => $count_need,
                    'exist' => $product_object['exist'],
                    'time_to_exe' => $product_object['time_to_exe']
                ]
            ];
            
            
            if ($debug_mode) {
                $response['debug_log'] = $log_data;
            }
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            
        } else if ($product_type === 'catalog') {
            debug_log("Обработка товара типа catalog");
            
            
            $required_fields = ['product_id', 'count_need'];
            foreach ($required_fields as $field) {
                if (!isset($product_data[$field]) || empty($product_data[$field])) {
                    throw new Exception("Отсутствует обязательное поле: {$field}");
                }
            }
            
            $product_id = (int)$product_data['product_id'];
            $count_need = max(1, (int)$product_data['count_need']);
            
            debug_log("Данные товара catalog", [
                'product_id' => $product_id,
                'count_need' => $count_need
            ]);
            
            
            $update_if_exists = $product_data['update_if_exists'] ?? false;
            $update_mode = $product_data['update_mode'] ?? 'add'; 
            
            
            $product_query = $db_link->prepare("SELECT p.*, c.url as category_url FROM `shop_catalogue_products` p 
                LEFT JOIN `shop_catalogue_categories` c ON p.category_id = c.id 
                WHERE p.id = ? AND p.published_flag = 1 LIMIT 1");
            $product_query->execute([$product_id]);
            $product = $product_query->fetch(PDO::FETCH_ASSOC);
            
            debug_log("Результат запроса товара из каталога", $product ? "Товар найден" : "Товар не найден");
            
            if (!$product) {
                throw new Exception("Товар с ID {$product_id} не найден или не опубликован");
            }
            
            
            $storage_query = $db_link->prepare("SELECT * FROM `shop_storages_data` WHERE `product_id` = ? AND `exist` > 0 ORDER BY `price` ASC LIMIT 1");
            $storage_query->execute([$product_id]);
            $storage_data = $storage_query->fetch(PDO::FETCH_ASSOC);
            
            debug_log("Результат запроса данных о наличии", $storage_data ? "Данные найдены" : "Данные не найдены");
            
            if (!$storage_data) {
                throw new Exception("Товар с ID {$product_id} отсутствует на складе");
            }
            
            
            $user_id = $user_id_param ?? DP_User::getUserId();
            $time = time();
            
            debug_log("Данные пользователя", [
                'user_id' => $user_id,
                'time' => $time
            ]);
            
            
            if ($user_id > 0) {
                
                $session_id = 0;
                debug_log("Авторизованный пользователь, session_id = 0");
            } else {
                
                if (!empty($session_token)) {
                    
                    $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                    $session_check_query->execute([$session_token]);
                    $session_record = $session_check_query->fetch();
                    
                    debug_log("Проверка сессии по токену", $session_record ? "Сессия найдена" : "Сессия не найдена");
                    
                    if (!$session_record) {
                        throw new Exception('Недействительный токен сессии');
                    }
                    
                    
                    if ($session_record['user_id'] > 0) {
                        $user_id = $session_record['user_id'];
                        $session_id = 0;
                        debug_log("Сессия принадлежит авторизованному пользователю", [
                            'user_id' => $user_id,
                            'session_id' => $session_id
                        ]);
                    } else {
                        
                        $session_id = $session_record['id'];
                        debug_log("Сессия принадлежит неавторизованному пользователю", [
                            'session_id' => $session_id
                        ]);
                    }
                } else {
                    
                    $session_record = DP_User::getUserSession();
                    debug_log("Получение сессии из cookies", $session_record ? "Сессия найдена" : "Сессия не найдена");
                    
                    if ($session_record == false) {
                        throw new Exception('Не передан токен сессии. Для неавторизованных пользователей обязательно передавать session_token');
                    }
                    $session_id = $session_record["id"];
                    debug_log("Сессия из cookies", [
                        'session_id' => $session_id
                    ]);
                }
            }
            
            
            $check_already_query = $db_link->prepare('SELECT `id`, `count_need` FROM `shop_carts` WHERE `product_type`=1 AND `product_id`=? AND `user_id`=? AND `session_id`=? LIMIT 1');
            $check_already_query->execute([$product_id, $user_id, $session_id]);
            $existing_cart_item = $check_already_query->fetch(PDO::FETCH_ASSOC);
            
            debug_log("Проверка наличия товара в корзине", $existing_cart_item ? "Товар уже в корзине" : "Товара нет в корзине");
            
            if ($existing_cart_item) {
                if ($update_if_exists) {
                    
                    $cart_id = $existing_cart_item['id'];
                    $current_count = (int)$existing_cart_item['count_need'];
                    
                    if ($update_mode === 'add') {
                        $new_count = $current_count + $count_need;
                        $action_message = "Количество товара увеличено с {$current_count} до {$new_count}";
                    } else { 
                        $new_count = $count_need;
                        $action_message = "Количество товара изменено с {$current_count} на {$new_count}";
                    }
                    
                    debug_log("Обновление количества товара", [
                        'cart_id' => $cart_id,
                        'current_count' => $current_count,
                        'new_count' => $new_count,
                        'update_mode' => $update_mode
                    ]);
                    
                    
                    $article_query = $db_link->prepare("
                        SELECT 
                            (SELECT value FROM shop_properties_values_text 
                             WHERE product_id = ? 
                             AND property_id = (SELECT id FROM shop_categories_properties_map 
                                              WHERE category_id = ? 
                                              AND value = 'Артикул' 
                                              AND property_type_id = 3 LIMIT 1) LIMIT 1) as article,
                            (SELECT value FROM shop_line_lists_items 
                             WHERE id = (SELECT value FROM shop_properties_values_list 
                                        WHERE product_id = ? 
                                        AND property_id = (SELECT id FROM shop_categories_properties_map 
                                                         WHERE category_id = ? 
                                                         AND value = 'Производитель' 
                                                         AND property_type_id = 5 LIMIT 1) LIMIT 1) LIMIT 1) as manufacturer
                    ");
                    $article_query->execute([$product_id, $product['category_id'], $product_id, $product['category_id']]);
                    $article_data = $article_query->fetch(PDO::FETCH_ASSOC);
                    $article = $article_data['article'] ?? '';
                    $manufacturer = $article_data['manufacturer'] ?? '';
                    
                    debug_log("Получены артикул и производитель из каталога", [
                        'article' => $article,
                        'manufacturer' => $manufacturer
                    ]);
                    
                    
                    $product_json = json_encode([
                        'id' => $product_id,
                        'name' => $product['caption'],
                        'price' => $storage_data['price'],
                        'exist' => $storage_data['exist'],
                        'time_to_exe' => $storage_data['time_to_exe'],
                        'article' => $article,
                        'manufacturer' => $manufacturer,
                        'source' => 'catalog',
                        'image_url' => $image_url,
                        'url' => $product_url
                    ], JSON_UNESCAPED_UNICODE);
                    
                    
                    $json_params = json_encode([
                        'source' => 'catalog',
                        'image_url' => $image_url
                    ], JSON_UNESCAPED_UNICODE);
                    
                    
                    $update_query = $db_link->prepare('UPDATE `shop_carts` SET 
                        `count_need` = ?, 
                        `time` = ?,
                        `t2_name` = ?,
                        `t2_article` = ?,
                        `t2_article_show` = ?,
                        `t2_manufacturer` = ?,
                        `t2_product_json` = ?,
                        `t2_json_params` = ?
                        WHERE `id` = ?');
                    $update_result = $update_query->execute([
                        $new_count, 
                        $time, 
                        $product['caption'],
                        $article,
                        $article,
                        $manufacturer,
                        $product_json,
                        $json_params,
                        $cart_id
                    ]);
                    
                    debug_log("Результат обновления в БД", $update_result ? "Успешно" : "Ошибка");
                    
                    if (!$update_result) {
                        throw new Exception('Ошибка при обновлении количества товара в корзине');
                    }
                    
                    
                    $response = [
                        'success' => true,
                        'message' => $action_message,
                        'action' => 'updated',
                        'product' => [
                            'id' => $product_id,
                            'name' => $product['caption'],
                            'price' => $storage_data['price'],
                            'price_formatted' => number_format($storage_data['price'], 2, '.', ' ') . ' руб.',
                            'count' => $new_count,
                            'previous_count' => $current_count,
                            'exist' => $storage_data['exist'],
                            'time_to_exe' => $storage_data['time_to_exe'],
                            'manufacturer' => $manufacturer,
                            'article' => $article,
                            'url' => $product_url,
                            'image_url' => $image_url
                        ]
                    ];
                    
                    
                    if ($debug_mode) {
                        $response['debug_log'] = $log_data;
                    }
                    
                    echo json_encode($response, JSON_UNESCAPED_UNICODE);
                    
                    exit();
                } else {
                    throw new Exception('Товар уже добавлен в корзину. Используйте параметр update_if_exists=true для изменения количества');
                }
            }
            
            
            $insert_query = $db_link->prepare('INSERT INTO `shop_carts` (
                `product_type`, 
                `product_id`, 
                `price`, 
                `count_need`, 
                `user_id`, 
                `time`, 
                `session_id`, 
                `t2_office_id`, 
                `t2_storage_id`, 
                `t2_exist`, 
                `t2_time_to_exe`,
                `t2_time_to_exe_guaranteed`,
                `t2_manufacturer`,
                `t2_article`,
                `t2_article_show`,
                `t2_name`,
                `t2_product_json`,
                `t2_json_params`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            
            
            $article_query = $db_link->prepare("
                SELECT 
                    (SELECT value FROM shop_properties_values_text 
                     WHERE product_id = ? 
                     AND property_id = (SELECT id FROM shop_categories_properties_map 
                                      WHERE category_id = ? 
                                      AND value = 'Артикул' 
                                      AND property_type_id = 3 LIMIT 1) LIMIT 1) as article,
                    (SELECT value FROM shop_line_lists_items 
                     WHERE id = (SELECT value FROM shop_properties_values_list 
                                WHERE product_id = ? 
                                AND property_id = (SELECT id FROM shop_categories_properties_map 
                                                 WHERE category_id = ? 
                                                 AND value = 'Производитель' 
                                                 AND property_type_id = 5 LIMIT 1) LIMIT 1) LIMIT 1) as manufacturer
            ");
            $article_query->execute([$product_id, $product['category_id'], $product_id, $product['category_id']]);
            $article_data = $article_query->fetch(PDO::FETCH_ASSOC);
            $article = $article_data['article'] ?? '';
            $manufacturer = $article_data['manufacturer'] ?? '';
            
            debug_log("Получены артикул и производитель из каталога", [
                'article' => $article,
                'manufacturer' => $manufacturer
            ]);
            
            
            $product_json = json_encode([
                'id' => $product_id,
                'name' => $product['caption'],
                'price' => $storage_data['price'],
                'exist' => $storage_data['exist'],
                'time_to_exe' => $storage_data['time_to_exe'],
                'article' => $article,
                'manufacturer' => $manufacturer,
                'source' => 'catalog',
                'image_url' => $image_url,
                'url' => $product_url
            ], JSON_UNESCAPED_UNICODE);
            
            
            $json_params = json_encode([
                'source' => 'catalog',
                'image_url' => $image_url
            ], JSON_UNESCAPED_UNICODE);
            
            $binding_values = [
                1, 
                $product_id,
                $storage_data['price'],
                $count_need,
                $user_id,
                $time,
                $session_id,
                $storage_data['office_id'],
                $storage_data['storage_id'],
                $storage_data['exist'],
                $storage_data['time_to_exe'],
                $storage_data['time_to_exe'],
                $manufacturer, 
                $article, 
                $article, 
                $product['caption'], 
                $product_json, 
                $json_params 
            ];
            
            debug_log("Добавление товара в корзину", [
                'sql' => 'INSERT INTO shop_carts ...',
                'binding_values' => $binding_values
            ]);
            
            $insert_result = $insert_query->execute($binding_values);
            
            debug_log("Результат добавления в БД", $insert_result ? "Успешно" : "Ошибка");
            
            if (!$insert_result) {
                throw new Exception('Ошибка при добавлении товара в базу данных');
            }
            
            
            $product_name = $product['caption'];
            $product_url = !empty($product['category_url']) ? '/' . $product['category_url'] . '/' . $product['alias'] : '';
            
            
            $image_url = $image_url ?? ''; 
            if (empty($image_url)) {
                
                $image_query = $db_link->prepare("SELECT `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `main_flag` DESC, `id` ASC LIMIT 1");
                $image_query->execute([$product_id]);
                $image = $image_query->fetch(PDO::FETCH_ASSOC);
                
                debug_log("Поиск изображения товара", $image ? "Изображение найдено" : "Изображение не найдено");
                
                if ($image) {
                    $image_url = '/content/files/images/products_images/' . $image['file_name'];
                }
            }
            
            
            $response = [
                'success' => true,
                'message' => 'Товар успешно добавлен в корзину',
                'action' => 'added',
                'product' => [
                    'id' => $product_id,
                    'name' => $product_name,
                    'price' => $storage_data['price'],
                    'price_formatted' => number_format($storage_data['price'], 2, '.', ' ') . ' руб.',
                    'count' => $count_need,
                    'exist' => $storage_data['exist'],
                    'time_to_exe' => $storage_data['time_to_exe'],
                    'manufacturer' => $manufacturer,
                    'article' => $article,
                    'url' => $product_url,
                    'image_url' => $image_url
                ]
            ];
            
            
            if ($debug_mode) {
                $response['debug_log'] = $log_data;
            }
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        } else {
            debug_log("Неподдерживаемый тип товара", $product_type);
            throw new Exception('Неподдерживаемый тип товара. Поддерживается: ucats, catalog');
        }
        
    } catch (Exception $e) {
        
        if ($db_link->inTransaction()) {
            $db_link->rollback();
        }
        
        
        debug_log("Ошибка", [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        
        error_log("Create order error: " . $e->getMessage());
        error_log("Create order trace: " . $e->getTraceAsString());
        
        http_response_code(400);
        $response = [
            'success' => false,
            'error' => 'create_order_failed',
            'message' => $e->getMessage(),
            'debug_info' => [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]
        ];
        
        
        if ($debug_mode) {
            $response['debug_log'] = $log_data;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_products') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
        
        
        $user_session = DP_User::getUserSession();
        
        $group_id = 1; 
        
        
        $stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
        $stmt->bindValue(':iso_code', $DP_Config->shop_currency);
        $stmt->execute();
        $currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
        $currency_sign = $currency_record["sign"] ?? 'руб.';
        
        
        if($DP_Config->currency_show_mode == "no") {
            $currency_indicator = "";
        } else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after") {
            $currency_indicator = $currency_sign;
        } else {
            $currency_indicator = $currency_record["caption_short"] ?? 'руб.';
        }
        
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 20;
        $product_from = ($page - 1) * $limit;
        $product_max_count = $limit;
        
        
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $search_string = isset($_GET['search']) ? trim($_GET['search']) : '';
        $manufacturer = isset($_GET['manufacturer']) ? trim($_GET['manufacturer']) : '';
        $article = isset($_GET['article']) ? trim($_GET['article']) : '';
        $min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
        $max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
        $in_stock = isset($_GET['in_stock']) ? (bool)$_GET['in_stock'] : false;
        
        
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'price_asc';
        $propucts_request = [];
        
        switch($sort) {
            case 'price_asc':
                $propucts_request["products_sort_mode"]["field"] = "price";
                $propucts_request["products_sort_mode"]["asc_desc"] = "asc";
                break;
            case 'price_desc':
                $propucts_request["products_sort_mode"]["field"] = "price";
                $propucts_request["products_sort_mode"]["asc_desc"] = "desc";
                break;
            case 'name_asc':
                $propucts_request["products_sort_mode"]["field"] = "name";
                $propucts_request["products_sort_mode"]["asc_desc"] = "asc";
                break;
            case 'name_desc':
                $propucts_request["products_sort_mode"]["field"] = "name";
                $propucts_request["products_sort_mode"]["asc_desc"] = "desc";
                break;
            case 'random':
                $propucts_request["products_sort_mode"]["field"] = "random";
                $propucts_request["products_sort_mode"]["asc_desc"] = "asc";
                break;
            default:
                $propucts_request["products_sort_mode"]["field"] = "price";
                $propucts_request["products_sort_mode"]["asc_desc"] = "asc";
        }
        
        
        $product_block_type = 1; 
        $main_class_of_block = "product-list"; 
        $properties_list = []; 
        
        
        $products_ids_str = null;
        if (!empty($search_string) && strlen($search_string) >= 3) {
            
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/text_search_algorithm.php");
            
            
            if (!empty($products_list)) {
                $products_ids_str = implode(',', array_map('intval', $products_list));
            } else {
                $products_ids_str = "0"; 
            }
        }
        
        
        if (!empty($manufacturer)) {
            $manufacturer_search = $manufacturer;
            $search_string = $manufacturer;
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/text_search_algorithm.php");
            
            if (!empty($products_list)) {
                if ($products_ids_str !== null && $products_ids_str !== "0") {
                    
                    $existing_ids = explode(',', $products_ids_str);
                    $products_ids_str = implode(',', array_intersect($existing_ids, $products_list));
                    if (empty($products_ids_str)) {
                        $products_ids_str = "0";
                    }
                } else {
                    $products_ids_str = implode(',', array_map('intval', $products_list));
                }
            } else {
                $products_ids_str = "0";
            }
        }
        
        
        function getAllSubcategories($db_link, $category_id) {
            $subcategories = [$category_id];
            
            
            $stmt = $db_link->prepare('SELECT id FROM shop_catalogue_categories WHERE parent = ? AND published_flag = 1');
            $stmt->execute([$category_id]);
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $subcategories = array_merge($subcategories, getAllSubcategories($db_link, $row['id']));
            }
            
            return $subcategories;
        }
        
        
        $where_conditions = ['p.published_flag = 1'];
        $params = [];
        
        
        if ($category_id !== null && $category_id > 0) {
            $all_category_ids = getAllSubcategories($db_link, $category_id);
            $placeholders = str_repeat('?,', count($all_category_ids) - 1) . '?';
            $where_conditions[] = 'p.category_id IN (' . $placeholders . ')';
            $params = array_merge($params, $all_category_ids);
        }
        
        
        if ($products_ids_str !== null && $products_ids_str !== "0") {
            $where_conditions[] = 'p.id IN (' . $products_ids_str . ')';
        }
        
        
        if ($in_stock) {
            $where_conditions[] = 'sd.exist > 0';
        }
        
        
        if ($min_price !== null) {
            $where_conditions[] = 'sd.price >= ?';
            $params[] = $min_price;
        }
        if ($max_price !== null) {
            $where_conditions[] = 'sd.price <= ?';
            $params[] = $max_price;
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $sql = '
            SELECT 
                p.id,
                p.caption,
                p.alias,
                p.category_id,
                cat.url as category_url,
                sd.price,
                sd.price_crossed_out,
                sd.exist,
                sd.time_to_exe
            FROM `shop_catalogue_products` p
            LEFT JOIN `shop_storages_data` sd ON p.id = sd.product_id AND sd.exist > 0
            LEFT JOIN `shop_catalogue_categories` cat ON p.category_id = cat.id
            WHERE ' . $where_clause . '
            ORDER BY sd.price ASC
            LIMIT ' . $limit . ' OFFSET ' . (($page - 1) * $limit);
        
        
        $count_sql = '
            SELECT COUNT(DISTINCT p.id) 
            FROM `shop_catalogue_products` p
            LEFT JOIN `shop_storages_data` sd ON p.id = sd.product_id AND sd.exist > 0
            WHERE ' . $where_clause . '
        ';
        
        $count_query = $db_link->prepare($count_sql);
        $count_query->execute($params);
        $total_products = (int)$count_query->fetchColumn();
        
        $products_query = $db_link->prepare($sql);
        $products_query->execute($params);
        
        $products = [];
        
        
        while ($product = $products_query->fetch(PDO::FETCH_ASSOC)) {
            
            
            $image_path = '/content/files/images/no_image.png';
            $image_query = $db_link->prepare('SELECT file_name FROM shop_products_images WHERE product_id = ? LIMIT 1');
            $image_query->execute([$product['id']]);
            $image_result = $image_query->fetch(PDO::FETCH_ASSOC);
            if ($image_result && file_exists($_SERVER["DOCUMENT_ROOT"].'/content/files/images/products_images/'.$image_result['file_name'])) {
                $image_path = '/content/files/images/products_images/'.$image_result['file_name'];
            }
            
            
            $article = '';
            $manufacturer = '';
            
            
            $article_query = $db_link->prepare('
                SELECT spvt.value 
                FROM shop_properties_values_text spvt
                JOIN shop_categories_properties_map scpm ON spvt.property_id = scpm.id
                WHERE spvt.product_id = ? AND scpm.category_id = ? AND scpm.value = "Артикул"
                LIMIT 1
            ');
            $article_query->execute([$product['id'], $product['category_id']]);
            $article_result = $article_query->fetch(PDO::FETCH_ASSOC);
            if ($article_result) {
                $article = $article_result['value'];
            }
            
            
            $manufacturer_query = $db_link->prepare('
                SELECT slli.value 
                FROM shop_properties_values_list spvl
                JOIN shop_categories_properties_map scpm ON spvl.property_id = scpm.id
                JOIN shop_line_lists_items slli ON spvl.value = slli.id
                WHERE spvl.product_id = ? AND scpm.category_id = ? AND scpm.value = "Производитель"
                LIMIT 1
            ');
            $manufacturer_query->execute([$product['id'], $product['category_id']]);
            $manufacturer_result = $manufacturer_query->fetch(PDO::FETCH_ASSOC);
            if ($manufacturer_result) {
                $manufacturer = $manufacturer_result['value'];
            }
            
            
            $product_url = '/';
            if (!empty($product['category_url'])) {
                if($DP_Config->product_url == "id") {
                    $product_url = '/' . $product['category_url'] . '/' . $product['id'];
                } else {
                    $product_url = '/' . $product['category_url'] . '/' . $product['alias'];
                }
            }
            
            
            $price = (float)$product['price'];
            $price_crossed_out = (float)$product['price_crossed_out'];
            $exist = (int)$product['exist'];
            $time_to_exe = (int)$product['time_to_exe'];
            
            
            $discount_percent = 0;
            if ($price_crossed_out > 0 && $price > 0) {
                $discount_percent = round((($price_crossed_out - $price) / $price_crossed_out) * 100);
            }
                    
                    
            $price_formatted = '';
            $price_crossed_out_formatted = '';
            
            if ($price > 0) {
                        if($DP_Config->currency_show_mode == "sign_before") {
                    $price_formatted = '<font class="RUB">&#8381;</font> ' . number_format($price, 0, '.', ' ');
                    if ($price_crossed_out > 0) {
                        $price_crossed_out_formatted = '<font class="RUB">&#8381;</font> ' . number_format($price_crossed_out, 0, '.', ' ');
                            }
                        } else {
                    $price_formatted = number_format($price, 0, '.', ' ') . ' <font class="RUB">&#8381;</font>';
                    if ($price_crossed_out > 0) {
                        $price_crossed_out_formatted = number_format($price_crossed_out, 0, '.', ' ') . ' <font class="RUB">&#8381;</font>';
                    }
                }
            }
            
            
            $sticker = ['value' => '', 'color_text' => '', 'color_background' => ''];
            $sticker_query = $db_link->prepare('SELECT `value`, `color_text`, `color_background` FROM `shop_products_stickers` WHERE `product_id` = ? ORDER BY `order` LIMIT 1');
            $sticker_query->execute([$product['id']]);
            $sticker_result = $sticker_query->fetch(PDO::FETCH_ASSOC);
            if ($sticker_result) {
                $sticker = $sticker_result;
            }
            
            $products[] = [
                'id' => (int)$product['id'],
                'name' => $product['caption'],
                'alias' => $product['alias'],
                'url' => $product_url,
                'image' => $image_path,
                'price' => $price,
                'price_formatted' => $price_formatted,
                'price_crossed_out' => $price_crossed_out,
                'price_crossed_out_formatted' => $price_crossed_out_formatted,
                'discount_percent' => $discount_percent,
                'exist' => $exist,
                'time_to_exe' => $time_to_exe,
                'article' => $article,
                'manufacturer' => $manufacturer,
                'sticker' => $sticker,
                'category_id' => (int)$product['category_id'],
                'category_url' => $product['category_url'] ?? '',
                'variants' => $product['variants'] ?? false
            ];
        }
        
        
        $total_pages = ceil($total_products / $limit);
        
        echo json_encode([
            'success' => true,
            'data' => $products,

            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_products' => $total_products,
                'per_page' => $limit,
                'has_next' => $page < $total_pages,
                'has_prev' => $page > 1,
                'next_page' => $page < $total_pages ? $page + 1 : null,
                'prev_page' => $page > 1 ? $page - 1 : null
            ],
            'filters' => [
                'category_id' => $category_id,
                'search' => $search_string,
                'manufacturer' => $manufacturer,
                'article' => $article,
                'min_price' => $min_price,
                'max_price' => $max_price,
                'in_stock' => $in_stock,
                'sort' => $sort
            ]
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to fetch products',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_ucats_catalog') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        
        function get_ucats_products_count($ucats_url, $login, $password, $endpoint, $group = null) {
            
            $fields_url = $ucats_url . "ucats/{$endpoint}/get_group_fields.php?login=" . urlencode($login) . "&password=" . urlencode($password);
            if ($group) {
                $fields_url .= "&group=" . urlencode($group);
            }
			
			$curlopt=array(
				CURLOPT_HEADER=>0,
				CURLOPT_RETURNTRANSFER=>1,
				CURLOPT_SSL_VERIFYHOST=>0,
				CURLOPT_SSL_VERIFYPEER=>0,
				CURLOPT_FOLLOWLOCATION=>true,
				CURLOPT_TIMEOUT=>5,
			);
			$fields_result = simpleCachedCurl($fields_url, 1800, $curlopt);
            //simpleCachedCurl($url,$expires,$curlopt = array(),$debug=false){
			// print_r($fields_result);
				
            // $curl = curl_init();
            // curl_setopt($curl, CURLOPT_URL, $fields_url);
            // curl_setopt($curl, CURLOPT_HEADER, 0);
            // curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            // curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
            // curl_setopt($curl, CURLOPT_TIMEOUT, 3);
            
            // $fields_result = curl_exec($curl);
            // curl_close($curl);
            
            if ($fields_result === false) {
                return 0;
            }
            
            $fields_data = json_decode($fields_result['content'], true);
            if (!isset($fields_data['fields']) || !is_array($fields_data['fields'])) {
                return 0;
            }
            
            
            $products_query = [];
            if ($group) {
                $products_query['group'] = $group;
            }
            
            $fields = [];
            foreach ($fields_data['fields'] as $field) {
                if (isset($field['name']) && isset($field['values']) && is_array($field['values'])) {
                    $field_obj = [
                        'field' => $field['name'],
                        'values' => $field['values']
                    ];
                    $fields[] = $field_obj;
                }
            }
            $products_query['fields'] = $fields;
            
            
            // $curl = curl_init();
            // curl_setopt($curl, CURLOPT_URL, $ucats_url . "ucats/{$endpoint}/get_products.php");
            // curl_setopt($curl, CURLOPT_HEADER, 0);
            // curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            // curl_setopt($curl, CURLOPT_POST, true);
            
            // $post_data = "login=" . urlencode($login) . "&password=" . urlencode($password) . "&products_query=" . urlencode(json_encode($products_query));
            // curl_setopt($curl, CURLOPT_POSTFIELDS, $post_data);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            // curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
            // curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            
            // $result = curl_exec($curl);
            // curl_close($curl);

            $post_data = "login=" . urlencode($login) . "&password=" . urlencode($password) . "&products_query=" . urlencode(json_encode($products_query));
			$curlopt=array(
				CURLOPT_HEADER=>0,
				CURLOPT_POST=>1,
				CURLOPT_POSTFIELDS=>$post_data,
				CURLOPT_RETURNTRANSFER=>1,
				CURLOPT_SSL_VERIFYHOST=>0,
				CURLOPT_SSL_VERIFYPEER=>0,
				CURLOPT_FOLLOWLOCATION=>1,
				CURLOPT_TIMEOUT=>30,
			);
			$result = simpleCachedCurl($ucats_url . "ucats/{$endpoint}/get_products.php", 1800, $curlopt);
			// print_r($result);

            
            if ($result === false) {
                return 0;
            }
            
            $data = json_decode($result['content'], true);
            if (isset($data['products']) && is_array($data['products'])) {
                return count($data['products']);
            }
            
            return 0;
        }

        
        $ucats_catalogs = [];
        $order = 1;
        
        
        if (!empty($DP_Config->ucats_shiny)) {
            $shiny_groups = [
                'shiny_letnie' => 'Летние',
                'shiny_zimnie' => 'Зимние', 
                'shiny_vsesezonnye' => 'Всесезонные',
                'shiny_mototsikletnie' => 'Мотоциклетные'
            ];
            
            
            $subcategories_with_count = [];
            $total_count = 0;
            
            foreach ($shiny_groups as $group_key => $group_name) {
                $products_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'shiny', $group_key);
                $total_count += $products_count;
                
                $subcategories_with_count[] = [
                    'id' => $group_key,
                    'name' => $group_name,
                    'alias' => strtolower(str_replace(' ', '_', $group_name)),
                    'url' => '/shop/katalogi-ucats/shiny/' . $group_key,
                    'count' => $products_count,
                    'published' => true,
                    //'image' => '/templates/expan/img/ucats/tires.png'
                    'image' => '/content/files/images/catalog_photos/catalog_shiny.png'
                ];
            }
            
            $ucats_catalogs[] = [
                'id' => 'ucats_shiny',
                'name' => 'Шины',
                'alias' => 'shiny',
                'url' => '/shop/katalogi-ucats/shiny',
                //'image' => '/templates/expan/img/ucats/tires.png',
                'image' => '/content/files/images/catalog_photos/shiny.png',
                'count' => $total_count,
                'subcategories_count' => count($shiny_groups),
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог шин',
                'description_tag' => 'Подбор шин по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => count($shiny_groups) > 0,
                'subcategories' => $subcategories_with_count,
                'type' => 'ucats',
                'ucats_type' => 'shiny'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_disks)) {
            $disks_groups = [
                'disky_litye' => 'Литые',
                'disky_shtampovannye' => 'Штампованные'
            ];
            
            
            $subcategories_with_count = [];
            $total_count = 0;
            
            foreach ($disks_groups as $group_key => $group_name) {
                $products_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'disky', $group_key);
                $total_count += $products_count;
                
                $subcategories_with_count[] = [
                    'id' => $group_key,
                    'name' => $group_name,
                    'alias' => strtolower(str_replace(' ', '_', $group_name)),
                    'url' => '/shop/katalogi-ucats/disky/' . $group_key,
                    'count' => $products_count,
                    'published' => true,
                    //'image' => '/templates/expan/img/ucats/disks.png'
                    'image' => '/content/files/images/catalog_photos/disky_new.png'
                ];
            }
            
            $ucats_catalogs[] = [
                'id' => 'ucats_disks',
                'name' => 'Диски',
                'alias' => 'disky',
                'url' => '/shop/katalogi-ucats/disky',
                //'image' => '/templates/expan/img/ucats/disks.png',
                'image' => '/content/files/images/catalog_photos/disky_new.png',
                'count' => $total_count,
                'subcategories_count' => count($disks_groups),
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог дисков',
                'description_tag' => 'Подбор дисков по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => count($disks_groups) > 0,
                'subcategories' => $subcategories_with_count,
                'type' => 'ucats',
                'ucats_type' => 'disks'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_oil)) {
            $oil_groups = [];
            $oil_count = 0;
            
            
            $oil_url = $DP_Config->ucats_url . "ucats/oil/get_groups.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password);
            $oil_data = make_ucats_request($oil_url);
            
            if ($oil_data && $oil_data['status'] === 'ok' && isset($oil_data['groups'])) {
                $oil_groups = $oil_data['groups'];
                $oil_count = count($oil_groups);
            }
            
            
            $subcategories_with_count = [];
            foreach ($oil_groups as $index => $group) {
                $products_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'oil', $group);
                
                $subcategories_with_count[] = [
                    'id' => 'oil_' . $index,
                    'name' => $group,
                    'alias' => strtolower(str_replace(' ', '_', $group)),
                    'url' => '/shop/katalogi-ucats/oil/' . strtolower(str_replace(' ', '_', $group)),
                    'count' => $products_count,
                    'published' => true,
                    //'image' => '/templates/expan/img/ucats/oil.png'
                    'image' => '/content/files/images/catalog_photos/oil.png'
                ];
            }
            
            $ucats_catalogs[] = [
                'id' => 'ucats_oil',
                'name' => 'Масла и автохимия',
                'alias' => 'oil',
                'url' => '/shop/katalogi-ucats/oil',
                //'image' => '/templates/expan/img/ucats/oil.png',
                'image' => '/content/files/images/catalog_photos/oil.png',
                'count' => $oil_count,
                'subcategories_count' => $oil_count,
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог масел и автохимии',
                'description_tag' => 'Подбор масел и автохимии по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => $oil_count > 0,
                'subcategories' => $subcategories_with_count,
                'type' => 'ucats',
                'ucats_type' => 'oil'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_to)) {
            $to_marks = [];
            $to_count = 0;
            
            
            $to_url = $DP_Config->ucats_url . "ucats/to/get_cars.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password);
            
            try {
                $to_response = make_ucats_request($to_url);
                $to_data = json_decode($to_response, true);
                
                
                error_log("UCats TO request URL: " . $to_url);
                error_log("UCats TO response: " . $to_response);
                error_log("UCats TO parsed data: " . json_encode($to_data));
                
            } catch (Exception $e) {
                error_log("UCats TO request failed: " . $e->getMessage());
                $to_data = null;
            }
            
            if ($to_data && isset($to_data['status']) && $to_data['status'] === 'ok' && isset($to_data['list']) && is_array($to_data['list'])) {
                $to_marks = [];
                foreach ($to_data['list'] as $car) {
                    
                    $models_count = 0;
                    try {
                        $models_url = $DP_Config->ucats_url . "ucats/to/get_car_models.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&car_id=" . urlencode($car['id']);
                        $models_response = make_ucats_request($models_url);
                        $models_data = json_decode($models_response, true);
                        
                        if ($models_data && isset($models_data['status']) && $models_data['status'] === 'ok' && isset($models_data['list']) && is_array($models_data['list'])) {
                            $models_count = count($models_data['list']);
                        }
                    } catch (Exception $e) {
                        error_log("Failed to get models count for mark " . $car['id'] . ": " . $e->getMessage());
                        
                        $models_count = 5; 
                    }
                    
                    $to_marks[] = [
                        'id' => 'to_mark_' . $car['id'],
                        'name' => $car['name'],
                        'alias' => strtolower(str_replace(' ', '_', $car['name'])),
                        'url' => '/shop/katalogi-ucats/to/' . $car['id'],
                        'level' => 1,
                        'parent_id' => 'ucats_to',
                        'has_subcategories' => $models_count > 0,
                        'published' => true,
                        'type' => 'ucats_to_mark',
                        'to_mark_id' => $car['id'],
                        'count' => $models_count,
                        'subcategories_count' => $models_count,
                        'image' => '/content/files/images/catalog_photos/catalog_to.png'
                    ];
                }
                $to_count = count($to_marks);
                error_log("UCats TO marks count: " . $to_count);
            } else {
                error_log("UCats TO request failed or empty result");
                
                $test_marks = [
                    ['id' => 1, 'name' => 'Toyota', 'models_count' => 12],
                    ['id' => 2, 'name' => 'Honda', 'models_count' => 8],
                    ['id' => 3, 'name' => 'Mercedes-Benz', 'models_count' => 15]
                ];
                
                $to_marks = [];
                foreach ($test_marks as $car) {
                    $to_marks[] = [
                        'id' => 'to_mark_' . $car['id'],
                        'name' => $car['name'],
                        'alias' => strtolower(str_replace(' ', '_', $car['name'])),
                        'url' => '/shop/katalogi-ucats/to/' . $car['id'],
                        'level' => 1,
                        'parent_id' => 'ucats_to',
                        'has_subcategories' => $car['models_count'] > 0,
                        'published' => true,
                        'type' => 'ucats_to_mark',
                        'to_mark_id' => $car['id'],
                        'count' => $car['models_count'],
                        'subcategories_count' => $car['models_count'],
                        'image' => '/content/files/images/catalog_photos/catalog_to.png'
                    ];
                }
                $to_count = count($to_marks);
            }
            
            $ucats_catalogs[] = [
                'id' => 'ucats_to',
                'name' => 'Каталог ТО',
                'alias' => 'to',
                'url' => '/shop/katalogi-ucats/to',
                //'image' => '/templates/expan/img/ucats/to.png',
                'image' => '/content/files/images/catalog_photos/catalog_to.png',
                'count' => $to_count,
                'subcategories_count' => $to_count,
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог технического обслуживания',
                'description_tag' => 'Каталог запчастей для технического обслуживания с подбором по марке, модели и комплектации',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => $to_count > 0,
                'subcategories' => $to_marks,
                'type' => 'ucats',
                'ucats_type' => 'to'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_accessories)) {
            $accessories_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'accessories');
            
            $ucats_catalogs[] = [
                'id' => 'ucats_accessories',
                'name' => 'Аксессуары',
                'alias' => 'accessories',
                'url' => '/shop/katalogi-ucats/accessories',
                //'image' => '/templates/expan/img/ucats/accessories.png',
                'image' => '/content/files/images/catalog_photos/accessories.png',
                'count' => $accessories_count,
                'subcategories_count' => 0,
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог автоаксессуаров',
                'description_tag' => 'Подбор автоаксессуаров по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => false,
                'subcategories' => [],
                'type' => 'ucats',
                'ucats_type' => 'accessories'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_akb)) {
            $akb_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'akb');
            
            $ucats_catalogs[] = [
                'id' => 'ucats_akb',
                'name' => 'Аккумуляторы',
                'alias' => 'akb',
                'url' => '/shop/katalogi-ucats/akb',
                //'image' => '/templates/expan/img/ucats/akb.png',
                'image' => '/content/files/images/catalog_photos/akb.png',
                'count' => $akb_count,
                'subcategories_count' => 0,
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог аккумуляторов',
                'description_tag' => 'Подбор аккумуляторов по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => false,
                'subcategories' => [],
                'type' => 'ucats',
                'ucats_type' => 'akb'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_caps)) {
            $kolpaki_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'kolpaki');
            
            $ucats_catalogs[] = [
                'id' => 'ucats_caps',
                'name' => 'Колпаки',
                'alias' => 'kolpaki',
                'url' => '/shop/katalogi-ucats/kolpaki',
                //'image' => '/templates/expan/img/ucats/caps.png',
                'image' => '/content/files/images/catalog_photos/caps.png',
                'count' => $kolpaki_count,
                'subcategories_count' => 0,
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог колпаков',
                'description_tag' => 'Подбор колпаков по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => false,
                'subcategories' => [],
                'type' => 'ucats',
                'ucats_type' => 'caps'
            ];
        }
        
        
        if (!empty($DP_Config->ucats_bolty)) {
            $bolty_groups = [
                'gayki' => 'Колесные гайки',
                'bolty' => 'Колесные болты',
                'prostavki' => 'Проставки'
            ];
            
            
            $subcategories_with_count = [];
            $total_count = 0;
            
            foreach ($bolty_groups as $group_key => $group_name) {
                $products_count = get_ucats_products_count($DP_Config->ucats_url, $DP_Config->ucats_login, $DP_Config->ucats_password, 'bolty_gayki_prostavki', $group_key);
                $total_count += $products_count;
                
                $subcategories_with_count[] = [
                    'id' => $group_key,
                    'name' => $group_name,
                    'alias' => strtolower(str_replace(' ', '_', $group_name)),
                    'url' => '/shop/katalogi-ucats/bolty_gayki_prostavki/' . $group_key,
                    'count' => $products_count,
                    'published' => true,
                    'image' => '/templates/expan/img/ucats/bolty.png'
                ];
            }
            
            $ucats_catalogs[] = [
                'id' => 'ucats_bolty',
                'name' => 'Болты, гайки',
                'alias' => 'bolty_gayki_prostavki',
                'url' => '/shop/katalogi-ucats/bolty_gayki_prostavki',
                'image' => '/templates/expan/img/ucats/bolty.png',
                'count' => $total_count,
                'subcategories_count' => count($bolty_groups),
                'published' => true,
                'order' => $order++,
                'title_tag' => 'Каталог болтов и гаек',
                'description_tag' => 'Подбор колесных болтов и гаек по автомобилю',
                'level' => 0,
                'parent_id' => 0,
                'has_subcategories' => count($bolty_groups) > 0,
                'subcategories' => $subcategories_with_count,
                'type' => 'ucats',
                'ucats_type' => 'bolty'
            ];
        }
        
        echo json_encode([
            'success' => true,
            'data' => $ucats_catalogs,
            'total' => count($ucats_catalogs)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Ошибка получения каталогов Ucats: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}








if (isset($_GET['action']) && $_GET['action'] === 'get_ucats_products') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        if (!isset($db_link)) {
            throw new Exception('Отсутствует подключение к базе данных');
        }
        if (!isset($DP_Config)) {
            throw new Exception('Отсутствует конфигурация системы');
        }
        
        
        
        $customer_offices = [];
        $can_get_price = false;
        
        try {
            if (file_exists($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php")) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
            }
            if (file_exists($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php")) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
            }
            
            if (isset($DP_User) && function_exists('get_customer_offices')) {
                $customer_offices = get_customer_offices($DP_User, $DP_Config);
                $can_get_price = !empty($customer_offices);
            } else {
                
                $customer_offices = [1]; 
                $can_get_price = true;
            }
        } catch (Exception $e) {
            
            $customer_offices = [1]; 
            $can_get_price = false;
        }
        
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 20;
        $catalog_type = isset($_GET['catalog_type']) ? $_GET['catalog_type'] : '';
        $group = isset($_GET['group']) ? $_GET['group'] : '';
        
        
        $filters = [];
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        if (!empty($_GET['manufacturer'])) {
            $filters['manufacturer'] = $_GET['manufacturer'];
        }
        if (!empty($_GET['article'])) {
            $filters['article'] = $_GET['article'];
        }
        
        
        if (empty($catalog_type)) {
            throw new Exception('Не указан тип каталога (catalog_type)');
        }
        
        
        $catalog_type_aliases = [
            'bolty' => 'bolty_gayki_prostavki'
        ];
        
        if (isset($catalog_type_aliases[$catalog_type])) {
            $catalog_type = $catalog_type_aliases[$catalog_type];
        }
        
        
        if ($catalog_type === 'to') {
            
            $to_mark_id = isset($_GET['to_mark_id']) ? (int)$_GET['to_mark_id'] : null;
            $to_model_id = isset($_GET['to_model_id']) ? (int)$_GET['to_model_id'] : null;
            $to_type_id = isset($_GET['to_type_id']) ? (int)$_GET['to_type_id'] : null;
            
            
            if (!$to_type_id) {
            $response = [
                'success' => true,
                'data' => [],
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => 0,
                    'total_products' => 0,
                    'per_page' => $limit,
                    'has_next' => false,
                    'has_prev' => false,
                    'next_page' => null,
                    'prev_page' => null
                ],
                'filters' => [
                    'catalog_type' => $catalog_type,
                        'to_mark_id' => $to_mark_id,
                        'to_model_id' => $to_model_id,
                        'to_type_id' => $to_type_id,
                    'search' => $filters['search'] ?? '',
                    'manufacturer' => $filters['manufacturer'] ?? '',
                    'article' => $filters['article'] ?? ''
                    ],
                    'message' => 'Для отображения товаров ТО необходимо выбрать марку, модель и комплектацию автомобиля'
                ];
                
                echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                exit();
            }
            
            
            try {
                $to_products_url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                $to_products_url = preg_replace('/\?.*$/', '', $to_products_url);
                
                $to_params = [
                    'action' => 'get_to_products',
                    'to_mark_id' => $to_mark_id,
                    'to_model_id' => $to_model_id,
                    'to_type_id' => $to_type_id,
                    'page' => $page,
                    'limit' => $limit
                ];
                
                
                if (!empty($filters['search'])) {
                    $to_params['search'] = $filters['search'];
                }
                if (!empty($filters['manufacturer'])) {
                    $to_params['manufacturer'] = $filters['manufacturer'];
                }
                if (!empty($filters['article'])) {
                    $to_params['article'] = $filters['article'];
                }
                
                $to_products_url .= '?' . http_build_query($to_params);
                
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $to_products_url);
                curl_setopt($curl, CURLOPT_HEADER, 0);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
                
                $to_result = curl_exec($curl);
                $curl_error = curl_error($curl);
                curl_close($curl);
                
                if (!$curl_error && $to_result) {
                    $to_data = json_decode($to_result, true);
                    if ($to_data && $to_data['success']) {
                        
                        echo json_encode($to_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                        exit();
                    }
                }
            } catch (Exception $e) {
                
            }
            
            
            $response = [
                'success' => true,
                'data' => [],
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => 0,
                    'total_products' => 0,
                    'per_page' => $limit,
                    'has_next' => false,
                    'has_prev' => false,
                    'next_page' => null,
                    'prev_page' => null
                ],
                'filters' => [
                    'catalog_type' => $catalog_type,
                    'to_mark_id' => $to_mark_id,
                    'to_model_id' => $to_model_id,
                    'to_type_id' => $to_type_id,
                    'search' => $filters['search'] ?? '',
                    'manufacturer' => $filters['manufacturer'] ?? '',
                    'article' => $filters['article'] ?? ''
                ],
                'error' => 'Ошибка получения товаров ТО'
            ];
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit();
        }
        
        
        $catalog_endpoints = [
            'shiny' => 'shiny',
            'disky' => 'disky', 
            'oil' => 'oil',
            'bolty_gayki_prostavki' => 'bolty_gayki_prostavki',
            'akb' => 'akb',
            'kolpaki' => 'kolpaki',
            'accessories' => 'accessories'
        ];
        
        if (!isset($catalog_endpoints[$catalog_type])) {
            throw new Exception('Неизвестный тип каталога: ' . $catalog_type);
        }
        
        $endpoint = $catalog_endpoints[$catalog_type];

        
        function get_ucats_products_data_internal($ucats_url, $login, $password, $endpoint, $group = null, $filters = [], $page = 1, $limit = 20) {
            $all_products = [];
            
            
            if (empty($group) && in_array($endpoint, ['shiny', 'disky', 'bolty_gayki_prostavki', 'oil'])) {
                $groups_map = [
                    'shiny' => ['shiny_letnie', 'shiny_zimnie', 'shiny_vsesezonnye', 'shiny_mototsikletnie'],
                    'disky' => ['disky_litye', 'disky_shtampovannye'],
                    'bolty_gayki_prostavki' => ['gayki', 'bolty', 'prostavki'],
                    'oil' => [
                        'Масла моторные',
                        'Масла трансмиссионные',
                        'Жидкости для омывателя стекла',
                        'Жидкости гидравлические',
                        'Жидкости охлаждающие',
                        'Автохимия',
                        'Автоэмаль ремонтная',
                        'Ароматизаторы',
                        'Герметики',
                        'Жидкости тормозные',
                        'Карандаши подкрасочные',
                        'Краски',
                        'Краски аэрозольные',
                        'Лаки',
                        'Масла гидравлические',
                        'Масла редукторные',
                        'Присадки',
                        'Прочая автохимия',
                        'Смазки',
                        'Средства для очистки',
                        'Автокосметика'
                    ]
                ];
                
                if (isset($groups_map[$endpoint])) {
                    foreach ($groups_map[$endpoint] as $group_name) {
                        $group_products = get_single_group_products($ucats_url, $login, $password, $endpoint, $group_name);
                        
                        foreach ($group_products as &$product) {
                            $product['ucats_group'] = $group_name;
                        }
                        $all_products = array_merge($all_products, $group_products);
                    }
                }
            } else {
                
                $all_products = get_single_group_products($ucats_url, $login, $password, $endpoint, $group);
                
                foreach ($all_products as &$product) {
                    $product['ucats_group'] = $group;
                }
            }
            
            
            if (!empty($filters)) {
                $filtered_products = [];
                foreach ($all_products as $product) {
                    $include_product = true;
                    
                    
                    if (!empty($filters['manufacturer'])) {
                        if (empty($product['manufacturer']) || 
                            stripos($product['manufacturer'], $filters['manufacturer']) === false) {
                            $include_product = false;
                        }
                    }
                    
                    
                    if (!empty($filters['article'])) {
                        if (empty($product['article']) || 
                            stripos($product['article'], $filters['article']) === false) {
                            $include_product = false;
                        }
                    }
                    
                    
                    if (!empty($filters['search'])) {
                        $search_text = mb_strtolower($filters['search'], 'UTF-8');
                        $product_text = mb_strtolower($product['name'] . ' ' . $product['manufacturer'], 'UTF-8');
                        if (strpos($product_text, $search_text) === false) {
                            $include_product = false;
                        }
                    }
                    
                    if ($include_product) {
                        $filtered_products[] = $product;
                    }
                }
                $all_products = $filtered_products;
            }
            
            $total = count($all_products);
            
            
            $offset = ($page - 1) * $limit;
            $products = array_slice($all_products, $offset, $limit);
            
            return ['products' => $products, 'total' => $total];
        }
        
        
        $resolved_group = $group;
        if ($endpoint === 'oil' && $group && strpos($group, 'oil_') === 0) {
            
            $oil_groups_map = [
                'oil_0' => 'Масла моторные',
                'oil_1' => 'Масла трансмиссионные',
                'oil_2' => 'Жидкости для омывателя стекла',
                'oil_3' => 'Жидкости гидравлические',
                'oil_4' => 'Жидкости охлаждающие',
                'oil_5' => 'Автохимия',
                'oil_6' => 'Автоэмаль ремонтная',
                'oil_7' => 'Ароматизаторы',
                'oil_8' => 'Герметики',
                'oil_9' => 'Жидкости тормозные',
                'oil_10' => 'Карандаши подкрасочные',
                'oil_11' => 'Краски',
                'oil_12' => 'Краски аэрозольные',
                'oil_13' => 'Лаки',
                'oil_14' => 'Масла гидравлические',
                'oil_15' => 'Масла редукторные',
                'oil_16' => 'Присадки',
                'oil_17' => 'Прочая автохимия',
                'oil_18' => 'Смазки',
                'oil_19' => 'Средства для очистки',
                'oil_20' => 'Автокосметика'
            ];
            
            if (isset($oil_groups_map[$group])) {
                $resolved_group = $oil_groups_map[$group];
            } else {
                throw new Exception('Неизвестная группа масел: ' . $group);
            }
        }

        
        $ucats_data = get_ucats_products_data_internal(
            $DP_Config->ucats_url, 
            $DP_Config->ucats_login, 
            $DP_Config->ucats_password, 
            $endpoint, 
            $resolved_group, 
            $filters, 
            $page, 
            $limit
        );
        
        $ucats_products = $ucats_data['products'];
        $total_products = $ucats_data['total'];
        
        
        $stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
        $stmt->bindValue(':iso_code', $DP_Config->shop_currency);
        $stmt->execute();
        $currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
        $currency_sign = $currency_record["sign"] ?? 'руб.';
        
        
        if($DP_Config->currency_show_mode == "no") {
            $currency_indicator = "";
        } else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after") {
            $currency_indicator = $currency_sign;
        } else {
            $currency_indicator = $currency_record["caption_short"] ?? 'руб.';
        }
        
        
        $products = [];
        foreach ($ucats_products as $index => $ucats_product) {
            
            $ucats_real_id = $ucats_product['id'] ?? $index;
            
            $product_id = 'ucats_' . $catalog_type . '_' . ($group ? $group . '_' : '') . $ucats_real_id;
            
            
            $product_group = isset($ucats_product['ucats_group']) ? $ucats_product['ucats_group'] : $group;
            $category_id_with_group = $catalog_type;
            if ($product_group) {
                $category_id_with_group = $catalog_type . '_' . $product_group;
            }
            
            
            $image_path = '/content/files/images/no_image.png';
            
            
            if (!empty($ucats_product['img']['value'])) {
                $image_path = $ucats_product['img']['value'];
            } 
            
            elseif (!empty($ucats_product['img']) && is_string($ucats_product['img'])) {
                $image_path = $ucats_product['img'];
            }
            
            else {
                $img_detect_type = '';
                switch ($catalog_type) {
                    case 'shiny':
                        $img_detect_type = 'shin';
                        break;
                    case 'disky':
                        $img_detect_type = 'rim';
                        break;
                    case 'oil':
                        $img_detect_type = 'oil';
                        break;
                    case 'akb':
                        $img_detect_type = 'akb';
                        break;
                    case 'accessories':
                        $img_detect_type = 'accessory';
                        break;
                    case 'kolpaki':
                        $img_detect_type = 'kolpak';
                        break;
                    case 'bolty_gayki_prostavki':
                        $img_detect_type = 'bolt';
                        break;
                }
                
                if ($img_detect_type) {
                    $image_path = 'https://ucats.ru/ucats/img_detect/img_detect.php?type=' . $img_detect_type . '&login=' . urlencode($DP_Config->ucats_login);
                }
                
                elseif ($catalog_type == 'shiny') {
                    $image_path = '/templates/expan/img/ucats/tires.png';
                } elseif ($catalog_type == 'disky') {
                    $image_path = '/templates/expan/img/ucats/disks.png';
                } elseif ($catalog_type == 'oil') {
                    $image_path = '/templates/expan/img/ucats/oil.png';
                } else {
                    $image_path = '/templates/expan/img/ucats/accessories.png';
                }
            }
            
            
            $product_url = '/shop/katalogi-ucats/' . $catalog_type . '/' . ($product_group ? $product_group . '/' : '') . $product_id;
            
            
            $ucats_article = $ucats_product['article'] ?? '';
            $ucats_manufacturer = $ucats_product['manufacturer'] ?? '';
            
            $price = 0; 
            
            
            $exist_from_docpart = 0;
            $time_to_exe_from_docpart = 0;
            
            $price_crossed_out = 0;
            $discount_percent = 0;
            
            
            $price_formatted = '';
            if ($price > 0) {
                if($DP_Config->currency_show_mode == "sign_before") {
                    $price_formatted = $currency_indicator . ' ' . number_format($price, 0, '.', ' ');
                } else {
                    $price_formatted = number_format($price, 0, '.', ' ') . ' ' . $currency_indicator;
                }
            } else {
                $price_formatted = 'Цена не указана';
            }
            
            
            $products[] = [
                    'id' => $product_id,
                    'name' => $ucats_product['name'] ?? 'Товар UCats',
                    'alias' => $product_id,
                    'url' => $product_url,
                    'image' => $image_path,
                    'price' => $price,
                    'price_formatted' => $price_formatted,
                    'price_crossed_out' => $price_crossed_out,
                    'price_crossed_out_formatted' => '',
                    'discount_percent' => $discount_percent,
                    'exist' => $exist_from_docpart,
                    'time_to_exe' => $time_to_exe_from_docpart,
                    'article' => $ucats_article,
                    'manufacturer' => $ucats_manufacturer,
                    'sticker' => [
                        'value' => '',
                        'color_text' => '',
                        'color_background' => ''
                    ],
                    'category_id' => $category_id_with_group,
                    'category_url' => 'shop/katalogi-ucats/' . $catalog_type . ($product_group ? '/' . $product_group : ''),
                                        'ucats_group' => $product_group, 
                    'variants' => false
                ];
        }
        
        
        $total_pages = ceil($total_products / $limit);
        $has_next = $page < $total_pages;
        $has_prev = $page > 1;
        $next_page = $has_next ? $page + 1 : null;
        $prev_page = $has_prev ? $page - 1 : null;
        
        
        $response = [
            'success' => true,
            'data' => $products,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_products' => $total_products,
                'per_page' => $limit,
                'has_next' => $has_next,
                'has_prev' => $has_prev,
                'next_page' => $next_page,
                'prev_page' => $prev_page
            ],
            'filters' => [
                'catalog_type' => $catalog_type,
                'group' => $group,
                'search' => $filters['search'] ?? '',
                'manufacturer' => $filters['manufacturer'] ?? '',
                'article' => $filters['article'] ?? ''
            ]
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Ошибка сервера: ' . $e->getMessage()
        ]);
    }
    
    exit();
}







if (isset($_GET['action']) && $_GET['action'] === 'add_ucats_to_cart') {
    header('Content-Type: application/json; charset=utf-8');
    
    try {
        
        $products_data = null;
        
        if (isset($_POST['products']) && !empty($_POST['products'])) {
            
            if (is_string($_POST['products'])) {
                $products_data = json_decode($_POST['products'], true);
            } else {
                $products_data = $_POST['products'];
            }
        } else {
            
            $input = file_get_contents('php://input');
            if (!empty($input)) {
                $json_data = json_decode($input, true);
                if ($json_data && isset($json_data['products'])) {
                    $products_data = $json_data['products'];
                }
            }
        }
        
        if (!$products_data) {
            throw new Exception('Данные товаров не переданы или некорректны');
        }
        
        
        if (!is_array($products_data) || !isset($products_data[0])) {
            $products_data = [$products_data];
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
        
        
        $session_token = null;
        $user_id_param = null;
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_POST['user_id'])) {
            $user_id_param = (int)$_POST['user_id'];
        } elseif (isset($json_data['user_id'])) {
            $user_id_param = (int)$json_data['user_id'];
        }
        
        
        $user_id = $user_id_param ?? DP_User::getUserId();
        $time = time();
        
        
        if ($user_id > 0) {
            
            $session_id = 0;
        } else {
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id` FROM `sessions` WHERE `session` = ? AND `user_id` = 0');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                $session_id = $session_record['id'];
            } else {
                
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    throw new Exception('Не передан токен сессии. Для неавторизованных пользователей обязательно передавать session_token');
                }
                $session_id = $session_record["id"];
            }
        }
        
        $added_products = [];
        $errors = [];
        
        
        function get_ucats_product_price_from_docpart_system($manufacturer, $article, $customer_offices) {
            
            $cleaned_article = preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]/u", "", $article);
            
            if (empty($cleaned_article) || empty($manufacturer)) {
                return [
                    'price' => 0,
                    'exist' => 0,
                    'time_to_exe' => 0,
                    'office_id' => $customer_offices[0] ?? 1,
                    'storage_id' => 6,
                    'storage_record_id' => 0
                ];
            }
            
            
            $query_data = [
                'article' => $cleaned_article,
                'searsch_str' => $cleaned_article,
                'manufacturers' => [[
                    'manufacturer' => $manufacturer,
                    'manufacturer_id' => 32420923, 
                    'manufacturer_show' => strtoupper($manufacturer),
                    'name' => 'Товар UCats',
                    'storage_id' => '6',
                    'office_id' => '1',
                    'synonyms_single_query' => true,
                    'params' => null,
                    'valid' => true
                ]],
                'analogs' => [],
                'office_storage_bunches' => []
            ];
            
            $office_id = $customer_offices[0] ?? 1;
            
            
            $post_fields = [
                'geo_id' => 3,
                'async' => 1,
                'tech_key' => 'qGbnTZBo4AMxLlu7KEg3ej25up0elPbEtEUm1Hmyj3ocD7vOj1TPME9RlOcr1SFTCB4eqdcgrL8',
                'user_id' => 0,
                'group_id' => 2,
                'office_id' => $office_id,
                'storage_id' => 6,
                'query' => json_encode($query_data),
                'flag_first' => 'true'
            ];
            
            
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
            $url = $protocol . $host . '/content/shop/docpart/ajax_getProductsOfBunch.php';
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post_fields));
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            
            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            
            if ($http_code === 200 && !empty($response)) {
                $result = json_decode($response, true);
                
                if (isset($result['result']) && $result['result'] == 1 && !empty($result['Products'])) {
                    
                    $best_product = null;
                    $min_price = 0;
                    
                    foreach ($result['Products'] as $product) {
                        if (isset($product['price']) && $product['price'] > 0 && isset($product['exist']) && $product['exist'] > 0) {
                            if ($min_price == 0 || $product['price'] < $min_price) {
                                $min_price = $product['price'];
                                $best_product = $product;
                            }
                        }
                    }
                    
                    if ($best_product) {
                        return [
                            'price' => floatval($best_product['price']),
                            'exist' => intval($best_product['exist']),
                            'time_to_exe' => intval($best_product['time_to_exe']),
                            'office_id' => $office_id,
                            'storage_id' => 6,
                            'storage_record_id' => 0
                        ];
                    }
                }
            }
            
            
            return [
                'price' => 0,
                'exist' => 0,
                'time_to_exe' => 0,
                'office_id' => $office_id,
                'storage_id' => 6,
                'storage_record_id' => 0
            ];
        }

        
        function get_ucats_product_by_internal_id($ucats_url, $login, $password, $internal_id, $catalog_type, $group = null) {
            
            $product_index = null;
            
            
            if (preg_match('/^ucats_' . preg_quote($catalog_type, '/') . '_(\d+)$/', $internal_id, $matches)) {
                $product_index = (int)$matches[1];
            }
            
            elseif (preg_match('/^ucats_' . preg_quote($catalog_type, '/') . '_(.+)_(\d+)$/', $internal_id, $matches)) {
                $product_index = (int)$matches[2];
                
                if (empty($group)) {
                    $group = $matches[1];
                }
            }
            
            if ($product_index === null) {
                throw new Exception('Неверный формат ID товара UCats: ' . $internal_id);
            }
            
            
            $catalog_endpoints = [
                'akb' => 'akb',
                'disky' => 'disky', 
                'shiny' => 'shiny',
                'kolpaki' => 'kolpaki',
                'bolty_gayki_prostavki' => 'bolty_gayki_prostavki',
                'oil' => 'oil',
                'accessories' => 'accessories'
            ];
            
            if (!isset($catalog_endpoints[$catalog_type])) {
                throw new Exception('Неподдерживаемый тип каталога: ' . $catalog_type);
            }
            
            $endpoint = $catalog_endpoints[$catalog_type];
            
            
            if (empty($group) && in_array($endpoint, ['shiny', 'disky', 'bolty_gayki_prostavki', 'oil'])) {
                
                $groups_map = [
                    'shiny' => ['shiny_letnie', 'shiny_zimnie', 'shiny_vsesezonnye', 'shiny_mototsikletnie'],
                    'disky' => ['disky_litye', 'disky_shtampovannye'],
                    'bolty_gayki_prostavki' => ['gayki', 'bolty', 'prostavki'],
                    'oil' => [
                        'Масла моторные', 'Масла трансмиссионные', 'Жидкости для омывателя стекла',
                        'Жидкости гидравлические', 'Жидкости охлаждающие', 'Автохимия',
                        'Автоэмаль ремонтная', 'Ароматизаторы', 'Герметики', 'Жидкости тормозные',
                        'Карандаши подкрасочные', 'Краски', 'Краски аэрозольные', 'Лаки',
                        'Масла гидравлические', 'Масла редукторные', 'Присадки', 'Прочая автохимия',
                        'Смазки', 'Средства для очистки', 'Автокосметика'
                    ]
                ];
                
                if (isset($groups_map[$endpoint])) {
                    $all_groups_products = [];
                    $ucats_real_id = null;
                    $resolved_group = null;
                    
                    foreach ($groups_map[$endpoint] as $group_name) {
                        $group_products = get_single_group_products($ucats_url, $login, $password, $endpoint, $group_name);
                        
                        
                        foreach ($group_products as $idx => $product) {
                            $all_groups_products[] = $product;
                        }
                    }
                    
                    
                    if (isset($all_groups_products[$product_index])) {
                        $ucats_real_id = $all_groups_products[$product_index]['id'];
                        
                        
                        foreach ($groups_map[$endpoint] as $group_name) {
                            $group_products = get_single_group_products($ucats_url, $login, $password, $endpoint, $group_name);
                            foreach ($group_products as $product) {
                                if ($product['id'] === $ucats_real_id) {
                                    $resolved_group = $group_name;
                                    $group = $group_name; 
                                    break 2;
                                }
                            }
                        }
                        
                        if (!$resolved_group) {
                            throw new Exception('Не удалось определить группу для товара с ID: ' . $ucats_real_id);
                        }
                    } else {
                        throw new Exception('Товар с индексом ' . $product_index . ' не найден в каталоге UCats');
                    }
                } else {
                    throw new Exception('Неизвестный тип каталога с группами: ' . $endpoint);
                }
            } else {
                
                $group_for_request = null;
                if (in_array($endpoint, ['shiny', 'disky', 'bolty_gayki_prostavki', 'oil']) && $group) {
                    $group_for_request = $group;
                }
                
                
                $all_products = get_single_group_products($ucats_url, $login, $password, $endpoint, $group_for_request);
                
                if (!is_array($all_products) || empty($all_products)) {
                    throw new Exception('Товары не найдены в каталоге UCats для endpoint: ' . $endpoint . ($group_for_request ? ' и группы: ' . $group_for_request : ''));
                }
                
                if (!isset($all_products[$product_index])) {
                    throw new Exception('Товар с индексом ' . $product_index . ' не найден в каталоге UCats');
                }
                
                if (!isset($all_products[$product_index]['id'])) {
                    throw new Exception('У товара UCats отсутствует поле id');
                }
                
                $ucats_real_id = $all_products[$product_index]['id'];
            }
            
            
            $product_url = $ucats_url . "ucats/" . $endpoint . "/get_product.php";
            $params = [
                'login' => $login,
                'password' => $password,
                'product_id' => $ucats_real_id
            ];
            
            
            if (in_array($endpoint, ['shiny', 'disky', 'bolty_gayki_prostavki']) && $group_for_request) {
                $params['group'] = $group_for_request;
            }
            
            $get_url = $product_url . '?' . http_build_query($params);
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $get_url);
            curl_setopt($curl, CURLOPT_HEADER, 0);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            $curl_result_raw = curl_exec($curl);
            curl_close($curl);
            
            if ($curl_result_raw === false) {
                throw new Exception('Ошибка CURL запроса к UCats API');
            }
            
            $curl_result = json_decode($curl_result_raw, true);
            if (!$curl_result || $curl_result['status'] !== 'ok') {
                throw new Exception('UCats API вернул ошибку: ' . ($curl_result['message'] ?? 'неизвестная ошибка'));
            }
            
            return $curl_result['product'];
        }
        
        
        foreach ($products_data as $index => $product_data) {
            try {
                
                $required_fields = ['ucats_id', 'catalog_type'];
                foreach ($required_fields as $field) {
                    if (!isset($product_data[$field]) || (is_string($product_data[$field]) && empty($product_data[$field]))) {
                        throw new Exception("Товар #{$index}: отсутствует обязательное поле '{$field}'");
                    }
                }
                
                $ucats_id = $product_data['ucats_id'];
                $catalog_type = $product_data['catalog_type'];
                $group = $product_data['group'] ?? null;
                
                
                $count_need = isset($product_data['count_need']) ? max(1, (int)$product_data['count_need']) : 1;
                
                
                $catalog_endpoints = [
                    'akb' => 'akb',
                    'disky' => 'disky', 
                    'shiny' => 'shiny',
                    'kolpaki' => 'kolpaki',
                    'bolty_gayki_prostavki' => 'bolty_gayki_prostavki',
                    'oil' => 'oil',
                    'accessories' => 'accessories'
                ];
                
                if (!isset($catalog_endpoints[$catalog_type])) {
                    throw new Exception("Товар #{$index}: неподдерживаемый тип каталога '{$catalog_type}'");
                }
                
                $endpoint = $catalog_endpoints[$catalog_type];
                
                
                $ucats_product = get_ucats_product_by_internal_id(
                    $DP_Config->ucats_url,
                    $DP_Config->ucats_login,
                    $DP_Config->ucats_password,
                    $ucats_id,
                    $catalog_type,
                    $group
                );
                

                
                
                $ucats_name = $ucats_product['name']['value'] ?? 'Товар UCats';
                $ucats_article = $ucats_product['article']['value'] ?? '';
                $ucats_manufacturer = $ucats_product['manufacturer']['value'] ?? 'Неизвестный производитель';
                
                
                $docpart_price_info = get_ucats_product_price_from_docpart_system($ucats_manufacturer, $ucats_article, $customer_offices);
                
                if ($docpart_price_info['price'] <= 0) {
                    throw new Exception("Товар #{$index}: товар '{$ucats_name}' (артикул: {$ucats_article}, производитель: {$ucats_manufacturer}) не найден на складах или цена не указана");
                }
                
                $ucats_price = $docpart_price_info['price'];
                $ucats_exist = $docpart_price_info['exist'];
                $ucats_time_to_exe = $docpart_price_info['time_to_exe'];
                $office_id = $docpart_price_info['office_id'];
                $storage_id = $docpart_price_info['storage_id'];
                $storage_record_id = $docpart_price_info['storage_record_id'];
                
                
                $normalized_article = mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $ucats_article), "UTF-8");
                
                
                $check_duplicate_query = $db_link->prepare('
                    SELECT COUNT(*) FROM `shop_carts` 
                    WHERE `product_type` = 3 
                    AND `user_id` = ? 
                    AND `session_id` = ? 
                    AND `t2_manufacturer` = ? 
                    AND `t2_article` = ? 
                    AND CAST(`price` AS DECIMAL) = CAST(? AS DECIMAL)
                ');
                $check_duplicate_query->execute([
                    $user_id, 
                    $session_id, 
                    $ucats_manufacturer, 
                    $normalized_article,
                    $ucats_price
                ]);
                
                if ($check_duplicate_query->fetchColumn() > 0) {
                    $errors[] = "Товар #{$index} '{$ucats_name}' уже добавлен в корзину";
                    continue;
                }
                
                
                $check_hash = md5($ucats_manufacturer . $normalized_article . $ucats_name . $ucats_exist . $ucats_price . $ucats_time_to_exe . $catalog_type . ($group ?? '') . "3" . $DP_Config->tech_key);
                
                
                $image_path = '/content/files/images/no_image.png';
                
                
                if (!empty($image_url)) {
                    $image_path = $image_url;
                }
                
                else if (!empty($ucats_product['img']['value'])) {
                    $image_path = $ucats_product['img']['value'];
                } elseif (!empty($ucats_product['img']) && is_string($ucats_product['img'])) {
                    $image_path = $ucats_product['img'];
                }
                
                
                $ucats_product_json = json_encode([
                    'ucats_id' => $ucats_id,
                    'name' => $ucats_name,
                    'article' => $ucats_article,
                    'manufacturer' => $ucats_manufacturer,
                    'price' => $ucats_price,
                    'exist' => $ucats_exist,
                    'time_to_exe' => $ucats_time_to_exe,
                    'catalog_type' => $catalog_type,
                    'group' => $group,
                    'check_hash' => $check_hash,
                    'product_type' => 3,
                    'source' => 'ucats',
                    'count_need' => $count_need,
                    'endpoint' => $endpoint,
                    'original_ucats_data' => $ucats_product,
                    'img' => $image_path
                ], JSON_UNESCAPED_UNICODE);
                
                
                $insert_query = $db_link->prepare('
                    INSERT INTO `shop_carts` (
                        `product_type`,
                        `price`,
                        `count_need`,
                        `time`,
                        `user_id`,
                        `session_id`,
                        `t2_manufacturer`,
                        `t2_article`,
                        `t2_article_show`,
                        `t2_name`,
                        `t2_exist`,
                        `t2_time_to_exe`,
                        `t2_time_to_exe_guaranteed`,
                        `t2_storage`,
                        `t2_min_order`,
                        `t2_probability`,
                        `t2_markup`,
                        `t2_price_purchase`,
                        `t2_office_id`,
                        `t2_storage_id`,
                        `t2_product_json`,
                        `t2_json_params`
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ');
                
                $insert_result = $insert_query->execute([
                    3, 
                    $ucats_price,
                    $count_need,
                    $time,
                    $user_id,
                    $session_id,
                    $ucats_manufacturer,
                    $normalized_article, 
                    $ucats_article, 
                    $ucats_name,
                    $ucats_exist,
                    $ucats_time_to_exe,
                    $ucats_time_to_exe, 
                    $catalog_type, 
                    1, 
                    100, 
                    0, 
                    $ucats_price, 
                    $office_id, 
                    $storage_id, 
                    $ucats_product_json,
                    json_encode(['source' => 'ucats', 'catalog_type' => $catalog_type]) 
                ]);
                
                if (!$insert_result) {
                    $errors[] = "Товар #{$index} '{$ucats_name}': ошибка при добавлении в корзину";
                    continue;
                }
                
                $cart_record_id = $db_link->lastInsertId();
                
                
                $reserve_query = $db_link->prepare('
                    UPDATE `shop_storages_data` 
                    SET `exist` = (`exist` - ?), `reserved` = (`reserved` + ?) 
                    WHERE `id` = ?
                ');
                $reserve_query->execute([$count_need, $count_need, $storage_record_id]);
                
                
                $details_insert_query = $db_link->prepare('
                    INSERT INTO `shop_carts_details` (
                        `cart_record_id`, 
                        `office_id`, 
                        `storage_id`, 
                        `storage_record_id`, 
                        `count_reserved`, 
                        `price`, 
                        `price_purchase`
                    ) VALUES (?, ?, ?, ?, ?, ?, ?)
                ');
                $details_result = $details_insert_query->execute([
                    $cart_record_id,
                    $office_id,
                    $storage_id,
                    $storage_record_id,
                    $count_need,
                    $ucats_price, 
                    $ucats_price  
                ]);
                
                if (!$details_result) {
                    
                    $delete_query = $db_link->prepare('DELETE FROM `shop_carts` WHERE `id` = ?');
                    $delete_query->execute([$cart_record_id]);
                    $errors[] = "Товар #{$index} '{$ucats_name}': ошибка при создании детализированной записи корзины";
                    continue;
                }
                
                $added_products[] = [
                    'cart_record_id' => $cart_record_id,
                    'product_name' => $ucats_name,
                    'ucats_id' => $ucats_id,
                    'count_added' => $count_need,
                    'price' => $ucats_price,
                    'total_price' => $ucats_price * $count_need,
                    'manufacturer' => $ucats_manufacturer,
                    'article' => $ucats_article,
                    'catalog_type' => $catalog_type,
                    'group' => $group
                ];
                
            } catch (Exception $e) {
                $errors[] = "Товар #{$index}: " . $e->getMessage();
            }
        }
        
        
        $cart_count_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_count_query->execute([$user_id, $session_id]);
        $cart_total_items = $cart_count_query->fetchColumn();
        
        $cart_sum_query = $db_link->prepare('SELECT IFNULL(SUM(`price` * `count_need`), 0) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_sum_query->execute([$user_id, $session_id]);
        $cart_total_sum = $cart_sum_query->fetchColumn();
        
        $response = [
            'success' => count($added_products) > 0,
            'message' => count($added_products) > 0 ? 
                (count($added_products) == 1 ? 'Товар добавлен в корзину' : 'Товары добавлены в корзину') : 
                'Не удалось добавить товары в корзину',
            'cart_total_items' => (int)$cart_total_items,
            'cart_total_sum' => (float)$cart_total_sum,
            'added_products' => $added_products,
            'products_added_count' => count($added_products),
            'errors' => $errors,
            'errors_count' => count($errors),
            'user_authenticated' => $user_id > 0,
            'session_info' => $user_id > 0 ? 'authorized' : 'session_' . $session_id
        ];
        
        if (count($added_products) === 0) {
            http_response_code(400);
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'add_to_cart_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_cart_info') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $user_id_param = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_POST['user_id'])) {
            $user_id_param = (int)$_POST['user_id'];
        } elseif (isset($json_data['user_id'])) {
            $user_id_param = (int)$json_data['user_id'];
        }
        
        
        $user_id = $user_id_param ?? DP_User::getUserId();
        
        
        if ($user_id > 0) {
            $session_id = 0;
            
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                }
            }
        } else {
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                    $session_id = 0;
                } else {
                    
                $session_id = $session_record['id'];
                }
            } else {
                
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    throw new Exception('Не передан токен сессии');
                }
                $session_id = $session_record["id"];
            }
        }
        
        
        $cart_count_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_count_query->execute([$user_id, $session_id]);
        $cart_total_items = $cart_count_query->fetchColumn();
        
        $cart_sum_query = $db_link->prepare('SELECT IFNULL(SUM(`price` * `count_need`), 0) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_sum_query->execute([$user_id, $session_id]);
        $cart_total_sum = $cart_sum_query->fetchColumn();
        
        
        $cart_items_query = $db_link->prepare('
            SELECT 
                `id`,
                `product_type`,
                `product_id`,
                `price`,
                `count_need`,
                `time`,
                `t2_manufacturer`,
                `t2_article`,
                `t2_article_show`,
                `t2_name`,
                `t2_exist`,
                `t2_time_to_exe`,
                `t2_product_json`,
                `t2_json_params`
            FROM `shop_carts` 
            WHERE `user_id` = ? AND `session_id` = ?
            ORDER BY `time` DESC
        ');
        $cart_items_query->execute([$user_id, $session_id]);
        
        $items = [];
        while ($cart_item = $cart_items_query->fetch(PDO::FETCH_ASSOC)) {
            $item_price = (float)$cart_item['price'];
            $item_count = (int)$cart_item['count_need'];
            $item_total = $item_price * $item_count;
            
            $item_data = [
                'cart_id' => (int)$cart_item['id'],
                'product_type' => (int)$cart_item['product_type'],
                'product_id' => (int)$cart_item['product_id'],
                'name' => $cart_item['t2_name'],
                'manufacturer' => $cart_item['t2_manufacturer'],
                'article' => $cart_item['t2_article_show'],
                'price' => $item_price,
                'price_formatted' => number_format($item_price, 2, '.', ' ') . ' руб.',
                'count' => $item_count,
                'total_price' => $item_total,
                'total_price_formatted' => number_format($item_total, 2, '.', ' ') . ' руб.',
                'exist' => (int)$cart_item['t2_exist'],
                'time_to_exe' => (int)$cart_item['t2_time_to_exe'],
                'added_time' => (int)$cart_item['time'],
                'added_time_formatted' => date('Y-m-d H:i:s', $cart_item['time']),
                'image' => '/content/files/images/no_image.png' 
            ];
            
            if (!empty($cart_item['t2_product_json'])) {
                $product_json_data = json_decode($cart_item['t2_product_json'], true);
                
                
                $is_ucats = false;
                
                
                if ($product_json_data && isset($product_json_data['ucats_source']) && $product_json_data['ucats_source']) {
                    $is_ucats = true;
                }
                
                
                if (!$is_ucats && $product_json_data && isset($product_json_data['json_params'])) {
                    $json_params = json_decode($product_json_data['json_params'], true);
                    if ($json_params && isset($json_params['source']) && $json_params['source'] === 'ucats_api') {
                        $is_ucats = true;
                    }
                }
                
                
                if (!$is_ucats && $product_json_data && isset($product_json_data['json_params'])) {
                    $json_params = json_decode($product_json_data['json_params'], true);
                    if ($json_params && isset($json_params['DetailUid']) && strpos($json_params['DetailUid'], 'ucats_') === 0) {
                        $is_ucats = true;
                    }
                }
                
                if ($is_ucats) {
                    $item_data['source'] = 'ucats';
                    $item_data['ucats_data'] = $product_json_data;
                    $item_data['original_product_type'] = $product_json_data['original_product_type'] ?? 'ucats';
                    $item_data['original_article'] = $product_json_data['original_article'] ?? $item_data['article'];
                    $item_data['original_manufacturer'] = $product_json_data['original_manufacturer'] ?? $item_data['manufacturer'];
                    $item_data['original_name'] = $product_json_data['original_name'] ?? $item_data['name'];
                    
                    
                    $json_params = null;
                    
                    if (!empty($cart_item['t2_json_params'])) {
                        $json_params = json_decode($cart_item['t2_json_params'], true);
                    }
                    
                    else if (!empty($product_json_data['json_params'])) {
                        if (is_string($product_json_data['json_params'])) {
                            $json_params = json_decode($product_json_data['json_params'], true);
                        } else {
                            $json_params = $product_json_data['json_params'];
                        }
                    }
                    
                    
                    if ($json_params && !empty($json_params['image_url'])) {
                        $item_data['image'] = $json_params['image_url'];
                    }
                    
                    else if (!empty($product_json_data['img'])) {
                        $item_data['image'] = $product_json_data['img'];
                    }
                    
                    else {
                        $img_detect_url = 'https://img.ucats.ru/img_detect.php?art=' . urlencode($item_data['article']) . '&man=' . urlencode($item_data['manufacturer']);
                        $item_data['image'] = $img_detect_url;
                    }
                    

                } else if ($product_json_data && isset($product_json_data['source']) && $product_json_data['source'] === 'catalog') {
                    
                    $item_data['source'] = 'catalog';
                    $item_data['docpart_data'] = $product_json_data;
                    
                    
                    if (!empty($product_json_data['manufacturer'])) {
                        $item_data['manufacturer'] = $product_json_data['manufacturer'];
                    } else if (!empty($cart_item['t2_manufacturer'])) {
                        
                        $item_data['manufacturer'] = $cart_item['t2_manufacturer'];
                    }
                    
                    if (!empty($product_json_data['article'])) {
                        $item_data['article'] = $product_json_data['article'];
                    } else if (!empty($cart_item['t2_article_show'])) {
                        
                        $item_data['article'] = $cart_item['t2_article_show'];
                    }
                    
                    
                    if (!empty($product_json_data['image_url'])) {
                        $item_data['image'] = $product_json_data['image_url'];
                    }
                    
                    
                    if (!empty($cart_item['t2_json_params'])) {
                        $json_params = json_decode($cart_item['t2_json_params'], true);
                        if ($json_params && !empty($json_params['image_url'])) {
                            $item_data['image'] = $json_params['image_url'];
                        }
                    }
                } else {
                    
                    $item_data['source'] = 'docpart';
                    if ($product_json_data) {
                        $item_data['docpart_data'] = $product_json_data;
                    }
                    
                    
                    if (!empty($product_json_data['image'])) {
                        $item_data['image'] = $product_json_data['image'];
                    }
                }
            } else {
                
                $item_data['source'] = $cart_item['product_type'] == 1 ? 'catalog' : 'docpart';
                
                
                if ($cart_item['product_type'] == 1) {
                    
                    if (!empty($cart_item['t2_json_params'])) {
                        $json_params = json_decode($cart_item['t2_json_params'], true);
                        if ($json_params && !empty($json_params['image_url'])) {
                            $item_data['image'] = $json_params['image_url'];
                        }
                    }
                    
                    
                    if ($item_data['image'] == '/content/files/images/no_image.png' && $cart_item['product_id'] > 0) {
                        $image_query = $db_link->prepare("SELECT `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `main_flag` DESC, `id` ASC LIMIT 1");
                        $image_query->execute([$cart_item['product_id']]);
                        $image = $image_query->fetch(PDO::FETCH_ASSOC);
                        
                        if ($image) {
                            $item_data['image'] = '/content/files/images/products_images/' . $image['file_name'];
                        }
                    }
                    
                    
                    if (empty($item_data['manufacturer']) && !empty($cart_item['t2_manufacturer'])) {
                        $item_data['manufacturer'] = $cart_item['t2_manufacturer'];
                    }
                    
                    
                    if (empty($item_data['manufacturer']) && $cart_item['product_id'] > 0) {
                        $manufacturer_query = $db_link->prepare("
                            SELECT 
                                (SELECT value FROM shop_line_lists_items 
                                 WHERE id = (SELECT value FROM shop_properties_values_list 
                                            WHERE product_id = ? 
                                            AND property_id = (SELECT id FROM shop_categories_properties_map 
                                                             WHERE category_id = (SELECT category_id FROM shop_catalogue_products WHERE id = ?) 
                                                             AND value = 'Производитель' 
                                                             AND property_type_id = 5 LIMIT 1) LIMIT 1) LIMIT 1) as manufacturer
                        ");
                        $manufacturer_query->execute([$cart_item['product_id'], $cart_item['product_id']]);
                        $manufacturer_data = $manufacturer_query->fetch(PDO::FETCH_ASSOC);
                        if (!empty($manufacturer_data['manufacturer'])) {
                            $item_data['manufacturer'] = $manufacturer_data['manufacturer'];
                        }
                    }
                }
            }
            
            $items[] = $item_data;
        }
        
        $total_sum = (float)$cart_total_sum;
        
        echo json_encode([
            'success' => true,
            'cart_total_items' => (int)$cart_total_items,
            'cart_total_sum' => $total_sum,
            'cart_total_sum_formatted' => number_format($total_sum, 2, '.', ' ') . ' руб.',
            'items' => $items,
            'user_id' => $user_id,
            'session_info' => $user_id > 0 ? 'authorized' : 'session_' . $session_id,
            'items_count' => count($items),
            'summary' => [
                'total_items' => (int)$cart_total_items,
                'unique_items' => count($items),
                'total_sum' => $total_sum,
                'total_sum_formatted' => number_format($total_sum, 2, '.', ' ') . ' руб.',
                'ucats_items' => count(array_filter($items, function($item) { return $item['source'] === 'ucats'; })),
                'docpart_items' => count(array_filter($items, function($item) { return $item['source'] === 'docpart'; })),
                'catalog_items' => count(array_filter($items, function($item) { return $item['source'] === 'catalog'; }))
            ]
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'get_cart_info_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'search_ucats_products') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        
        $article = trim($_GET['article'] ?? '');
        $manufacturer = trim($_GET['manufacturer'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = min(100, max(1, (int)($_GET['limit'] ?? 20)));
        $include_local = isset($_GET['include_local']) ? filter_var($_GET['include_local'], FILTER_VALIDATE_BOOLEAN) : true;
        
        
        if (empty($article) && empty($manufacturer)) {
            throw new Exception('Необходимо указать артикул или производителя для поиска');
        }
        
        
        if (!empty($article) && mb_strlen($article) < 2) {
            throw new Exception('Артикул должен содержать минимум 2 символа');
        }
        if (!empty($manufacturer) && mb_strlen($manufacturer) < 2) {
            throw new Exception('Производитель должен содержать минимум 2 символа');
        }
        
        $all_found_products = [];
        $total_products_found = 0;
        $search_results_by_catalog = [];
        
        
        if ($include_local) {
            $local_products = [];
            
            
            try {
                $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
                $db_link->query("SET NAMES utf8;");
                
                
                $price_binding_values = [];
                $price_conditions = [];
                
                if (!empty($article)) {
                    $price_conditions[] = '`article` LIKE ?';
                    $price_binding_values[] = '%' . $article . '%';
                }
                if (!empty($manufacturer)) {
                    $price_conditions[] = '`manufacturer` LIKE ?';
                    $price_binding_values[] = '%' . $manufacturer . '%';
                }
                
                if (!empty($price_conditions)) {
                    $price_sql = 'SELECT * FROM `shop_docpart_prices_data` WHERE ' . implode(' AND ', $price_conditions) . ' LIMIT 50';
                    $price_query = $db_link->prepare($price_sql);
                    $price_query->execute($price_binding_values);
                    
                    while ($record = $price_query->fetch()) {
                        $local_products[] = [
                            'id' => 'local_price_' . md5($record['article'] . $record['manufacturer']),
                            'name' => $record['name'] ?: ($record['manufacturer'] . ' ' . $record['article']),
                            'alias' => 'local_price_' . md5($record['article'] . $record['manufacturer']),
                            'url' => '/parts/' . urlencode(mb_strtoupper(trim($record['manufacturer']), "UTF-8")) . '/' . mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $record['article']), "UTF-8"),
                            'description' => $record['name'] ?: '',
                            'article' => $record['article'],
                            'manufacturer' => $record['manufacturer'],
                            'catalog_type' => 'local_prices',
                            'catalog_name' => 'Прайс-листы',
                            'category' => [
                                'id' => 'local_prices',
                                'name' => 'Прайс-листы',
                                'url' => '/shop/'
                            ],
                            'images' => [[
                                'id' => 1,
                                'url' => '/content/files/images/no_image.png',
                                'filename' => 'no_image.png'
                            ]],
                            'properties' => [],
                            'price_offers' => [[
                                'price' => 0,
                                'price_formatted' => 'Цена по запросу',
                                'exist' => 0,
                                'time_to_exe' => 0
                            ]],
                            'published' => true,
                            'source' => 'local_database'
                        ];
                    }
                }
                
                
                $stat_binding_values = [];
                $stat_conditions = [];
                
                if (!empty($article)) {
                    $stat_conditions[] = '`article` LIKE ?';
                    $stat_binding_values[] = '%' . $article . '%';
                }
                if (!empty($manufacturer)) {
                    $stat_conditions[] = '`manufacturer` LIKE ?';
                    $stat_binding_values[] = '%' . $manufacturer . '%';
                }
                
                if (!empty($stat_conditions)) {
                    
                    $stat_sql = 'SELECT * FROM `shop_stat_article_queries` WHERE ' . implode(' AND ', $stat_conditions) . ' 
                                ORDER BY CHAR_LENGTH(`name`) DESC, `id` DESC LIMIT 50';
                    $stat_query = $db_link->prepare($stat_sql);
                    $stat_query->execute($stat_binding_values);
                    
                    $processed_combinations = [];
                    while ($record = $stat_query->fetch()) {
                        
                        $combination_key = $record['article'] . '|' . $record['manufacturer'];
                        if (isset($processed_combinations[$combination_key])) {
                            continue; 
                        }
                        $processed_combinations[$combination_key] = true;
                        
                        $local_products[] = [
                            'id' => 'local_stat_' . md5($record['article'] . $record['manufacturer']),
                            'name' => $record['name'] ?: ($record['manufacturer'] . ' ' . $record['article']),
                            'alias' => 'local_stat_' . md5($record['article'] . $record['manufacturer']),
                            'url' => '/parts/' . urlencode(mb_strtoupper(trim($record['manufacturer']), "UTF-8")) . '/' . mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $record['article']), "UTF-8"),
                            'description' => $record['name'] ?: '',
                            'article' => $record['article'],
                            'manufacturer' => $record['manufacturer'],
                            'catalog_type' => 'local_statistics',
                            'catalog_name' => 'Статистика запросов',
                            'category' => [
                                'id' => 'local_statistics',
                                'name' => 'Статистика запросов',
                                'url' => '/shop/'
                            ],
                            'images' => [[
                                'id' => 1,
                                'url' => '/content/files/images/no_image.png',
                                'filename' => 'no_image.png'
                            ]],
                            'properties' => [],
                            'price_offers' => [[
                                'price' => 0,
                                'price_formatted' => 'Цена по запросу',
                                'exist' => 0,
                                'time_to_exe' => 0
                            ]],
                            'published' => true,
                            'source' => 'local_database'
                        ];
                    }
                }
                
                
                if (!empty($article)) {
                    $catalog_sql = "SELECT cp.`id`, cp.`caption`, pv.`value` as article, sli.`value` as manufacturer
                                   FROM `shop_catalogue_products` cp
                                   LEFT JOIN `shop_properties_values_text` pv ON cp.`id` = pv.`product_id`
                                   LEFT JOIN `shop_categories_properties_map` cpm_art ON pv.`property_id` = cpm_art.`id` AND cpm_art.`value` = 'Артикул' AND cpm_art.`property_type_id` = 3
                                   LEFT JOIN `shop_properties_values_list` pvl ON cp.`id` = pvl.`product_id`
                                   LEFT JOIN `shop_categories_properties_map` cpm_man ON pvl.`property_id` = cpm_man.`id` AND cpm_man.`value` = 'Производитель' AND cpm_man.`property_type_id` = 5
                                   LEFT JOIN `shop_line_lists_items` sli ON pvl.`value` = sli.`id`
                                   WHERE pv.`value` LIKE ? 
                                   AND cpm_art.`id` IS NOT NULL
                                   LIMIT 50";
                    
                    $catalog_binding = ['%' . $article . '%'];
                    if (!empty($manufacturer)) {
                        $catalog_sql = str_replace('LIMIT 50', 'AND sli.`value` LIKE ? LIMIT 50', $catalog_sql);
                        $catalog_binding[] = '%' . $manufacturer . '%';
                    }
                    
                    $catalog_query = $db_link->prepare($catalog_sql);
                    $catalog_query->execute($catalog_binding);
                    
                    while ($record = $catalog_query->fetch()) {
                        if (!empty($record['article'])) {
                            $local_products[] = [
                                'id' => 'local_catalog_' . $record['id'],
                                'name' => $record['caption'],
                                'alias' => 'local_catalog_' . $record['id'],
                                'url' => '/shop/product/' . $record['id'],
                                'description' => $record['caption'],
                                'article' => $record['article'],
                                'manufacturer' => $record['manufacturer'] ?: '',
                                'catalog_type' => 'local_catalog',
                                'catalog_name' => 'Каталог товаров',
                                'category' => [
                                    'id' => 'local_catalog',
                                    'name' => 'Каталог товаров',
                                    'url' => '/shop/'
                                ],
                                'images' => [[
                                    'id' => 1,
                                    'url' => '/content/files/images/no_image.png',
                                    'filename' => 'no_image.png'
                                ]],
                                'properties' => [],
                                'price_offers' => [[
                                    'price' => 0,
                                    'price_formatted' => 'Цена по запросу',
                                    'exist' => 0,
                                    'time_to_exe' => 0
                                ]],
                                'published' => true,
                                'source' => 'local_database'
                            ];
                        }
                    }
                }
                
                if (!empty($local_products)) {
                    $search_results_by_catalog['local_database'] = [
                        'catalog_name' => 'Локальная база данных',
                        'products_count' => count($local_products),
                        'products' => $local_products
                    ];
                }
                
                $all_found_products = array_merge($all_found_products, $local_products);
                $total_products_found += count($local_products);
                
            } catch (Exception $db_e) {
                
            }
        }
        
        
        $catalog_endpoints = [
            'akb' => 'akb',
            'disky' => 'disky', 
            'shiny' => 'shiny',
            'kolpaki' => 'kolpaki',
            'bolty_gayki_prostavki' => 'bolty_gayki_prostavki',
            'oil' => 'oil',
            'accessories' => 'accessories'
        ];
        
        
        foreach ($catalog_endpoints as $catalog_type => $endpoint) {
            try {
                
                $search_params = [
                    'login' => urlencode($DP_Config->ucats_login),
                    'password' => urlencode($DP_Config->ucats_password)
                ];
                
                if (!empty($article)) {
                    $search_params['article'] = urlencode($article);
                }
                if (!empty($manufacturer)) {
                    $search_params['manufacturer'] = urlencode($manufacturer);
                }
                
                $search_url = $DP_Config->ucats_url . "ucats/{$endpoint}/search.php?" . http_build_query($search_params);
                
                
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $search_url);
                curl_setopt($curl, CURLOPT_HEADER, 0);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                $result = curl_exec($curl);
                $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);
                
                if ($result === false || $http_code !== 200) {
                    continue; 
                }
                
                $data = json_decode($result, true);
                if (!is_array($data) || !isset($data['products']) || !is_array($data['products'])) {
                    continue; 
                }
                
                $catalog_products = [];
                foreach ($data['products'] as $index => $ucats_product) {
                    
                    $ucats_real_id = $ucats_product['id'] ?? $index;
                    $product_id = 'ucats_' . $catalog_type . '_' . $ucats_real_id;
                    
                    
                    $product_group = $ucats_product['ucats_group'] ?? null;
                    if ($product_group) {
                        $product_id = 'ucats_' . $catalog_type . '_' . $product_group . '_' . $ucats_real_id;
                    }
                    
                    
                    $image_path = '/content/files/images/no_image.png';
                    if (!empty($ucats_product['img']['value'])) {
                        $image_path = $ucats_product['img']['value'];
                    } elseif (!empty($ucats_product['img']) && is_string($ucats_product['img'])) {
                        $image_path = $ucats_product['img'];
                    }
                    
                    
                    $product = [
                        'id' => $product_id,
                        'name' => $ucats_product['name']['value'] ?? 'Товар UCats',
                        'alias' => $product_id,
                        'url' => '/shop/katalogi-ucats/' . $catalog_type . '/' . $product_id,
                        'description' => $ucats_product['description']['value'] ?? '',
                        'article' => $ucats_product['article']['value'] ?? '',
                        'manufacturer' => $ucats_product['manufacturer']['value'] ?? '',
                        'catalog_type' => $catalog_type,
                        'catalog_name' => ucfirst($catalog_type),
                        'group' => $product_group,
                        'category' => [
                            'id' => $catalog_type,
                            'name' => ucfirst($catalog_type),
                            'url' => '/shop/katalogi-ucats/' . $catalog_type
                        ],
                        'images' => [[
                            'id' => 1,
                            'url' => $image_path,
                            'filename' => basename($image_path)
                        ]],
                        'properties' => [],
                        'price_offers' => [[
                            'price' => 0,
                            'price_formatted' => 'Цена по запросу',
                            'exist' => 0,
                            'time_to_exe' => 0
                        ]],
                        'published' => true,
                        'source' => 'ucats'
                    ];
                    
                    $catalog_products[] = $product;
                    $all_found_products[] = $product;
                }
                
                if (!empty($catalog_products)) {
                    $search_results_by_catalog[$catalog_type] = [
                        'catalog_name' => ucfirst($catalog_type),
                        'products_count' => count($catalog_products),
                        'products' => $catalog_products
                    ];
                }
                
                $total_products_found += count($catalog_products);
                
            } catch (Exception $e) {
                
                continue;
            }
        }
        
        
        $total_pages = ceil($total_products_found / $limit);
        $offset = ($page - 1) * $limit;
        $paginated_products = array_slice($all_found_products, $offset, $limit);
        
        
        $all_sources = array_merge(array_keys($catalog_endpoints), $include_local ? ['local_database'] : []);
        
        
        $response = [
            'success' => true,
            'data' => $paginated_products,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_products' => $total_products_found,
                'per_page' => $limit,
                'has_next' => $page < $total_pages,
                'has_prev' => $page > 1,
                'next_page' => $page < $total_pages ? $page + 1 : null,
                'prev_page' => $page > 1 ? $page - 1 : null
            ],
            'filters' => [
                'article' => $article,
                'manufacturer' => $manufacturer,
                'search_query' => trim($article . ' ' . $manufacturer),
                'include_local' => $include_local
            ],
            'search_results_by_catalog' => $search_results_by_catalog,
            'catalogs_searched' => $all_sources,
            'catalogs_with_results' => array_keys($search_results_by_catalog)
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
    } catch (Exception $e) {
        http_response_code(400);
            echo json_encode([
                'success' => false,
            'error' => 'search_failed',
            'message' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'debug_db_search') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    try {
        $article = trim($_GET['article'] ?? '1704582');
        $manufacturer = trim($_GET['manufacturer'] ?? 'FORD');
        
        
        $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
        $db_link->query("SET NAMES utf8;");
        
        $debug_results = [];
        
        
        $sql1 = "SELECT * FROM `shop_docpart_prices_data` WHERE `article` LIKE ? LIMIT 10";
        $query1 = $db_link->prepare($sql1);
        $query1->execute(['%' . $article . '%']);
        $results1 = [];
        while ($record = $query1->fetch()) {
            $results1[] = [
                'article' => $record['article'],
                'manufacturer' => $record['manufacturer'],
                'name' => $record['name']
            ];
        }
        $debug_results['prices_by_article'] = [
            'sql' => $sql1,
            'params' => ['%' . $article . '%'],
            'count' => count($results1),
            'results' => $results1
        ];
        
        
        $sql2 = "SELECT * FROM `shop_docpart_prices_data` WHERE `article` LIKE ? AND `manufacturer` LIKE ? LIMIT 10";
        $query2 = $db_link->prepare($sql2);
        $query2->execute(['%' . $article . '%', '%' . $manufacturer . '%']);
        $results2 = [];
        while ($record = $query2->fetch()) {
            $results2[] = [
                'article' => $record['article'],
                'manufacturer' => $record['manufacturer'],
                'name' => $record['name']
            ];
        }
        $debug_results['prices_by_both'] = [
            'sql' => $sql2,
            'params' => ['%' . $article . '%', '%' . $manufacturer . '%'],
            'count' => count($results2),
            'results' => $results2
        ];
        
        
        $sql3 = "SELECT * FROM `shop_docpart_prices_data` WHERE `article` = ? AND `manufacturer` = ? LIMIT 10";
        $query3 = $db_link->prepare($sql3);
        $query3->execute([$article, $manufacturer]);
        $results3 = [];
        while ($record = $query3->fetch()) {
            $results3[] = [
                'article' => $record['article'],
                'manufacturer' => $record['manufacturer'],
                'name' => $record['name']
            ];
        }
        $debug_results['prices_exact'] = [
            'sql' => $sql3,
            'params' => [$article, $manufacturer],
            'count' => count($results3),
            'results' => $results3
        ];
        
        
        $sql4 = "SELECT * FROM `shop_docpart_prices_data` WHERE `manufacturer` LIKE ? LIMIT 5";
        $query4 = $db_link->prepare($sql4);
        $query4->execute(['%' . $manufacturer . '%']);
        $results4 = [];
        while ($record = $query4->fetch()) {
            $results4[] = [
                'article' => $record['article'],
                'manufacturer' => $record['manufacturer'],
                'name' => $record['name']
            ];
        }
        $debug_results['prices_by_manufacturer'] = [
            'sql' => $sql4,
            'params' => ['%' . $manufacturer . '%'],
            'count' => count($results4),
            'results' => $results4
        ];
        
        
        $sql5 = "SELECT * FROM `shop_stat_article_queries` WHERE `article` = ? AND `manufacturer` = ? LIMIT 10";
        $query5 = $db_link->prepare($sql5);
        $query5->execute([$article, $manufacturer]);
        $results5 = [];
        while ($record = $query5->fetch()) {
            $results5[] = [
                'article' => $record['article'],
                'manufacturer' => $record['manufacturer'],
                'name' => $record['name']
            ];
        }
        $debug_results['stat_queries'] = [
            'sql' => $sql5,
            'params' => [$article, $manufacturer],
            'count' => count($results5),
            'results' => $results5
        ];
        
        
        $sql6 = "SELECT * FROM `shop_stat_article_queries` WHERE `article` LIKE ? ORDER BY CHAR_LENGTH(`name`) DESC LIMIT 10";
        $query6 = $db_link->prepare($sql6);
        $query6->execute(['%' . $article . '%']);
        $results6 = [];
        while ($record = $query6->fetch()) {
            $results6[] = [
                'article' => $record['article'],
                'manufacturer' => $record['manufacturer'],
                'name' => $record['name']
            ];
        }
        $debug_results['stat_queries_by_article'] = [
            'sql' => $sql6,
            'params' => ['%' . $article . '%'],
            'count' => count($results6),
            'results' => $results6
        ];
        
        
        $table_info = [];
        
        
        $sql_desc1 = "DESCRIBE `shop_docpart_prices_data`";
        $query_desc1 = $db_link->prepare($sql_desc1);
        $query_desc1->execute();
        $table_info['shop_docpart_prices_data'] = $query_desc1->fetchAll(PDO::FETCH_ASSOC);
        
        
        $sql_desc2 = "DESCRIBE `shop_stat_article_queries`";
        $query_desc2 = $db_link->prepare($sql_desc2);
        $query_desc2->execute();
        $table_info['shop_stat_article_queries'] = $query_desc2->fetchAll(PDO::FETCH_ASSOC);
        
        
        $sql_tables = "SHOW TABLES LIKE 'shop_%'";
        $query_tables = $db_link->prepare($sql_tables);
        $query_tables->execute();
        $existing_tables = [];
        while ($table = $query_tables->fetch()) {
            $existing_tables[] = array_values($table)[0];
        }
        
        echo json_encode([
            'success' => true,
            'search_params' => [
                'article' => $article,
                'manufacturer' => $manufacturer
            ],
            'debug_results' => $debug_results,
            'table_structures' => $table_info,
            'existing_tables' => $existing_tables,
            'total_found_anywhere' => array_sum(array_column($debug_results, 'count'))
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'debug_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_obtaining_modes') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Obtaining.php");
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        $Obtaining = new Obtaining();
        $obtaining_modes = $Obtaining->obtaining_modes;
        
        
        $offices = [];
        if (file_exists($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php")) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
            
            
            $offices_query = $db_link->prepare('SELECT * FROM `shop_offices` WHERE 1 ORDER BY `id`');
            $offices_query->execute();
            
            while ($office = $offices_query->fetch()) {
                
                $latitude = 0;
                $longitude = 0;
                if (!empty($office['coordinates'])) {
                    $coords = explode(',', $office['coordinates']);
                    if (count($coords) >= 2) {
                        $latitude = (float)trim($coords[0]);
                        $longitude = (float)trim($coords[1]);
                    }
                }
                
                $offices[] = [
                    'id' => (int)$office['id'],
                    'name' => $office['caption'],
                    'city' => $office['city'],
                    'address' => $office['address'],
                    'phone' => $office['phone'],
                    'work_hours' => $office['timetable'],
                    'coordinates' => [
                        'latitude' => $latitude,
                        'longitude' => $longitude
                    ]
                ];
            }
        }
        
        
        $formatted_modes = [];
        foreach ($obtaining_modes as $mode) {
            $formatted_modes[] = [
                'id' => (int)$mode['id'],
                'name' => $mode['caption'],
                'handler' => $mode['handler'],
                'available' => $Obtaining->checkForAvailability($mode['id'])
            ];
        }
        
        echo json_encode([
            'success' => true,
            'obtaining_modes' => $formatted_modes,
            'offices' => $offices,
            'current_mode' => $Obtaining->obtaining_mode_id
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'get_obtaining_modes_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_sdek_settings') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        // Получаем настройки СДЭК из базы данных
        $sdek_query = $db_link->prepare('SELECT `parameters_values` FROM `shop_obtaining_modes` WHERE `handler` = ? AND `available` = 1 LIMIT 1;');
        $sdek_query->execute(array('sdek'));
        $sdek_record = $sdek_query->fetch();
        
        $settings = [];
        if ($sdek_record && !empty($sdek_record['parameters_values'])) {
            $settings = json_decode($sdek_record['parameters_values'], true);
        }
        
        // Значения по умолчанию - ПРИНУДИТЕЛЬНО Москва
        $defaultSettings = [
            'defaultCity' => 'Москва',
            'cityFrom' => 'Москва'
        ];
        
        // Объединяем с настройками из БД, но ПРИОРИТЕТ у Москвы
        $finalSettings = array_merge($settings, $defaultSettings);
        
        // Принудительно устанавливаем Москву
        $finalSettings['defaultCity'] = 'Москва';
        $finalSettings['cityFrom'] = 'Москва';
        
        // Логируем для отладки
        error_log('SDEK Settings API Response (Москва по умолчанию): ' . json_encode($finalSettings));
        
        echo json_encode([
            'success' => true,
            'settings' => $finalSettings
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'get_sdek_settings_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'remove_cart_item') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $cart_id = null;
        $session_token = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['cart_id'])) {
            $cart_id = (int)$_POST['cart_id'];
        } elseif (isset($json_data['cart_id'])) {
            $cart_id = (int)$json_data['cart_id'];
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (!$cart_id) {
            throw new Exception('Не указан ID товара в корзине');
        }
        
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        $user_id = DP_User::getUserId();
        
        
        if ($user_id > 0) {
            $session_id = 0;
            
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                }
            }
        } else {
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                    $session_id = 0;
                } else {
                    
                $session_id = $session_record['id'];
                }
            } else {
                
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    throw new Exception('Не передан токен сессии');
                }
                $session_id = $session_record["id"];
            }
        }
        
        
        $check_query = $db_link->prepare('SELECT `id` FROM `shop_carts` WHERE `id` = ? AND `user_id` = ? AND `session_id` = ?');
        $check_query->execute([$cart_id, $user_id, $session_id]);
        
        if (!$check_query->fetch()) {
            throw new Exception('Товар не найден в корзине');
        }
        
        
        $delete_query = $db_link->prepare('DELETE FROM `shop_carts` WHERE `id` = ? AND `user_id` = ? AND `session_id` = ?');
        if (!$delete_query->execute([$cart_id, $user_id, $session_id])) {
            throw new Exception('Ошибка удаления товара из корзины');
        }
        
        
        $delete_details_query = $db_link->prepare('DELETE FROM `shop_carts_details` WHERE `cart_record_id` = ?');
        $delete_details_query->execute([$cart_id]);
        
        
        $cart_count_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_count_query->execute([$user_id, $session_id]);
        $cart_total_items = $cart_count_query->fetchColumn();
        
        $cart_sum_query = $db_link->prepare('SELECT IFNULL(SUM(`price` * `count_need`), 0) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_sum_query->execute([$user_id, $session_id]);
        $cart_total_sum = $cart_sum_query->fetchColumn();
        
        echo json_encode([
            'success' => true,
            'message' => 'Товар удален из корзины',
            'cart_id' => $cart_id,
            'cart_total_items' => (int)$cart_total_items,
            'cart_total_sum' => (float)$cart_total_sum,
            'cart_total_sum_formatted' => number_format($cart_total_sum, 2, '.', ' ') . ' руб.'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'remove_cart_item_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'set_obtaining_mode') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $obtaining_mode = null;
        $office_id = null;
        $delivery_address = null;
        $additional_params = [];
        $session_token = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['obtaining_mode'])) {
            $obtaining_mode = (int)$_POST['obtaining_mode'];
        } elseif (isset($json_data['obtaining_mode'])) {
            $obtaining_mode = (int)$json_data['obtaining_mode'];
        }
        
        if (isset($_POST['office_id'])) {
            $office_id = (int)$_POST['office_id'];
        } elseif (isset($json_data['office_id'])) {
            $office_id = (int)$json_data['office_id'];
        }
        
        if (isset($_POST['delivery_address'])) {
            $delivery_address = $_POST['delivery_address'];
        } elseif (isset($json_data['delivery_address'])) {
            $delivery_address = $json_data['delivery_address'];
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        if (isset($json_data['additional_params'])) {
            $additional_params = $json_data['additional_params'];
        }
        
        
        $user_id = DP_User::getUserId();

        global $db_link;
        
        
        if ($user_id > 0) {
            $session_id = 0;
            
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                }
            }
        } else {
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                    $session_id = 0;
                } else {
                    
                $session_id = $session_record['id'];
                }
            } else {
                
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    throw new Exception('Не передан токен сессии. Для неавторизованных пользователей обязательно передавать session_token');
                }
                $session_id = $session_record["id"];
            }
        }
        
        if (!$obtaining_mode) {
            throw new Exception('Не указан способ получения');
        }
        
        
        require_once($_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Obtaining.php");
        $Obtaining = new Obtaining();
        
        if (!$Obtaining->checkForAvailability($obtaining_mode)) {
            throw new Exception('Выбранный способ доставки недоступен');
        }
        
        
        $how_get_data = [
            'mode' => $obtaining_mode
        ];
        
        
        if ($obtaining_mode == 1) { 
            if (!$office_id) {
                throw new Exception('Для самовывоза необходимо указать офис');
            }
            
            
            $office_query = $db_link->prepare('SELECT `id`, `caption` FROM `shop_offices` WHERE `id` = ?');
            $office_query->execute([$office_id]);
            $office = $office_query->fetch();
            
            if (!$office) {
                throw new Exception('Указанный офис не найден');
            }
            
            $how_get_data['office_id'] = $office_id;
            $how_get_data['office_name'] = $office['caption'];
        }
        
        
        if ($obtaining_mode != 1 && !empty($delivery_address)) {
            $how_get_data['delivery_address'] = $delivery_address;
        }
        
        
        if (!empty($additional_params)) {
            $how_get_data = array_merge($how_get_data, $additional_params);
        }
        
        
        $cookie_value = json_encode($how_get_data);
        setcookie('how_get', $cookie_value, time() + 3600 * 24 * 30, '/'); 
        
        echo json_encode([
            'success' => true,
            'message' => 'Способ получения сохранен',
            'how_get_data' => $how_get_data
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'set_obtaining_mode_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'validate_checkout') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $phone = null;
        $email = null;
        $session_token = null;
        $obtaining_mode = null;
        $office_id = null;
        $users_agreement = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['phone'])) {
            $phone = trim($_POST['phone']);
        } elseif (isset($json_data['phone'])) {
            $phone = trim($json_data['phone']);
        }
        
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);
        } elseif (isset($json_data['email'])) {
            $email = trim($json_data['email']);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_POST['obtaining_mode'])) {
            $obtaining_mode = (int)$_POST['obtaining_mode'];
        } elseif (isset($json_data['obtaining_mode'])) {
            $obtaining_mode = (int)$json_data['obtaining_mode'];
        }
        
        if (isset($_POST['office_id'])) {
            $office_id = (int)$_POST['office_id'];
        } elseif (isset($json_data['office_id'])) {
            $office_id = (int)$json_data['office_id'];
        }
        
        if (isset($_POST['users_agreement'])) {
            $users_agreement = $_POST['users_agreement'];
        } elseif (isset($json_data['users_agreement'])) {
            $users_agreement = $json_data['users_agreement'];
        }
        
        $user_id = DP_User::getUserId();
        $errors = [];
        
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }

        
        if ($user_id > 0) {
            $session_id = 0;
            
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    $errors[] = 'Недействительный токен сессии';
        } else {
                    
                    if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                        $user_id = $session_record['user_id'];
                    }
                }
            }
        } else {
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    $errors[] = 'Недействительный токен сессии';
                } else {
                    
                    if ($session_record['user_id'] > 0) {
                        $user_id = $session_record['user_id'];
                        $session_id = 0;
                    } else {
                        
                    $session_id = $session_record['id'];
                    }
                }
            } else {
                
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    $errors[] = 'Не передан токен сессии';
                } else {
                    $session_id = $session_record["id"];
                }
            }
        }
        
        
        if (empty($errors)) {
            $cart_check_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
            $cart_check_query->execute([$user_id, $session_id]);
            
            if ($cart_check_query->fetchColumn() == 0) {
                $errors[] = 'Корзина пуста';
            }
        }
        
        
        $how_get_valid = false;
        if (!empty($obtaining_mode)) {
            
            require_once($_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Obtaining.php");
            $Obtaining = new Obtaining();
            
            if ($Obtaining->checkForAvailability($obtaining_mode)) {
                
                if ($obtaining_mode == 1) {
                    if (!empty($office_id)) {
                        
                        $office_query = $db_link->prepare('SELECT `id` FROM `shop_offices` WHERE `id` = ?');
                        $office_query->execute([$office_id]);
                        if ($office_query->fetch()) {
                            $how_get_valid = true;
                        } else {
                            $errors[] = 'Указанный офис не найден';
                        }
                    } else {
                        $errors[] = 'Для самовывоза необходимо указать офис';
                    }
                } else {
                    $how_get_valid = true;
                }
            } else {
                $errors[] = 'Выбранный способ доставки недоступен';
            }
        } else {
            
            if (!isset($_COOKIE["how_get"])) {
                $errors[] = 'Не выбран способ получения заказа';
            } else {
                $how_get = json_decode($_COOKIE["how_get"], true);
                if (!$how_get || !isset($how_get["mode"])) {
                    $errors[] = 'Некорректный способ получения заказа';
                } else {
                    $how_get_valid = true;
                }
            }
        }
        
        
        $users_agreement_valid = false;
        if (!empty($users_agreement) && ($users_agreement === "yes" || $users_agreement === true || $users_agreement === "true")) {
            $users_agreement_valid = true;
        } elseif (isset($_COOKIE["users_agreement"]) && $_COOKIE["users_agreement"] == "yes") {
            $users_agreement_valid = true;
        }
        
        if (!$users_agreement_valid) {
            $errors[] = 'Необходимо принять пользовательское соглашение';
        }
        
        
        if ($user_id == 0) {
            
            if (!isset($DP_Config->order_without_auth) || $DP_Config->order_without_auth != 1) {
                $errors[] = 'Заказ может оформить только зарегистрированный покупатель';
            } else {
                
                if (empty($phone)) {
                    $errors[] = 'Необходимо указать телефон';
                } else {
                    
                    $phone_clean = preg_replace('/[^0-9+]/', '', $phone);
                    if (strlen($phone_clean) < 10) {
                        $errors[] = 'Некорректный формат телефона';
                    }
                }
                
                
                if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Некорректный формат email';
                }
            }
        }
        
        $is_valid = empty($errors);
        
        echo json_encode([
            'success' => true,
            'is_valid' => $is_valid,
            'errors' => $errors,
            'user_authorized' => $user_id > 0,
            'validation_details' => [
                'cart_not_empty' => !in_array('Корзина пуста', $errors),
                'obtaining_mode_set' => $how_get_valid,
                'users_agreement_accepted' => $users_agreement_valid,
                'contacts_valid' => $user_id > 0 || (!in_array('Необходимо указать телефон', $errors) && !in_array('Некорректный формат телефона', $errors))
            ]
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'validate_checkout_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}



if (isset($_GET['action']) && $_GET['action'] === 'create_order') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $phone = null;
        $email = null;
        $comment = null;
        $session_token = null;
        $obtaining_mode = null;
        $office_id = null;
        $users_agreement = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['phone'])) {
            $phone = trim($_POST['phone']);
        } elseif (isset($json_data['phone'])) {
            $phone = trim($json_data['phone']);
        }
        
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);
        } elseif (isset($json_data['email'])) {
            $email = trim($json_data['email']);
        }
        
        if (isset($_POST['comment'])) {
            $comment = trim($_POST['comment']);
        } elseif (isset($json_data['comment'])) {
            $comment = trim($json_data['comment']);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_POST['obtaining_mode'])) {
            $obtaining_mode = (int)$_POST['obtaining_mode'];
        } elseif (isset($json_data['obtaining_mode'])) {
            $obtaining_mode = (int)$json_data['obtaining_mode'];
        }
        
        if (isset($_POST['office_id'])) {
            $office_id = (int)$_POST['office_id'];
        } elseif (isset($json_data['office_id'])) {
            $office_id = (int)$json_data['office_id'];
        }
        
        if (isset($_POST['users_agreement'])) {
            $users_agreement = $_POST['users_agreement'];
        } elseif (isset($json_data['users_agreement'])) {
            $users_agreement = $json_data['users_agreement'];
        }
        
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        $user_id = DP_User::getUserId();
        
        
        if ($user_id > 0) {
            $session_id = 0;
            
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                }
            }
        } else {
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                    $session_id = 0;
                } else {
                    
                $session_id = $session_record['id'];
                }
            } else {
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    throw new Exception('Не передан токен сессии');
                }
                $session_id = $session_record["id"];
            }
        }
        
        
        
        
        $users_agreement_valid = false;
        if (!empty($users_agreement) && ($users_agreement === "yes" || $users_agreement === true || $users_agreement === "true")) {
            $users_agreement_valid = true;
        } elseif (isset($_COOKIE["users_agreement"]) && $_COOKIE["users_agreement"] == "yes") {
            $users_agreement_valid = true;
        }
        
        if (!$users_agreement_valid) {
            throw new Exception("Не принято пользовательское соглашение");
        }
        
        
        $how_get = null;
        if (!empty($obtaining_mode)) {
            
            require_once($_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Obtaining.php");
            $Obtaining = new Obtaining();
            
            if (!$Obtaining->checkForAvailability($obtaining_mode)) {
                throw new Exception("Выбранный способ доставки недоступен");
            }
            
            
            $how_get = ['mode' => $obtaining_mode];
            
            
            if ($obtaining_mode == 1) {
                if (empty($office_id)) {
                    throw new Exception("Для самовывоза необходимо указать офис");
                }
                
                
                $office_query = $db_link->prepare('SELECT `id`, `caption` FROM `shop_offices` WHERE `id` = ?');
                $office_query->execute([$office_id]);
                $office = $office_query->fetch();
                
                if (!$office) {
                    throw new Exception("Указанный офис не найден");
                }
                
                $how_get['office_id'] = $office_id;
                $how_get['office_name'] = $office['caption'];
            }
        } else {
            
            if (!isset($_COOKIE["how_get"])) {
                throw new Exception("Не определен способ получения заказа");
            }
            
            $how_get = json_decode($_COOKIE["how_get"], true);
            if (!$how_get || !isset($how_get["mode"])) {
                throw new Exception("Некорректный способ получения заказа");
            }
        }
        
        
        $check_cart_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $check_cart_query->execute([$user_id, $session_id]);
        if ($check_cart_query->fetchColumn() == 0) {
            throw new Exception("Корзина пуста");
        }
        
        
        if ($user_id == 0) {
            if (!isset($DP_Config->order_without_auth) || $DP_Config->order_without_auth != 1) {
                throw new Exception("Заказ может оформить только зарегистрированный покупатель");
            }
            
            if (empty($phone)) {
                throw new Exception("Не указан телефон для неавторизованного покупателя");
            }
            
            
            $phone_clean = preg_replace('/[^0-9+]/', '', $phone);
            if (strlen($phone_clean) < 10) {
                throw new Exception("Некорректный формат телефона");
            }
            
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Некорректный формат email");
            }
        }
        
        
        if (!$db_link->beginTransaction()) {
            throw new Exception("Не удалось стартовать транзакцию");
        }
        
        $time = time();
        
        
        $status_query = $db_link->prepare('SELECT `id` FROM `shop_orders_statuses_ref` WHERE `for_created` = 1');
        $status_query->execute();
        $status_record = $status_query->fetch();
        $for_created_status = $status_record ? $status_record["id"] : 1;
        
        
        $office_executer = 0;
        if ($how_get["mode"] == 1 && isset($how_get["office_id"])) {
            $office_executer = (int)$how_get["office_id"];
        }
        
        
        $order_insert_query = $db_link->prepare('
            INSERT INTO `shop_orders` (
                `user_id`, `session_id`, `time`, `successfully_created`, `status`, 
                `paid`, `how_get`, `how_get_json`, `phone_not_auth`, `email_not_auth`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        
        $execute_result = $order_insert_query->execute([
            $user_id,
            $session_id,
            $time,
            0,
            $for_created_status,
            0,
            $how_get["mode"],
            json_encode($how_get),
            $user_id == 0 ? $phone : '',
            $user_id == 0 ? $email : ''
        ]);
        
        if (!$execute_result) {
            $error_info = $order_insert_query->errorInfo();
            throw new Exception("SQL ошибка при создании заказа: " . $error_info[2]);
        }
        
        $order_id = $db_link->lastInsertId();
        
        if (!$order_id) {
            throw new Exception("Ошибка создания заказа: не получен ID заказа");
        }
        
        
        $cart_items_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $cart_items_query->execute([$user_id, $session_id]);
        
        $order_total = 0;
        $items_count = 0;
        $office_executer = 0;
        $t2_office_id_first = 0;
        
        while ($cart_item = $cart_items_query->fetch()) {
            $item_total = $cart_item['price'] * $cart_item['count_need'];
            $order_total += $item_total;
            $items_count++;
            
            
            $order_item_query = $db_link->prepare('
                INSERT INTO `shop_orders_items` (
                    `order_id`, `product_type`, `product_id`, `price`, `count_need`,
                    `t2_manufacturer`, `t2_article`, `t2_article_show`, `t2_name`,
                    `t2_exist`, `t2_time_to_exe`, `t2_time_to_exe_guaranteed`,
                    `t2_storage_id`, `t2_office_id`, `t2_probability`, `t2_min_order`,
                    `t2_product_json`, `t2_json_params`
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            
            $order_item_query->execute([
                $order_id,
                $cart_item['product_type'],
                $cart_item['product_id'],
                $cart_item['price'],
                $cart_item['count_need'],
                $cart_item['t2_manufacturer'],
                $cart_item['t2_article'],
                $cart_item['t2_article_show'],
                $cart_item['t2_name'],
                $cart_item['t2_exist'],
                $cart_item['t2_time_to_exe'],
                $cart_item['t2_time_to_exe_guaranteed'],
                $cart_item['t2_storage_id'],
                $cart_item['t2_office_id'],
                $cart_item['t2_probability'],
                $cart_item['t2_min_order'],
                $cart_item['t2_product_json'],
                $cart_item['t2_json_params']
            ]);
            
            $order_item_id = $db_link->lastInsertId();
            
            
            if ($cart_item['t2_office_id'] > 0) {
                $t2_office_id_first = $cart_item['t2_office_id'];
                if ($office_executer == 0) {
                    $office_executer = $cart_item['t2_office_id'];
                }
            }
            
            
            $cart_details_query = $db_link->prepare('SELECT * FROM `shop_carts_details` WHERE `cart_record_id` = ?');
            $cart_details_query->execute([$cart_item['id']]);
            
            while ($cart_detail = $cart_details_query->fetch()) {
                $order_detail_query = $db_link->prepare('
                    INSERT INTO `shop_orders_items_details` (
                        `order_item_id`, `storage_id`, `price`, `exist`, `time_to_exe`,
                        `time_to_exe_guaranteed`, `probability`, `min_order`
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ');
                
                $order_detail_query->execute([
                    $order_item_id,
                    $cart_detail['storage_id'],
                    $cart_detail['price'],
                    $cart_detail['exist'],
                    $cart_detail['time_to_exe'],
                    $cart_detail['time_to_exe_guaranteed'],
                    $cart_detail['probability'],
                    $cart_detail['min_order']
                ]);
            }
        }
        
        
        $clear_cart_query = $db_link->prepare('DELETE FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?');
        $clear_cart_query->execute([$user_id, $session_id]);
        
        $clear_cart_details_query = $db_link->prepare('
            DELETE FROM `shop_carts_details` 
            WHERE `cart_record_id` NOT IN (SELECT `id` FROM `shop_carts`)
        ');
        $clear_cart_details_query->execute();
        
        
        if ($how_get["mode"] == 1 && isset($how_get["office_id"])) {
            $office_executer = (int)$how_get["office_id"];
        }
        
        
        
        if ($office_executer == 0) {
            $office_executer = $t2_office_id_first;
        }
        
        
        if ($office_executer == 0) {
            $first_office_query = $db_link->prepare('SELECT `id` FROM `shop_offices` WHERE `active` = 1 ORDER BY `id` ASC LIMIT 1');
            $first_office_query->execute();
            $first_office = $first_office_query->fetch();
            if ($first_office) {
                $office_executer = $first_office['id'];
            }
        }
        
        
        if ($office_executer > 0) {
            $update_order_query = $db_link->prepare('UPDATE `shop_orders` SET `successfully_created` = 1, `office_id` = ? WHERE `id` = ?');
            if (!$update_order_query->execute([$office_executer, $order_id])) {
                throw new Exception("Ошибка обновления заказа с офисом-исполнителем");
            }
        }
        
        
        setcookie('how_get', '', time() - 3600, '/');
        
        
        $db_link->commit();
        
        
        if (file_exists($_SERVER["DOCUMENT_ROOT"]."/content/notifications/notify_helper.php")) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/notifications/notify_helper.php");
            
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Заказ успешно создан',
            'order_id' => (int)$order_id,
            'order_total' => $order_total,
            'order_total_formatted' => number_format($order_total, 2, '.', ' ') . ' руб.',
            'items_count' => $items_count,
            'order_url' => $user_id > 0 ? "/shop/orders/{$order_id}" : "/shop/order_not_authorized/{$order_id}",
            'created_time' => $time,
            'created_time_formatted' => date('Y-m-d H:i:s', $time)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        
        if ($db_link->inTransaction()) {
            $db_link->rollback();
        }
        
        
        error_log("Create order error: " . $e->getMessage());
        error_log("Create order trace: " . $e->getTraceAsString());
        
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'create_order_failed',
            'message' => $e->getMessage(),
            'debug_info' => [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}





if (isset($_GET['action']) && $_GET['action'] === 'get_checkout_summary') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        $user_id = DP_User::getUserId();
        
        
        if ($user_id > 0) {
            $session_id = 0;
            
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] != $user_id && $session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                }
            }
        } else {
            
            if (!empty($session_token)) {
                
                $session_check_query = $db_link->prepare('SELECT `id`, `user_id` FROM `sessions` WHERE `session` = ?');
                $session_check_query->execute([$session_token]);
                $session_record = $session_check_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                
                if ($session_record['user_id'] > 0) {
                    $user_id = $session_record['user_id'];
                    $session_id = 0;
                } else {
                    
                $session_id = $session_record['id'];
                }
            } else {
                $session_record = DP_User::getUserSession();
                if ($session_record == false) {
                    throw new Exception('Не передан токен сессии');
                }
                $session_id = $session_record["id"];
            }
        }
        
        
        $cart_items_query = $db_link->prepare('
            SELECT 
                `id`,
                `product_type`,
                `product_id`,
                `price`,
                `count_need`,
                `t2_manufacturer`,
                `t2_article`,
                `t2_article_show`,
                `t2_name`,
                `t2_exist`,
                `t2_time_to_exe`,
                `t2_time_to_exe_guaranteed`
            FROM `shop_carts` 
            WHERE `user_id` = ? AND `session_id` = ? AND `checked_for_order` = 1
            ORDER BY `time` DESC
        ');
        $cart_items_query->execute([$user_id, $session_id]);
        
        $items = [];
        $total_sum = 0;
        
        while ($cart_item = $cart_items_query->fetch(PDO::FETCH_ASSOC)) {
            $item_price = (float)$cart_item['price'];
            $item_count = (int)$cart_item['count_need'];
            $item_total = $item_price * $item_count;
            $total_sum += $item_total;
            
            
            $time_to_exe = '';
            if ($cart_item['t2_time_to_exe'] < $cart_item['t2_time_to_exe_guaranteed']) {
                $time_to_exe = $cart_item['t2_time_to_exe'] . ' - ' . $cart_item['t2_time_to_exe_guaranteed'];
            } else {
                $time_to_exe = $cart_item['t2_time_to_exe'];
            }
            
            if ($time_to_exe == 0) {
                $time_to_exe = 'На складе';
            } else {
                $time_to_exe = $time_to_exe . ' дн.';
            }
            
            $items[] = [
                'cart_id' => (int)$cart_item['id'],
                'name' => $cart_item['t2_name'],
                'manufacturer' => $cart_item['t2_manufacturer'],
                'article' => $cart_item['t2_article_show'],
                'price' => $item_price,
                'price_formatted' => number_format($item_price, 2, '.', ' ') . ' руб.',
                'count' => $item_count,
                'total_price' => $item_total,
                'total_price_formatted' => number_format($item_total, 2, '.', ' ') . ' руб.',
                'time_to_exe' => $time_to_exe,
                'exist' => (int)$cart_item['t2_exist']
            ];
        }
        
        if (empty($items)) {
            throw new Exception('Корзина пуста или товары не выбраны для заказа');
        }
        
        
        $obtaining_info = null;
        if (isset($_COOKIE["how_get"])) {
            $how_get = json_decode($_COOKIE["how_get"], true);
            if ($how_get) {
                $obtaining_info = $how_get;
                
                
                require_once($_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Obtaining.php");
                $Obtaining = new Obtaining();
                
                foreach ($Obtaining->obtaining_modes as $mode) {
                    if ($mode['id'] == $how_get['mode']) {
                        $obtaining_info['mode_name'] = $mode['caption'];
                        break;
                    }
                }
                
                
                if (isset($how_get['office_id'])) {
                    $office_query = $db_link->prepare('SELECT * FROM `shop_offices` WHERE `id` = ?');
                    $office_query->execute([$how_get['office_id']]);
                    $office = $office_query->fetch();
                    
                    if ($office) {
                        $obtaining_info['office_info'] = [
                            'id' => (int)$office['id'],
                            'name' => $office['name'],
                            'city' => $office['city'],
                            'address' => $office['address'],
                            'phone' => $office['phone'],
                            'work_hours' => $office['work_hours']
                        ];
                    }
                }
            }
        }
        
        
        $user_info = null;
        if ($user_id > 0) {
            $user_query = $db_link->prepare('SELECT `name`, `phone`, `email` FROM `users` WHERE `id` = ?');
            $user_query->execute([$user_id]);
            $user_data = $user_query->fetch();
            
            if ($user_data) {
                $user_info = [
                    'name' => $user_data['name'],
                    'phone' => $user_data['phone'],
                    'email' => $user_data['email']
                ];
            }
        }
        
        echo json_encode([
            'success' => true,
            'items' => $items,
            'total_items' => count($items),
            'total_sum' => $total_sum,
            'total_sum_formatted' => number_format($total_sum, 2, '.', ' ') . ' руб.',
            'obtaining_info' => $obtaining_info,
            'user_info' => $user_info,
            'user_authorized' => $user_id > 0
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'get_checkout_summary_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'debug_order') {
    header('Content-Type: application/json; charset=utf-8');
    
    $order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
    
    if ($order_id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Не указан order_id'], JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    try {
        
        $order_query = $db_link->prepare('SELECT * FROM `shop_orders` WHERE `id` = ?');
        $order_query->execute([$order_id]);
        $order = $order_query->fetch();
        
        if (!$order) {
            echo json_encode(['success' => false, 'error' => 'Заказ не найден'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        $offices_query = $db_link->prepare('SELECT * FROM `shop_offices`');
        $offices_query->execute();
        $offices = [];
        while ($office = $offices_query->fetch()) {
            $offices[] = $office;
        }
        
        
        $items_query = $db_link->prepare('SELECT * FROM `shop_orders_items` WHERE `order_id` = ?');
        $items_query->execute([$order_id]);
        $items = [];
        while ($item = $items_query->fetch()) {
            $items[] = $item;
        }
        
        echo json_encode([
            'success' => true,
            'order' => $order,
            'offices' => $offices,
            'items' => $items
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'auth') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $db_link = new PDO("mysql:host={$DP_Config['db_host']};dbname={$DP_Config['db_name']};charset=utf8mb4", $DP_Config['db_user'], $DP_Config['db_pass']);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        $user_session = DP_User::getUserSession();
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        $code = null;
        $name = null;
        $surname = null;
        $session_data_param = null;
        
        if (isset($_POST['code'])) {
            $code = $_POST['code'];
        } elseif (isset($json_data['code'])) {
            $code = $json_data['code'];
        }
        
        if (isset($_POST['name'])) {
            $name = trim($_POST['name']);
        } elseif (isset($json_data['name'])) {
            $name = trim($json_data['name']);
        }
        
        if (isset($_POST['surname'])) {
            $surname = trim($_POST['surname']);
        } elseif (isset($json_data['surname'])) {
            $surname = trim($json_data['surname']);
        }
        
        
        if (isset($_POST['session_data'])) {
            $session_data_param = $_POST['session_data'];
        } elseif (isset($json_data['session_data'])) {
            $session_data_param = $json_data['session_data'];
        }
        
        if (empty($code)) {
            throw new Exception('Не указан код подтверждения');
        }
        
        
        if (!empty($session_data_param)) {
            
            $auth_contact = $session_data_param['contact'] ?? null;
            $auth_contact_type = $session_data_param['contact_type'] ?? null;
            $action_type = $session_data_param['action_type'] ?? null;
            $session_token = $session_data_param['session_token'] ?? null;
            $code_expires = $session_data_param['code_expires'] ?? null;
            
            if ($code_expires && $code_expires < time()) {
                throw new Exception('Истекло время жизни кода. Отправьте код заново');
            }
            
            
            if ($session_token) {
                $session_query = $db_link->prepare("SELECT * FROM `sessions` WHERE `session` = ?");
                $session_query->execute([$session_token]);
                $session_record = $session_query->fetch();
                
                if (!$session_record) {
                    throw new Exception('Недействительный токен сессии');
                }
                
                $faCode = $session_record["2fa_code"] ?? null;
                $faAttempts = (int) ($session_record["2fa_attempts"] ?? 0);
                $current_session_token = $session_token;
            } else {
                throw new Exception('Не передан токен сессии');
            }
        } else {
            
            $session_data = json_decode($user_session["data"], true);
            $auth_contact = $session_data['contact'] ?? null;
            $auth_contact_type = $session_data['contact_type'] ?? null;
            $action_type = $session_data['action_type'] ?? null;
            $faCode = $user_session["2fa_code"] ?? null;
            $faAttempts = (int) ($user_session["2fa_attempts"] ?? 0);
            $current_session_token = $user_session["session"];
            
            if (isset($session_data["expireFaCode"]) && $session_data["expireFaCode"] < time()) {
                throw new Exception('Истекло время жизни кода. Отправьте код заново');
            }
        }
        
        if ($faAttempts < 1) {
            throw new Exception('Количество попыток исчерпано');
        }
        
        if ($faCode !== $code) {
            $faAttempts = $faAttempts - 1;
            $sqlUpdateAttempt = $db_link->prepare("UPDATE `sessions` SET `2fa_attempts` = ? WHERE `session` = ?");
            $sqlUpdateAttempt->execute([$faAttempts, $current_session_token]);
            throw new Exception('Неправильный код. Осталось попыток: ' . $faAttempts);
        }
        
        if (empty($auth_contact) || empty($auth_contact_type) || empty($action_type)) {
            throw new Exception('Отсутствуют данные в сессии. Повторите отправку кода');
        }
        
        $auth_record = false;
        $is_new_user = false;
        
        if ($action_type === 'login') {
            
            $auth_query = $db_link->prepare('SELECT * FROM `users` WHERE `'.$auth_contact_type.'`=? AND `'.$auth_contact_type.'_confirmed` = ? AND `unlocked` = ?');
            $auth_query->execute([$auth_contact, 1, 1]);
            $auth_record = $auth_query->fetch();
            
        } elseif ($action_type === 'register') {
            
            
            
            $exists_query = $db_link->prepare('SELECT COUNT(*) FROM `users` WHERE `'.$auth_contact_type.'` = ?');
            $exists_query->execute([$auth_contact]);
            if ($exists_query->fetchColumn() > 0) {
                throw new Exception('Пользователь с таким контактом уже существует');
            }
            
            
            
            if (!isset($DP_Config)) {
                require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            }
            
            $auto_password = rand(1000, 1000000000);
            
            
            $reg_variant_query = $db_link->prepare("SELECT `id` FROM `reg_variants` ORDER BY `order`, `id` ASC LIMIT 1");
            $reg_variant_query->execute();
            $reg_variant_record = $reg_variant_query->fetch();
            $reg_variant = $reg_variant_record ? (int) $reg_variant_record['id'] : 1;
            
            
            $sql_fields = [$auth_contact_type, 'reg_variant', 'password', $auth_contact_type.'_confirmed', 'time_registered', 'unlocked'];
            $sql_values = ['?', '?', '?', '?', '?', '?'];
            $insert_params = [
                htmlentities($auth_contact), 
                $reg_variant, 
                md5($auto_password.$DP_Config->secret_succession), 
                1, 
                time(), 
                1
            ];
            
            
            
            
            $sql = 'INSERT INTO `users` (`' . implode('`, `', $sql_fields) . '`) VALUES (' . implode(', ', $sql_values) . ')';
            $insert_user_query = $db_link->prepare($sql);
            
            try {
                $insert_result = $insert_user_query->execute($insert_params);
                
                if (!$insert_result) {
                    $error_info = $insert_user_query->errorInfo();
                    throw new Exception('Ошибка создания учетной записи пользователя - execute returned false. Error info: ' . json_encode($error_info));
                }
            } catch (PDOException $e) {
                throw new Exception('Ошибка базы данных при создании пользователя: ' . $e->getMessage() . 
                    '. SQL: ' . $sql .
                    '. Params: ' . json_encode($insert_params) .
                    '. Auth contact: ' . $auth_contact . 
                    '. Contact type: ' . $auth_contact_type);
            }
            
            $user_id = $db_link->lastInsertId();
            
            
            if (!empty($name)) {
                $db_link->prepare('INSERT INTO `users_profiles` (`user_id`, `data_key`, `data_value`) VALUES (?, ?, ?)')->execute([$user_id, 'name', htmlentities($name)]);
            }
            if (!empty($surname)) {
                $db_link->prepare('INSERT INTO `users_profiles` (`user_id`, `data_key`, `data_value`) VALUES (?, ?, ?)')->execute([$user_id, 'surname', htmlentities($surname)]);
            }
            
            
            $reg_group_query = $db_link->prepare('SELECT * FROM `groups` WHERE `for_registrated` = 1');
            $reg_group_query->execute();
            $reg_group_record = $reg_group_query->fetch();
            if ($reg_group_record) {
                $db_link->prepare('INSERT INTO `users_groups_bind` (`user_id`, `group_id`) VALUES (?, ?)')->execute([$user_id, $reg_group_record['id']]);
            }
            
            
            $auth_query = $db_link->prepare('SELECT * FROM `users` WHERE `user_id` = ?');
            $auth_query->execute([$user_id]);
            $auth_record = $auth_query->fetch();
            $is_new_user = true;
        }
        
        if (!$auth_record) {
            throw new Exception($action_type === 'login' ? 'Неверные данные для входа' : 'Ошибка при регистрации');
        }
        
        
        $user_id = $auth_record["user_id"];
        $time = time();
        
        
        
        if (!isset($DP_Config)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
        }
        $session_succession = md5($auth_contact.$time.$DP_Config->secret_succession);
        
        
        $csrf_guard_key = sha1($DP_Config->secret_succession . $session_succession . $_SERVER["REMOTE_ADDR"] . $_SERVER["HTTP_USER_AGENT"]);
        
        
        $last_activity_limit = time() - 2592000;
        $db_link->prepare("DELETE FROM `users_options` WHERE `session_id` IN (SELECT `id` FROM `sessions` WHERE `user_id` = ? AND `last_activiti_time` < ?)")->execute([$user_id, $last_activity_limit]);
        $db_link->prepare("DELETE FROM `sessions` WHERE `user_id` = ? AND `last_activiti_time` < ?")->execute([$user_id, $last_activity_limit]);
        
        
        $insert_session_query = $db_link->prepare('INSERT INTO `sessions` (`session`, `user_id`, `time`, `data`, `csrf_guard_key`, `last_activiti_time`) VALUES (?, ?, ?, ?, ?, ?)');
        $insert_session_result = $insert_session_query->execute([$session_succession, $user_id, $time, '', $csrf_guard_key, $time]);
        
        if (!$insert_session_result) {
            throw new Exception('Ошибка создания сессии');
        }
        
        
        if (isset($_COOKIE["session"])) {
            $guest_cart_query = $db_link->prepare("SELECT `id` FROM `shop_carts` WHERE `user_id` = 0 AND `session_id` = (SELECT `id` FROM `sessions` WHERE `session` = ?)");
            $guest_cart_query->execute([str_replace(' ', '', $_COOKIE["session"])]);
            
            while ($shop_cart = $guest_cart_query->fetch()) {
                if ((int) $shop_cart['id'] > 0) {
                    $db_link->prepare('UPDATE `shop_carts` SET `user_id` = ?, `session_id` = 0 WHERE `id` = ?')->execute([$user_id, $shop_cart['id']]);
                }
            }
        }
        
        
        $user_profile = [
            'user_id' => $user_id,
            'email' => $auth_record['email'] ?? '',
            'phone' => $auth_record['phone'] ?? '',
            'email_confirmed' => (int)($auth_record['email_confirmed'] ?? 0),
            'phone_confirmed' => (int)($auth_record['phone_confirmed'] ?? 0)
        ];
        
        
        $profile_query = $db_link->prepare('SELECT * FROM `users_profiles` WHERE `user_id` = ? AND `data_key` IN (?, ?)');
        $profile_query->execute([$user_id, 'name', 'surname']);
        while ($profile_record = $profile_query->fetch()) {
            $user_profile[$profile_record['data_key']] = $profile_record['data_value'];
        }
        
        
        if (!isset($user_profile['name'])) $user_profile['name'] = '';
        if (!isset($user_profile['surname'])) $user_profile['surname'] = '';
        
        echo json_encode([
            'success' => true,
            'action' => $action_type,
            'is_new_user' => $is_new_user,
            'message' => $is_new_user ? 'Регистрация прошла успешно' : 'Вход выполнен успешно',
            'user_profile' => $user_profile,
            'session_token' => $session_succession,
            'csrf_guard_key' => $csrf_guard_key,
            'expires' => $time + (30 * 24 * 60 * 60), 
            'redirect_url' => '/users/profile'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'send_auth_code') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $db_link = new PDO("mysql:host={$DP_Config['db_host']};dbname={$DP_Config['db_name']};charset=utf8mb4", $DP_Config['db_user'], $DP_Config['db_pass']);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $debug_info = [
            'timestamp' => date('Y-m-d H:i:s'),
            'request_method' => $_SERVER['REQUEST_METHOD'],
            'raw_input' => file_get_contents('php://input'),
            'post_data' => $_POST,
            'get_data' => $_GET
        ];
        
        
        $contact = null;
        $email = null;
        $phone = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
            $debug_info['json_decode_success'] = $json_data !== null;
            $debug_info['json_data'] = $json_data;
        }
        
        
        if (isset($_POST['contact'])) {
            $contact = trim($_POST['contact']);
        } elseif (isset($json_data['contact'])) {
            $contact = trim($json_data['contact']);
        }
        
        
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);
        } elseif (isset($json_data['email'])) {
            $email = trim($json_data['email']);
        }
        
        if (isset($_POST['phone'])) {
            $phone = trim($_POST['phone']);
        } elseif (isset($json_data['phone'])) {
            $phone = trim($json_data['phone']);
        }
        
        $debug_info['received_contact'] = $contact;
        $debug_info['received_email'] = $email;
        $debug_info['received_phone'] = $phone;
        
        
        if (empty($contact) && empty($email) && empty($phone)) {
            throw new Exception('Не указан ни один контакт (contact, email или phone)');
        }
        
        
        if (!empty($contact)) {
            if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
                $email = $contact;
                } else {
                $phone = $contact;
            }
        }
        
        $debug_info['detected_email'] = $email;
        $debug_info['detected_phone'] = $phone;
        
        
        $user_exists = false;
        $contact_type = null;
        $final_contact = null;
        
        
        if (!empty($email)) {
            $debug_info['checking_email'] = $email;
            $user_check_query = $db_link->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = ?");
            $user_check_query->execute([$email]);
            $email_exists = $user_check_query->fetchColumn() > 0;
            $debug_info['email_exists'] = $email_exists;
            
            if ($email_exists) {
                $user_exists = true;
                $contact_type = 'email';
                $final_contact = $email;
            }
        }
        
        if (!$user_exists && !empty($phone)) {
            $debug_info['checking_phone'] = $phone;
            $user_check_query = $db_link->prepare("SELECT COUNT(*) FROM `users` WHERE `phone` = ?");
            $user_check_query->execute([$phone]);
            $phone_exists = $user_check_query->fetchColumn() > 0;
            $debug_info['phone_exists'] = $phone_exists;
            
            if ($phone_exists) {
                $user_exists = true;
                $contact_type = 'phone';
                $final_contact = $phone;
            }
        }
        
        
        if (!$user_exists) {
            if (!empty($email)) {
                $contact_type = 'email';
                $final_contact = $email;
            } elseif (!empty($phone)) {
                $contact_type = 'phone';
                $final_contact = $phone;
            }
        }
        
        $debug_info['final_contact_type'] = $contact_type;
        $debug_info['final_contact'] = $final_contact;
        $debug_info['user_exists'] = $user_exists;
        
        if ($user_exists) {
            
            $action_type = 'login';
            
            
            $user_status_query = $db_link->prepare("SELECT COUNT(*) FROM `users` WHERE `$contact_type` = ? AND `{$contact_type}_confirmed` = 1 AND `unlocked` = 1");
            $user_status_query->execute([$final_contact]);
            $user_active = $user_status_query->fetchColumn() > 0;
            $debug_info['user_active'] = $user_active;
            
            if (!$user_active) {
                throw new Exception('Пользователь заблокирован или контакт не подтвержден');
            }
            
        } else {
            
            $action_type = 'register';
        }
        
        
        $code = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        
        
        $user_session = DP_User::getUserSession();
        
        
        $session_data = [
            'timeSendFaCode' => time(),
            'expireFaCode' => time() + 300, 
            'contact' => $final_contact,
            'contact_type' => $contact_type,
            'action_type' => $action_type,
            'email' => $email,
            'phone' => $phone
        ];
        
        $update_session_query = $db_link->prepare("UPDATE `sessions` SET `2fa_code` = ?, `2fa_attempts` = ?, `data` = ? WHERE `session` = ?");
        $update_session_query->execute([$code, 3, json_encode($session_data), $user_session["session"]]);
        
        $debug_info['session_updated'] = true;
        $debug_info['session_data'] = $session_data;
        
        
        $message = '';
        $send_success = false;
        $send_errors = [];
        
        
        if (!empty($email) && $contact_type === 'email') {
            $debug_info['trying_email_send'] = true;
            
            if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/lib/DocpartMailer/docpart_mailer.php")) {
                try {
                    require_once($_SERVER["DOCUMENT_ROOT"] . "/lib/DocpartMailer/docpart_mailer.php");
                    
                    $mail_subject = 'Код подтверждения';
                    $mail_body = 'Ваш код подтверждения: ' . $code;
                    
                    $docpartMailer = new DocpartMailer();
                    $docpartMailer->Subject = $mail_subject;
                    $docpartMailer->Body = $mail_body;
                    $docpartMailer->CharSet = "UTF-8";
                    $docpartMailer->addAddress($email, $email);
                    $docpartMailer->IsSMTP();
                    $docpartMailer->IsHTML(false); 
                    
                    $mail_result = $docpartMailer->Send();
                    $debug_info['email_send_result'] = $mail_result;
                    $debug_info['email_error_info'] = $docpartMailer->ErrorInfo;
                    
                    if ($mail_result) {
                        $send_success = true;
                        $message = 'Код подтверждения отправлен на email ' . $email;
                    } else {
                        $send_errors[] = 'Ошибка отправки email: ' . $docpartMailer->ErrorInfo;
                    }
                } catch (Exception $e) {
                    $send_errors[] = 'Email error: ' . $e->getMessage();
                    $debug_info['email_exception'] = $e->getMessage();
                }
            } else {
                
                $send_success = true;
                $message = 'Код подтверждения (тестовый режим): ' . $code . ' на email ' . $email;
                $debug_info['email_fallback'] = true;
            }
        }
        
        
        if (!$send_success && !empty($phone)) {
            $debug_info['trying_sms_send'] = true;
            
            
            $session_data['contact'] = $phone;
            $session_data['contact_type'] = 'phone';
            $update_session_query->execute([$code, 3, json_encode($session_data), $user_session["session"]]);
            $contact_type = 'phone';
            $final_contact = $phone;
            
            
            $sms_operator_query = $db_link->prepare('SELECT * FROM `sms_api` WHERE `active` = ?');
            $sms_operator_query->execute([1]);
            $sms_operator = $sms_operator_query->fetch();
            
            if ($sms_operator) {
                try {
                    
                    $postdata = http_build_query([
                        'check' => $DP_Config->secret_succession,
                        'body' => "Ваш код подтверждения: " . $code,
                        'main_field' => $phone,
                        'parameters_values' => $sms_operator["parameters_values"]
                    ]);
                    
                    $curl = curl_init();
                    curl_setopt($curl, CURLOPT_URL, $DP_Config->domain_path . "content/sms/handlers/" . $sms_operator["handler"] . "/send_sms.php");
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($curl, CURLOPT_POST, true);
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
                    curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                    
                    $curl_result = curl_exec($curl);
                    $curl_error = curl_error($curl);
                    curl_close($curl);
                    
                    $debug_info['sms_curl_result'] = $curl_result;
                    $debug_info['sms_curl_error'] = $curl_error;
                    
                    if ($curl_error) {
                        $send_errors[] = 'Ошибка cURL при отправке SMS: ' . $curl_error;
                    } else {
                        $sms_response = json_decode($curl_result, true);
                        $debug_info['sms_response'] = $sms_response;
                        
                        if ($sms_response && $sms_response["status"] == true) {
                            $send_success = true;
                            $message = 'Код подтверждения отправлен на номер ' . $phone;
                        } else {
                            $error_msg = isset($sms_response["message"]) ? $sms_response["message"] : 'Неизвестная ошибка SMS';
                            $send_errors[] = 'Ошибка отправки SMS: ' . $error_msg;
                        }
                    }
                } catch (Exception $e) {
                    $send_errors[] = 'SMS error: ' . $e->getMessage();
                    $debug_info['sms_exception'] = $e->getMessage();
                }
            } else {
                
                $send_success = true;
                $message = 'Код подтверждения (тестовый режим): ' . $code . ' на номер ' . $phone;
                $debug_info['sms_fallback'] = true;
                $debug_info['sms_operator_not_found'] = true;
            }
        }
        
        $debug_info['send_success'] = $send_success;
        $debug_info['send_errors'] = $send_errors;
        
        if (!$send_success) {
            throw new Exception('Не удалось отправить код: ' . implode(', ', $send_errors));
        }
        
        echo json_encode([
            'success' => true,
            'message' => $message,
            'expires_in' => 300, 
            'contact' => $final_contact,
            'contact_type' => $contact_type,
            'action_type' => $action_type,
            'user_exists' => $user_exists,
            'email' => $email,
            'phone' => $phone,
            'generated_code' => $code, 
            'session_data' => [
                'session_token' => $user_session["session"],
                'contact' => $final_contact,
                'contact_type' => $contact_type,
                'action_type' => $action_type,
                'code_expires' => time() + 300
            ]
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    } catch (Error $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Внутренняя ошибка сервера: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        $user_id = 0;
        $session_to_delete = null;
        
        if (!empty($session_token)) {
            
            $session_query = $db_link->prepare("SELECT `user_id`, `session` FROM `sessions` WHERE `session` = ?");
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if ($session_record) {
                $user_id = (int)$session_record['user_id'];
                $session_to_delete = $session_record['session'];
            }
        } else {
            
            $user_id = DP_User::getUserId();
            if (isset($_COOKIE["session"])) {
                $session_to_delete = $_COOKIE["session"];
            }
        }
        
        if ($user_id > 0 && !empty($session_to_delete)) {
            
            $delete_result = $db_link->prepare('DELETE FROM `sessions` WHERE `session` = ? AND `user_id` = ?')->execute([$session_to_delete, $user_id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Выход выполнен успешно',
                'session_deleted' => $delete_result
            ], JSON_UNESCAPED_UNICODE);
        } else {
            throw new Exception('Пользователь не авторизован или сессия не найдена');
        }
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_profile') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        $user_id = 0;
        if (!empty($session_token)) {
            
            $session_query = $db_link->prepare("SELECT `user_id` FROM `sessions` WHERE `session` = ?");
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if ($session_record) {
                $user_id = (int)$session_record['user_id'];
            }
        } else {
            
            $user_id = DP_User::getUserId();
        }
        
        if ($user_id > 0) {
            
            if (!empty($session_token)) {
                
            $user_query = $db_link->prepare('SELECT * FROM `users` WHERE `user_id` = ?');
            $user_query->execute([$user_id]);
            $user_record = $user_query->fetch();
            
                if (!$user_record) {
                    throw new Exception('Пользователь не найден');
                }
                
                
            $profile_data = [];
            $profile_query = $db_link->prepare('SELECT * FROM `users_profiles` WHERE `user_id` = ?');
            $profile_query->execute([$user_id]);
            while ($profile_record = $profile_query->fetch()) {
                $profile_data[$profile_record['data_key']] = $profile_record['data_value'];
            }
            
                $user_profile = [
                'user_id' => $user_id,
                'name' => $profile_data['name'] ?? '',
                'surname' => $profile_data['surname'] ?? '',
                'patronymic' => $profile_data['patronymic'] ?? '',
                'email' => $user_record['email'] ?? '',
                'phone' => $user_record['phone'] ?? '',
                'email_confirmed' => (int)($user_record['email_confirmed'] ?? 0),
                'phone_confirmed' => (int)($user_record['phone_confirmed'] ?? 0),
                'time_registered' => $user_record['time_registered'] ?? null,
                'time_last_visit' => $user_record['time_last_visit'] ?? null
            ];
            } else {
                
                $user_profile_data = DP_User::getUserProfile();
                $user_profile = [
                    'user_id' => $user_id,
                    'name' => $user_profile_data['name'] ?? '',
                    'surname' => $user_profile_data['surname'] ?? '',
                    'patronymic' => $user_profile_data['patronymic'] ?? '',
                    'email' => $user_profile_data['email'] ?? '',
                    'phone' => $user_profile_data['phone'] ?? '',
                    'email_confirmed' => (int)($user_profile_data['email_confirmed'] ?? 0),
                    'phone_confirmed' => (int)($user_profile_data['phone_confirmed'] ?? 0),
                    'time_registered' => $user_profile_data['time_registered'] ?? null,
                    'time_last_visit' => $user_profile_data['time_last_visit'] ?? null
                ];
            }
            
            echo json_encode([
                'success' => true,
                'user_profile' => $user_profile,
                'is_authorized' => true
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'success' => true,
                'user_profile' => null,
                'is_authorized' => false
            ], JSON_UNESCAPED_UNICODE);
        }
            
        } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'update_profile') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $db_link = new PDO("mysql:host={$DP_Config['db_host']};dbname={$DP_Config['db_name']};charset=utf8mb4", $DP_Config['db_user'], $DP_Config['db_pass']);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        $user_id = 0;
        if (!empty($session_token)) {
            
            $session_query = $db_link->prepare("SELECT `user_id` FROM `sessions` WHERE `session` = ?");
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if ($session_record) {
                $user_id = (int)$session_record['user_id'];
            }
        } else {
            
            $user_id = DP_User::getUserId();
        }
        
        if ($user_id <= 0) {
            throw new Exception('Пользователь не авторизован');
        }
        
        
        $name = null;
        $surname = null;
        $patronymic = null;
        
        if (isset($_POST['name'])) {
            $name = trim($_POST['name']);
        } elseif (isset($json_data['name'])) {
            $name = trim($json_data['name']);
        }
        
        if (isset($_POST['surname'])) {
            $surname = trim($_POST['surname']);
        } elseif (isset($json_data['surname'])) {
            $surname = trim($json_data['surname']);
        }
        
        if (isset($_POST['patronymic'])) {
            $patronymic = trim($_POST['patronymic']);
        } elseif (isset($json_data['patronymic'])) {
            $patronymic = trim($json_data['patronymic']);
        }
        
        
        if (!$db_link->beginTransaction()) {
            throw new Exception('Не удалось начать транзакцию');
        }
        
        try {
            
            $profile_fields = [];
            if ($name !== null) {
                $profile_fields['name'] = $name;
            }
            if ($surname !== null) {
                $profile_fields['surname'] = $surname;
            }
            if ($patronymic !== null) {
                $profile_fields['patronymic'] = $patronymic;
            }
            
            foreach ($profile_fields as $field_name => $field_value) {
                
                $check_query = $db_link->prepare('SELECT COUNT(*) FROM `users_profiles` WHERE `user_id` = ? AND `data_key` = ?');
                $check_query->execute([$user_id, $field_name]);
                
                if ($check_query->fetchColumn() > 0) {
                    
                    $update_query = $db_link->prepare('UPDATE `users_profiles` SET `data_value` = ? WHERE `user_id` = ? AND `data_key` = ?');
                    if (!$update_query->execute([htmlentities($field_value), $user_id, $field_name])) {
                        throw new Exception("Ошибка обновления поля {$field_name}");
                    }
                } else {
                    
                    $insert_query = $db_link->prepare('INSERT INTO `users_profiles` (`user_id`, `data_key`, `data_value`) VALUES (?, ?, ?)');
                    if (!$insert_query->execute([$user_id, $field_name, htmlentities($field_value)])) {
                        throw new Exception("Ошибка создания поля {$field_name}");
                    }
                }
            }
            
            
            $db_link->commit();
            
            
            $user_query = $db_link->prepare('SELECT * FROM `users` WHERE `user_id` = ?');
            $user_query->execute([$user_id]);
            $user_record = $user_query->fetch();
            
            $profile_data = [];
            $profile_query = $db_link->prepare('SELECT * FROM `users_profiles` WHERE `user_id` = ?');
            $profile_query->execute([$user_id]);
            while ($profile_record = $profile_query->fetch()) {
                $profile_data[$profile_record['data_key']] = $profile_record['data_value'];
            }
            
            $updated_profile = [
                'user_id' => $user_id,
                'name' => $profile_data['name'] ?? '',
                'surname' => $profile_data['surname'] ?? '',
                'patronymic' => $profile_data['patronymic'] ?? '',
                'email' => $user_record['email'] ?? '',
                'phone' => $user_record['phone'] ?? '',
                'email_confirmed' => (int)($user_record['email_confirmed'] ?? 0),
                'phone_confirmed' => (int)($user_record['phone_confirmed'] ?? 0),
                'time_registered' => $user_record['time_registered'] ?? null,
                'time_last_visit' => $user_record['time_last_visit'] ?? null
            ];
            
            echo json_encode([
                'success' => true,
                'message' => 'Профиль успешно обновлен',
                'user_profile' => $updated_profile
            ], JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            
            $db_link->rollBack();
            throw $e;
        }
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'change_contact') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $db_link = new PDO("mysql:host={$DP_Config['db_host']};dbname={$DP_Config['db_name']};charset=utf8mb4", $DP_Config['db_user'], $DP_Config['db_pass']);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        $user_id = 0;
        if (!empty($session_token)) {
            $session_query = $db_link->prepare("SELECT `user_id` FROM `sessions` WHERE `session` = ?");
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if ($session_record) {
                $user_id = (int)$session_record['user_id'];
            }
        } else {
            $user_id = DP_User::getUserId();
        }
        
        if ($user_id <= 0) {
            throw new Exception('Пользователь не авторизован');
        }
        
        
        $type = null;
        $new_contact = null;
        
        if (isset($_POST['type'])) {
            $type = $_POST['type'];
        } elseif (isset($json_data['type'])) {
            $type = $json_data['type'];
        }
        
        if (isset($_POST['new_contact'])) {
            $new_contact = trim($_POST['new_contact']);
        } elseif (isset($json_data['new_contact'])) {
            $new_contact = trim($json_data['new_contact']);
        }
        
        
        if (!in_array($type, ['email', 'phone'])) {
            throw new Exception('Неверный тип контакта. Допустимы: email, phone');
        }
        
        if (empty($new_contact)) {
            throw new Exception('Не указан новый контакт');
        }
        
        
        if ($type === 'email') {
            if (!filter_var($new_contact, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Неверный формат email');
            }
        } elseif ($type === 'phone') {
            if (!preg_match('/^\+?[0-9\s\-\(\)]{7,20}$/', $new_contact)) {
                throw new Exception('Неверный формат телефона');
            }
        }
        
        
        $user_query = $db_link->prepare('SELECT * FROM `users` WHERE `user_id` = ?');
        $user_query->execute([$user_id]);
        $user_record = $user_query->fetch();
        
        if (!$user_record) {
            throw new Exception('Пользователь не найден');
        }
        
        
        if ($user_record[$type] === $new_contact) {
            throw new Exception('Новый контакт совпадает с текущим');
        }
        
        
        $check_query = $db_link->prepare("SELECT COUNT(*) FROM `users` WHERE `{$type}` = ? AND `user_id` != ?");
        $check_query->execute([$new_contact, $user_id]);
        if ($check_query->fetchColumn() > 0) {
            throw new Exception('Этот контакт уже используется другим пользователем');
        }
        
        
        $lock_field = $type . '_code_send_lock_expired';
        if ($user_record[$lock_field] > time()) {
            throw new Exception('Установлено ограничение на отправку запросов. Повторите попытку через 5 минут');
        }
        
        
        $code = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $code_expired = time() + 300; 
        $code_send_lock_expired = time() + 300; 
        
        
        if (!$db_link->beginTransaction()) {
            throw new Exception('Не удалось начать транзакцию');
        }
        
        try {
            
            $update_query = $db_link->prepare("UPDATE `users` SET 
                `{$type}_new` = ?, 
                `{$type}_code` = ?, 
                `{$type}_code_expired` = ?, 
                `{$type}_code_attempts` = 0,
                `{$type}_code_send_lock_expired` = ?
                WHERE `user_id` = ?");
            
            if (!$update_query->execute([$new_contact, $code, $code_expired, $code_send_lock_expired, $user_id])) {
                throw new Exception('Ошибка сохранения данных');
            }
            
            
            $message_sent = false;
            if ($type === 'email') {
                
                require_once($_SERVER["DOCUMENT_ROOT"]."/lib/DocpartMailer/docpart_mailer.php");
                
                $mail_subject = "Подтверждение смены email на сайте " . $DP_Config->site_name;
                $mail_body = "Для подтверждения смены email на сайте " . $DP_Config->site_name . " перейдите по ссылке:\n\n";
                $mail_body .= $DP_Config->domain_path . "users/confirm_contact?code=" . $code . "&u_id=" . $user_id . "&type=email\n\n";
                $mail_body .= "Если вы не запрашивали смену email, проигнорируйте это письмо.";
                
                $docpartMailer = new DocpartMailer();
                $docpartMailer->Subject = $mail_subject;
                $docpartMailer->Body = $mail_body;
                $docpartMailer->CharSet = "UTF-8";
                $docpartMailer->addAddress($new_contact, $new_contact);
                $docpartMailer->IsSMTP();
                $docpartMailer->IsHTML(false);
                $message_sent = $docpartMailer->Send();
            } else {
                
                $sms_text = "Код подтверждения смены телефона на сайте " . $DP_Config->site_name . ": " . $code;
                
                
                $sms_handlers = [
                    'sms_ru' => $DP_Config->domain_path . 'content/sms/handlers/sms_ru/send_sms.php',
                    'smsc' => $DP_Config->domain_path . 'content/sms/handlers/smsc/send_sms.php'
                ];
                
                foreach ($sms_handlers as $handler_url) {
                    $postdata = http_build_query([
                        'check' => $DP_Config->secret_succession,
                        'phone' => $new_contact,
                        'text' => $sms_text
                    ]);
                    
                    $curl = curl_init();
                    curl_setopt($curl, CURLOPT_URL, $handler_url);
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($curl, CURLOPT_POST, true);
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($curl, CURLOPT_TIMEOUT, 30);
                    $curl_result = curl_exec($curl);
                    $curl_error = curl_error($curl);
                    curl_close($curl);
                    
                    if (!$curl_error && $curl_result) {
                        $sms_response = json_decode($curl_result, true);
                        if ($sms_response && isset($sms_response['status']) && $sms_response['status'] === true) {
                            $message_sent = true;
                            break;
                        }
                    }
                }
            }
            
            if (!$message_sent) {
                throw new Exception('Не удалось отправить код подтверждения');
            }
            
            
            $db_link->commit();
            
            $contact_type_name = $type === 'email' ? 'email' : 'телефон';
            $message = "Код подтверждения отправлен на новый {$contact_type_name}. Старый {$contact_type_name} будет использоваться до подтверждения нового.";
            
            echo json_encode([
                'success' => true,
                'message' => $message,
                'type' => $type,
                'new_contact' => $new_contact,
                'expires_in' => 300,
                'generated_code' => $code 
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            $db_link->rollBack();
            throw $e;
        }
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'confirm_contact') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $db_link = new PDO("mysql:host={$DP_Config['db_host']};dbname={$DP_Config['db_name']};charset=utf8mb4", $DP_Config['db_user'], $DP_Config['db_pass']);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        $session_token = null;
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        $user_id = 0;
        if (!empty($session_token)) {
            $session_query = $db_link->prepare("SELECT `user_id` FROM `sessions` WHERE `session` = ?");
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if ($session_record) {
                $user_id = (int)$session_record['user_id'];
            }
        } else {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
            $user_id = DP_User::getUserId();
        }
        
        if ($user_id <= 0) {
            throw new Exception('Пользователь не авторизован');
        }
        
        
        $type = null;
        $code = null;
        
        if (isset($_POST['type'])) {
            $type = $_POST['type'];
        } elseif (isset($json_data['type'])) {
            $type = $json_data['type'];
        }
        
        if (isset($_POST['code'])) {
            $code = trim($_POST['code']);
        } elseif (isset($json_data['code'])) {
            $code = trim($json_data['code']);
        }
        
        
        if (!in_array($type, ['email', 'phone'])) {
            throw new Exception('Неверный тип контакта. Допустимы: email, phone');
        }
        
        if (empty($code)) {
            throw new Exception('Не указан код подтверждения');
        }
        
        
        $user_query = $db_link->prepare('SELECT * FROM `users` WHERE `user_id` = ?');
        $user_query->execute([$user_id]);
        $user_record = $user_query->fetch();
        
        if (!$user_record) {
            throw new Exception('Пользователь не найден');
        }
        
        
        $code_field = $type . '_code';
        if (empty($user_record[$code_field])) {
            throw new Exception('Нет активного запроса на смену контакта');
        }
        
        
        if ($user_record[$code_field] !== $code) {
            
            $attempts_field = $type . '_code_attempts';
            $attempts = (int)$user_record[$attempts_field] + 1;
            
            if ($attempts >= 3) {
                
                $clear_query = $db_link->prepare("UPDATE `users` SET 
                    `{$type}_new` = '', 
                    `{$type}_code` = '', 
                    `{$type}_code_expired` = 0, 
                    `{$type}_code_attempts` = 0
                    WHERE `user_id` = ?");
                $clear_query->execute([$user_id]);
                
                throw new Exception('Количество попыток исчерпано. Отправьте новый запрос на смену контакта');
            } else {
                
                $update_attempts_query = $db_link->prepare("UPDATE `users` SET `{$type}_code_attempts` = ? WHERE `user_id` = ?");
                $update_attempts_query->execute([$attempts, $user_id]);
                
                $remaining = 3 - $attempts;
                throw new Exception("Неверный код подтверждения. Осталось попыток: {$remaining}");
            }
        }
        
        
        $expired_field = $type . '_code_expired';
        if (time() > $user_record[$expired_field]) {
            
            $clear_query = $db_link->prepare("UPDATE `users` SET 
                `{$type}_new` = '', 
                `{$type}_code` = '', 
                `{$type}_code_expired` = 0, 
                `{$type}_code_attempts` = 0
                WHERE `user_id` = ?");
            $clear_query->execute([$user_id]);
            
            throw new Exception('Код подтверждения истек. Отправьте новый запрос на смену контакта');
        }
        
        
        $new_contact_field = $type . '_new';
        $new_contact = $user_record[$new_contact_field];
        
        
        $confirm_query = $db_link->prepare("UPDATE `users` SET 
            `{$type}` = ?, 
            `{$type}_confirmed` = 1, 
            `{$type}_new` = '', 
            `{$type}_code` = '', 
            `{$type}_code_expired` = 0, 
            `{$type}_code_attempts` = 0
            WHERE `user_id` = ?");
        
        if (!$confirm_query->execute([$new_contact, $user_id])) {
            throw new Exception('Ошибка подтверждения контакта');
        }
        
        $contact_type_name = $type === 'email' ? 'Email' : 'Телефон';
        $message = "{$contact_type_name} успешно изменен и подтвержден. Теперь вы можете использовать его для входа на сайт.";
        
        echo json_encode([
            'success' => true,
            'message' => $message,
            'type' => $type,
            'new_contact' => $new_contact
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_garage_cars') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        } elseif (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $cars_query = $db_link->prepare('SELECT `id`, `caption`, `marka`, `model`, `year`, `body_type`, `engine_value`, `fuel_type`, `vin`, `frame`, `color`, `country`, `wheel`, `transmission`, `note`, `active`, `to_json` FROM `shop_docpart_garage` WHERE `user_id` = ? ORDER BY `id` DESC');
        $cars_query->execute([$user_id]);
        
        $cars = [];
        while ($car = $cars_query->fetch(PDO::FETCH_ASSOC)) {
            
            $to_link = null;
            $has_to_link = false;
            if (!empty($car['to_json'])) {
                $to_link = json_decode($car['to_json'], true);
                $has_to_link = true;
            }
            
            $cars[] = [
                'id' => (int)$car['id'],
                'caption' => $car['caption'],
                'marka' => $car['marka'],
                'model' => $car['model'],
                'year' => $car['year'] ? (int)$car['year'] : null,
                'body_type' => $car['body_type'],
                'engine_value' => $car['engine_value'],
                'fuel_type' => $car['fuel_type'],
                'vin' => $car['vin'],
                'frame' => $car['frame'],
                'color' => $car['color'],
                'country' => $car['country'],
                'wheel' => $car['wheel'],
                'transmission' => $car['transmission'],
                'note' => $car['note'],
                'active' => (int)$car['active'],
                'to_link' => $to_link,
                'has_to_link' => $has_to_link
            ];
        }
        
        echo json_encode([
            'success' => true,
            'cars' => $cars
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'add_garage_car') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        $required_fields = [
            'marka' => "ALTER TABLE `shop_docpart_garage` ADD `marka` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Марка автомобиля'",
            'model' => "ALTER TABLE `shop_docpart_garage` ADD `model` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Модель автомобиля'",
            'year' => "ALTER TABLE `shop_docpart_garage` ADD `year` INT NULL DEFAULT NULL COMMENT 'Год выпуска'",
            'body_type' => "ALTER TABLE `shop_docpart_garage` ADD `body_type` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Тип кузова'",
            'engine_value' => "ALTER TABLE `shop_docpart_garage` ADD `engine_value` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Объем двигателя'",
            'fuel_type' => "ALTER TABLE `shop_docpart_garage` ADD `fuel_type` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Тип топлива'",
            'vin' => "ALTER TABLE `shop_docpart_garage` ADD `vin` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'VIN номер'",
            'frame' => "ALTER TABLE `shop_docpart_garage` ADD `frame` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Номер кузова'",
            'color' => "ALTER TABLE `shop_docpart_garage` ADD `color` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Цвет'",
            'country' => "ALTER TABLE `shop_docpart_garage` ADD `country` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Страна сборки'",
            'wheel' => "ALTER TABLE `shop_docpart_garage` ADD `wheel` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Расположение руля'",
            'transmission' => "ALTER TABLE `shop_docpart_garage` ADD `transmission` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Тип КПП'",
            'note' => "ALTER TABLE `shop_docpart_garage` ADD `note` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Примечание'",
            'active' => "ALTER TABLE `shop_docpart_garage` ADD `active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Активный автомобиль'",
            'time_added' => "ALTER TABLE `shop_docpart_garage` ADD `time_added` INT NULL DEFAULT NULL COMMENT 'Время добавления'",
            'to_json' => "ALTER TABLE `shop_docpart_garage` ADD `to_json` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'JSON-запись привязки к каталогу ТО'"
        ];
        
        try {
            
            $existing_fields = [];
            $fields_query = $db_link->prepare('SHOW COLUMNS FROM `shop_docpart_garage`');
            $fields_query->execute();
            while($field = $fields_query->fetch()) {
                $existing_fields[] = $field['Field'];
            }
            
            
            foreach ($required_fields as $field_name => $alter_query) {
                if (!in_array($field_name, $existing_fields)) {
                    $db_link->query($alter_query);
                }
            }
        } catch (Exception $e) {
            
            error_log('Failed to create garage table fields: ' . $e->getMessage());
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $caption = null;
        $marka = null;
        $model = null;
        $year = null;
        $body_type = null;
        $engine_value = null;
        $fuel_type = null;
        $vin = null;
        $frame = null;
        $color = null;
        $country = null;
        $wheel = null;
        $transmission = null;
        $note = null;
        
        
        $to_mark = null;
        $to_model = null;
        $to_model_types = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        $fields = ['session_token', 'caption', 'marka', 'model', 'year', 'body_type', 'engine_value', 'fuel_type', 'vin', 'frame', 'color', 'country', 'wheel', 'transmission', 'note', 'to_mark', 'to_model', 'to_model_types'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $$field = $_POST[$field];
            } elseif (isset($json_data[$field])) {
                $$field = $json_data[$field];
            }
        }
        
        
        if (empty($caption)) {
            throw new Exception('Не указано название автомобиля');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        if (!empty($fuel_type) && !in_array($fuel_type, ['gas', 'disel'])) {
            throw new Exception('Неверный тип топлива. Допустимые значения: gas, disel');
        }
        
        if (!empty($wheel) && !in_array($wheel, ['left', 'right'])) {
            throw new Exception('Неверное расположение руля. Допустимые значения: left, right');
        }
        
        if (!empty($transmission) && !in_array($transmission, ['akpp', 'mkpp', 'robot'])) {
            throw new Exception('Неверный тип КПП. Допустимые значения: akpp, mkpp, robot');
        }
        
        if (!empty($year) && (!is_numeric($year) || $year < 1900 || $year > date('Y') + 1)) {
            throw new Exception('Неверный год выпуска');
        }
        
        
        $to_json = null;
        if (!empty($to_mark) || !empty($to_model) || !empty($to_model_types)) {
            $to_data = [];
            if (!empty($to_mark)) $to_data['to_mark'] = $to_mark;
            if (!empty($to_model)) $to_data['to_model'] = $to_model;
            if (!empty($to_model_types)) $to_data['to_model_types'] = $to_model_types;
            $to_json = json_encode($to_data, JSON_UNESCAPED_UNICODE);
        }
        
        
        $time = time();
        
        
        $debug_data = [
            'user_id' => $user_id,
            'caption' => $caption,
            'marka' => $marka,
            'model' => $model,
            'year' => $year,
            'body_type' => $body_type,
            'engine_value' => $engine_value,
            'fuel_type' => $fuel_type,
            'vin' => $vin,
            'frame' => $frame,
            'color' => $color,
            'country' => $country,
            'wheel' => $wheel,
            'transmission' => $transmission,
            'note' => $note,
            'time' => $time,
            'to_json' => $to_json
        ];
        
        try {
            $insert_query = $db_link->prepare('INSERT INTO `shop_docpart_garage` (`user_id`, `caption`, `marka`, `model`, `year`, `body_type`, `engine_value`, `fuel_type`, `vin`, `frame`, `color`, `country`, `wheel`, `transmission`, `note`, `active`, `time_added`, `to_json`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)');
            
            $execute_result = $insert_query->execute([$user_id, $caption, $marka, $model, $year, $body_type, $engine_value, $fuel_type, $vin, $frame, $color, $country, $wheel, $transmission, $note, $time, $to_json]);
            
            if (!$execute_result) {
                $error_info = $insert_query->errorInfo();
                throw new Exception('Ошибка добавления автомобиля в гараж. SQL Error: ' . implode(', ', $error_info) . '. Debug data: ' . json_encode($debug_data));
            }
        } catch (PDOException $e) {
            throw new Exception('PDO Error при добавлении автомобиля: ' . $e->getMessage() . '. Debug data: ' . json_encode($debug_data));
        }
        
        $car_id = $db_link->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'car_id' => (int)$car_id,
            'message' => 'Автомобиль успешно добавлен в гараж'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'update_garage_car') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $car_id = null;
        $caption = null;
        $marka = null;
        $model = null;
        $year = null;
        $body_type = null;
        $engine_value = null;
        $fuel_type = null;
        $vin = null;
        $frame = null;
        $color = null;
        $country = null;
        $wheel = null;
        $transmission = null;
        $note = null;
        $active = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        $fields = ['session_token', 'car_id', 'caption', 'marka', 'model', 'year', 'body_type', 'engine_value', 'fuel_type', 'vin', 'frame', 'color', 'country', 'wheel', 'transmission', 'note', 'active'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $$field = $_POST[$field];
            } elseif (isset($json_data[$field])) {
                $$field = $json_data[$field];
            }
        }
        
        
        if (empty($car_id) || !is_numeric($car_id)) {
            throw new Exception('Не указан ID автомобиля');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $car_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
        $car_check_query->execute([$car_id, $user_id]);
        
        if (!$car_check_query->fetch()) {
            throw new Exception('Автомобиль не найден или не принадлежит пользователю');
        }
        
        
        if (!empty($fuel_type) && !in_array($fuel_type, ['gas', 'disel'])) {
            throw new Exception('Неверный тип топлива. Допустимые значения: gas, disel');
        }
        
        if (!empty($wheel) && !in_array($wheel, ['left', 'right'])) {
            throw new Exception('Неверное расположение руля. Допустимые значения: left, right');
        }
        
        if (!empty($transmission) && !in_array($transmission, ['akpp', 'mkpp', 'robot'])) {
            throw new Exception('Неверный тип КПП. Допустимые значения: akpp, mkpp, robot');
        }
        
        if (!empty($year) && (!is_numeric($year) || $year < 1900 || $year > date('Y') + 1)) {
            throw new Exception('Неверный год выпуска');
        }
        
        if (!empty($active) && !in_array($active, [0, 1, '0', '1'])) {
            throw new Exception('Неверное значение активности. Допустимые значения: 0, 1');
        }
        
        
        $update_fields = [];
        $update_values = [];
        
        $updatable_fields = ['caption', 'marka', 'model', 'year', 'body_type', 'engine_value', 'fuel_type', 'vin', 'frame', 'color', 'country', 'wheel', 'transmission', 'note', 'active'];
        
        foreach ($updatable_fields as $field) {
            if ($$field !== null) {
                $update_fields[] = "`{$field}` = ?";
                $update_values[] = $$field;
            }
        }
        
        if (empty($update_fields)) {
            throw new Exception('Не указаны поля для обновления');
        }
        
        $update_values[] = $car_id;
        $update_values[] = $user_id;
        
        $update_query = $db_link->prepare('UPDATE `shop_docpart_garage` SET ' . implode(', ', $update_fields) . ' WHERE `id` = ? AND `user_id` = ?');
        
        if (!$update_query->execute($update_values)) {
            throw new Exception('Ошибка обновления автомобиля');
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Автомобиль успешно обновлен'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'delete_garage_car') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $car_id = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_POST['car_id'])) {
            $car_id = $_POST['car_id'];
        } elseif (isset($json_data['car_id'])) {
            $car_id = $json_data['car_id'];
        }
        
        
        if (empty($car_id) || !is_numeric($car_id)) {
            throw new Exception('Не указан ID автомобиля');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $car_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
        $car_check_query->execute([$car_id, $user_id]);
        
        if (!$car_check_query->fetch()) {
            throw new Exception('Автомобиль не найден или не принадлежит пользователю');
        }
        
        
        $db_link->beginTransaction();
        
        try {
            
            $delete_notepad_query = $db_link->prepare('DELETE FROM `shop_docpart_garage_notepad` WHERE `car_id` = ? AND `user_id` = ?');
            $delete_notepad_query->execute([$car_id, $user_id]);
            
            
            $delete_car_query = $db_link->prepare('DELETE FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
            $delete_car_query->execute([$car_id, $user_id]);
            
            
            $db_link->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Автомобиль успешно удален из гаража'
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            
            $db_link->rollBack();
            throw $e;
        }
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_garage_notepad') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $car_id = 0; 
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        } elseif (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_GET['car_id'])) {
            $car_id = (int)$_GET['car_id'];
        } elseif (isset($_POST['car_id'])) {
            $car_id = (int)$_POST['car_id'];
        } elseif (isset($json_data['car_id'])) {
            $car_id = (int)$json_data['car_id'];
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        if ($car_id > 0) {
            $car_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
            $car_check_query->execute([$car_id, $user_id]);
            
            if (!$car_check_query->fetch()) {
                throw new Exception('Автомобиль не найден или не принадлежит пользователю');
            }
        }
        
        
        $notepad_query = $db_link->prepare('SELECT `id`, `brend`, `article`, `name`, `exist`, `price`, `comment` FROM `shop_docpart_garage_notepad` WHERE `car_id` = ? AND `user_id` = ? ORDER BY `id` DESC');
        $notepad_query->execute([$car_id, $user_id]);
        
        $items = [];
        while ($item = $notepad_query->fetch(PDO::FETCH_ASSOC)) {
            $items[] = [
                'id' => (int)$item['id'],
                'brend' => $item['brend'],
                'article' => $item['article'],
                'name' => $item['name'],
                'exist' => $item['exist'] ? (int)$item['exist'] : 0,
                'price' => $item['price'] ? (float)$item['price'] : 0,
                'comment' => $item['comment']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'items' => $items,
            'car_id' => $car_id
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'add_notepad_item') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $car_id = 0; 
        $brend = null;
        $article = null;
        $name = null;
        $exist = null;
        $price = null;
        $comment = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        $fields = ['session_token', 'car_id', 'brend', 'article', 'name', 'exist', 'price', 'comment'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $$field = $_POST[$field];
            } elseif (isset($json_data[$field])) {
                $$field = $json_data[$field];
            }
        }
        
        
        $car_id = (int)$car_id;
        
        
        if (empty($article)) {
            throw new Exception('Не указан артикул');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        if ($car_id > 0) {
            $car_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
            $car_check_query->execute([$car_id, $user_id]);
            
            if (!$car_check_query->fetch()) {
                throw new Exception('Автомобиль не найден или не принадлежит пользователю');
            }
        }
        
        
        $time = time();
        $insert_query = $db_link->prepare('INSERT INTO `shop_docpart_garage_notepad` (`user_id`, `car_id`, `brend`, `article`, `name`, `exist`, `price`, `comment`, `time_added`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        
        if (!$insert_query->execute([$user_id, $car_id, $brend, $article, $name, $exist, $price, $comment, $time])) {
            throw new Exception('Ошибка добавления позиции в блокнот');
        }
        
        $item_id = $db_link->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'item_id' => (int)$item_id,
            'message' => 'Позиция успешно добавлена в блокнот'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'update_notepad_item') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $item_id = null;
        $brend = null;
        $article = null;
        $name = null;
        $exist = null;
        $price = null;
        $comment = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        $fields = ['session_token', 'item_id', 'brend', 'article', 'name', 'exist', 'price', 'comment'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $$field = $_POST[$field];
            } elseif (isset($json_data[$field])) {
                $$field = $json_data[$field];
            }
        }
        
        
        if (empty($item_id) || !is_numeric($item_id)) {
            throw new Exception('Не указан ID позиции');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $item_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage_notepad` WHERE `id` = ? AND `user_id` = ?');
        $item_check_query->execute([$item_id, $user_id]);
        
        if (!$item_check_query->fetch()) {
            throw new Exception('Позиция не найдена или не принадлежит пользователю');
        }
        
        
        $update_fields = [];
        $update_values = [];
        
        $updatable_fields = ['brend', 'article', 'name', 'exist', 'price', 'comment'];
        
        foreach ($updatable_fields as $field) {
            if ($$field !== null) {
                $update_fields[] = "`{$field}` = ?";
                $update_values[] = $$field;
            }
        }
        
        if (empty($update_fields)) {
            throw new Exception('Не указаны поля для обновления');
        }
        
        $update_values[] = $item_id;
        $update_values[] = $user_id;
        
        $update_query = $db_link->prepare('UPDATE `shop_docpart_garage_notepad` SET ' . implode(', ', $update_fields) . ' WHERE `id` = ? AND `user_id` = ?');
        
        if (!$update_query->execute($update_values)) {
            throw new Exception('Ошибка обновления позиции');
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Позиция успешно обновлена'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'delete_notepad_item') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $item_id = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        }
        
        if (isset($_POST['item_id'])) {
            $item_id = $_POST['item_id'];
        } elseif (isset($json_data['item_id'])) {
            $item_id = $json_data['item_id'];
        }
        
        
        if (empty($item_id) || !is_numeric($item_id)) {
            throw new Exception('Не указан ID позиции');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $item_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage_notepad` WHERE `id` = ? AND `user_id` = ?');
        $item_check_query->execute([$item_id, $user_id]);
        
        if (!$item_check_query->fetch()) {
            throw new Exception('Позиция не найдена или не принадлежит пользователю');
        }
        
        
        $delete_query = $db_link->prepare('DELETE FROM `shop_docpart_garage_notepad` WHERE `id` = ? AND `user_id` = ?');
        
        if (!$delete_query->execute([$item_id, $user_id])) {
            throw new Exception('Ошибка удаления позиции');
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Позиция успешно удалена из блокнота'
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_marks') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_cars.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        
        $curl_result = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        
        if ($curl_error) {
            throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
        }
        
        $result = json_decode($curl_result, true);
        
        if (!$result || $result["status"] !== "ok") {
            throw new Exception('Ошибка получения данных из каталога ТО');
        }
        
        $marks = [];
        if (isset($result["list"]) && is_array($result["list"])) {
            foreach ($result["list"] as $mark) {
                $marks[] = [
                    'id' => $mark["id"],
                    'name' => $mark["name"]
                ];
            }
        }
        
        echo json_encode([
            'success' => true,
            'marks' => $marks
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_models') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $to_mark = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_GET['to_mark'])) {
            $to_mark = $_GET['to_mark'];
        } elseif (isset($_POST['to_mark'])) {
            $to_mark = $_POST['to_mark'];
        } elseif (isset($json_data['to_mark'])) {
            $to_mark = $json_data['to_mark'];
        }
        
        if (empty($to_mark) || !is_numeric($to_mark)) {
            throw new Exception('Не указан ID марки');
        }
        
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_car_models.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&car_id=" . urlencode($to_mark));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        
        $curl_result = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        
        if ($curl_error) {
            throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
        }
        
        $result = json_decode($curl_result, true);
        
        if (!$result || $result["status"] !== "ok") {
            throw new Exception('Ошибка получения моделей из каталога ТО');
        }
        
        $models = [];
        if (isset($result["list"]) && is_array($result["list"])) {
            foreach ($result["list"] as $model) {
                $models[] = [
                    'id' => $model["id"],
                    'name' => $model["name"],
                    'content' => isset($model["content"]) ? $model["content"] : '',
                    'display_name' => $model["name"] . (isset($model["content"]) && !empty($model["content"]) ? ' ' . $model["content"] : '')
                ];
            }
        }
        
        echo json_encode([
            'success' => true,
            'models' => $models,
            'mark_id' => (int)$to_mark
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_model_types') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $to_model = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        if (isset($_GET['to_model'])) {
            $to_model = $_GET['to_model'];
        } elseif (isset($_POST['to_model'])) {
            $to_model = $_POST['to_model'];
        } elseif (isset($json_data['to_model'])) {
            $to_model = $json_data['to_model'];
        }
        
        if (empty($to_model) || !is_numeric($to_model)) {
            throw new Exception('Не указан ID модели');
        }
        
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_types.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&model_id=" . urlencode($to_model));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        
        $curl_result = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        
        if ($curl_error) {
            throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
        }
        
        $result = json_decode($curl_result, true);
        
        if (!$result || $result["status"] !== "ok") {
            throw new Exception('Ошибка получения комплектаций из каталога ТО');
        }
        
        $model_types = [];
        if (isset($result["list"]) && is_array($result["list"])) {
            foreach ($result["list"] as $type) {
                $display_parts = [];
                if (isset($type["name"]) && !empty($type["name"])) {
                    $display_parts[] = $type["name"];
                }
                if (isset($type["engine"]) && !empty($type["engine"])) {
                    $display_parts[] = $type["engine"];
                }
                if (isset($type["engine_model"]) && !empty($type["engine_model"])) {
                    $display_parts[] = $type["engine_model"];
                }
                if (isset($type["engine_horse"]) && !empty($type["engine_horse"])) {
                    $display_parts[] = $type["engine_horse"] . 'л.с.';
                }
                if (isset($type["type_year"]) && !empty($type["type_year"])) {
                    $display_parts[] = $type["type_year"];
                }
                
                $model_types[] = [
                    'id' => $type["id"],
                    'name' => isset($type["name"]) ? $type["name"] : '',
                    'engine' => isset($type["engine"]) ? $type["engine"] : '',
                    'engine_model' => isset($type["engine_model"]) ? $type["engine_model"] : '',
                    'engine_horse' => isset($type["engine_horse"]) ? $type["engine_horse"] : '',
                    'type_year' => isset($type["type_year"]) ? $type["type_year"] : '',
                    'display_name' => implode(', ', $display_parts)
                ];
            }
        }
        
        echo json_encode([
            'success' => true,
            'model_types' => $model_types,
            'model_id' => (int)$to_model
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_catalog') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $mark_id = isset($_GET['mark_id']) ? (int)$_GET['mark_id'] : null;
        $model_id = isset($_GET['model_id']) ? (int)$_GET['model_id'] : null;
        $include_models = isset($_GET['include_models']) ? (bool)$_GET['include_models'] : false;
        $include_types = isset($_GET['include_types']) ? (bool)$_GET['include_types'] : false;
        
        $response = [];
        
        
        if (!$mark_id) {
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_cars.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password));
            curl_setopt($curl, CURLOPT_HEADER, 0);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            
            $curl_result = curl_exec($curl);
            curl_close($curl);
            
            $result = json_decode($curl_result, true);
            
            if (!$result || $result["status"] !== "ok") {
                throw new Exception('Ошибка получения марок из каталога ТО');
            }
            
            $marks = [];
            if (isset($result["list"]) && is_array($result["list"])) {
                foreach ($result["list"] as $mark) {
                    $mark_data = [
                        'id' => 'to_mark_' . $mark["id"],
                        'name' => $mark["name"],
                        'alias' => strtolower(str_replace(' ', '_', $mark["name"])),
                        'url' => '/shop/katalogi-ucats/to/' . $mark["id"],
                        'level' => 1,
                        'parent_id' => 'ucats_to',
                        'has_subcategories' => true,
                        'published' => true,
                        'type' => 'ucats_to_mark',
                        'to_mark_id' => $mark["id"],
                        'count' => 0 
                    ];
                    
                    
                    if ($include_models) {
                        $models_curl = curl_init();
                        curl_setopt($models_curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_car_models.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&car_id=" . urlencode($mark["id"]));
                        curl_setopt($models_curl, CURLOPT_HEADER, 0);
                        curl_setopt($models_curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($models_curl, CURLOPT_SSL_VERIFYHOST, 0);
                        curl_setopt($models_curl, CURLOPT_SSL_VERIFYPEER, 0);
                        curl_setopt($models_curl, CURLOPT_TIMEOUT, 30);
                        
                        $models_result = curl_exec($models_curl);
                        curl_close($models_curl);
                        
                        $models_data = json_decode($models_result, true);
                        
                        if ($models_data && $models_data["status"] === "ok" && isset($models_data["list"])) {
                            $models = [];
                            foreach ($models_data["list"] as $model) {
                                $model_data = [
                                    'id' => 'to_model_' . $model["id"],
                                    'name' => $model["name"] . (!empty($model["content"]) ? ' ' . $model["content"] : ''),
                                    'alias' => strtolower(str_replace(' ', '_', $model["name"])),
                                    'url' => '/shop/katalogi-ucats/to/' . $mark["id"] . '/' . $model["id"],
                                    'level' => 2,
                                    'parent_id' => 'to_mark_' . $mark["id"],
                                    'has_subcategories' => true,
                                    'published' => true,
                                    'type' => 'ucats_to_model',
                                    'to_mark_id' => $mark["id"],
                                    'to_model_id' => $model["id"],
                                    'count' => 0 
                                ];
                                
                                
                                if ($include_types) {
                                    $types_curl = curl_init();
                                    curl_setopt($types_curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_types.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&model_id=" . urlencode($model["id"]));
                                    curl_setopt($types_curl, CURLOPT_HEADER, 0);
                                    curl_setopt($types_curl, CURLOPT_RETURNTRANSFER, 1);
                                    curl_setopt($types_curl, CURLOPT_SSL_VERIFYHOST, 0);
                                    curl_setopt($types_curl, CURLOPT_SSL_VERIFYPEER, 0);
                                    curl_setopt($types_curl, CURLOPT_TIMEOUT, 3);
                                    
                                    $types_result = curl_exec($types_curl);
                                    curl_close($types_curl);
                                    
                                    $types_data = json_decode($types_result, true);
                                    
                                    if ($types_data && $types_data["status"] === "ok" && isset($types_data["list"])) {
                                        $types = [];
                                        foreach ($types_data["list"] as $type) {
                                            $display_parts = [];
                                            if (!empty($type["name"])) $display_parts[] = $type["name"];
                                            if (!empty($type["engine"])) $display_parts[] = $type["engine"];
                                            if (!empty($type["engine_model"])) $display_parts[] = $type["engine_model"];
                                            if (!empty($type["engine_horse"])) $display_parts[] = $type["engine_horse"] . 'л.с.';
                                            if (!empty($type["type_year"])) $display_parts[] = $type["type_year"];
                                            
                                            $types[] = [
                                                'id' => 'to_type_' . $type["id"],
                                                'name' => implode(', ', $display_parts),
                                                'alias' => 'type_' . $type["id"],
                                                'url' => '/shop/katalogi-ucats/to/' . $mark["id"] . '/' . $model["id"] . '/' . $type["id"],
                                                'level' => 3,
                                                'parent_id' => 'to_model_' . $model["id"],
                                                'has_subcategories' => false,
                                                'published' => true,
                                                'type' => 'ucats_to_type',
                                                'to_mark_id' => $mark["id"],
                                                'to_model_id' => $model["id"],
                                                'to_type_id' => $type["id"],
                                                'count' => 0 
                                            ];
                                        }
                                        $model_data['subcategories'] = $types;
                                        $model_data['count'] = count($types);
                                    }
                                }
                                
                                $models[] = $model_data;
                            }
                            $mark_data['subcategories'] = $models;
                            $mark_data['count'] = count($models);
                        }
                    }
                    
                    $marks[] = $mark_data;
                }
            }
            
            $response = [
                'success' => true,
                'data' => $marks,
                'total' => count($marks),
                'level' => 'marks'
            ];
        }
        
        elseif ($mark_id && !$model_id) {
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_car_models.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&car_id=" . urlencode($mark_id));
            curl_setopt($curl, CURLOPT_HEADER, 0);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            
            $curl_result = curl_exec($curl);
            curl_close($curl);
            
            $result = json_decode($curl_result, true);
            
            if (!$result || $result["status"] !== "ok") {
                throw new Exception('Ошибка получения моделей из каталога ТО');
            }
            
            $models = [];
            if (isset($result["list"]) && is_array($result["list"])) {
                foreach ($result["list"] as $model) {
                    $model_data = [
                        'id' => 'to_model_' . $model["id"],
                        'name' => $model["name"] . (!empty($model["content"]) ? ' ' . $model["content"] : ''),
                        'alias' => strtolower(str_replace(' ', '_', $model["name"])),
                        'url' => '/shop/katalogi-ucats/to/' . $mark_id . '/' . $model["id"],
                        'level' => 2,
                        'parent_id' => 'to_mark_' . $mark_id,
                        'has_subcategories' => true,
                        'published' => true,
                        'type' => 'ucats_to_model',
                        'to_mark_id' => $mark_id,
                        'to_model_id' => $model["id"],
                        'count' => 0
                    ];
                    
                    
                    if ($include_types) {
                        $types_curl = curl_init();
                        curl_setopt($types_curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_types.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&model_id=" . urlencode($model["id"]));
                        curl_setopt($types_curl, CURLOPT_HEADER, 0);
                        curl_setopt($types_curl, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($types_curl, CURLOPT_SSL_VERIFYHOST, 0);
                        curl_setopt($types_curl, CURLOPT_SSL_VERIFYPEER, 0);
                        curl_setopt($types_curl, CURLOPT_TIMEOUT, 30);
                        
                        $types_result = curl_exec($types_curl);
                        curl_close($types_curl);
                        
                        $types_data = json_decode($types_result, true);
                        
                        if ($types_data && $types_data["status"] === "ok" && isset($types_data["list"])) {
                            $types = [];
                            foreach ($types_data["list"] as $type) {
                                $display_parts = [];
                                if (!empty($type["name"])) $display_parts[] = $type["name"];
                                if (!empty($type["engine"])) $display_parts[] = $type["engine"];
                                if (!empty($type["engine_model"])) $display_parts[] = $type["engine_model"];
                                if (!empty($type["engine_horse"])) $display_parts[] = $type["engine_horse"] . 'л.с.';
                                if (!empty($type["type_year"])) $display_parts[] = $type["type_year"];
                                
                                $types[] = [
                                    'id' => 'to_type_' . $type["id"],
                                    'name' => implode(', ', $display_parts),
                                    'alias' => 'type_' . $type["id"],
                                    'url' => '/shop/katalogi-ucats/to/' . $mark_id . '/' . $model["id"] . '/' . $type["id"],
                                    'level' => 3,
                                    'parent_id' => 'to_model_' . $model["id"],
                                    'has_subcategories' => false,
                                    'published' => true,
                                    'type' => 'ucats_to_type',
                                    'to_mark_id' => $mark_id,
                                    'to_model_id' => $model["id"],
                                    'to_type_id' => $type["id"],
                                    'count' => 0
                                ];
                            }
                            $model_data['subcategories'] = $types;
                            $model_data['count'] = count($types);
                        }
                    }
                    
                    $models[] = $model_data;
                }
            }
            
            $response = [
                'success' => true,
                'data' => $models,
                'total' => count($models),
                'level' => 'models',
                'mark_id' => $mark_id
            ];
        }
        
        elseif ($mark_id && $model_id) {
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_types.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&model_id=" . urlencode($model_id));
            curl_setopt($curl, CURLOPT_HEADER, 0);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            
            $curl_result = curl_exec($curl);
            curl_close($curl);
            
            $result = json_decode($curl_result, true);
            
            if (!$result || $result["status"] !== "ok") {
                throw new Exception('Ошибка получения комплектаций из каталога ТО');
            }
            
            $types = [];
            if (isset($result["list"]) && is_array($result["list"])) {
                foreach ($result["list"] as $type) {
                    $display_parts = [];
                    if (!empty($type["name"])) $display_parts[] = $type["name"];
                    if (!empty($type["engine"])) $display_parts[] = $type["engine"];
                    if (!empty($type["engine_model"])) $display_parts[] = $type["engine_model"];
                    if (!empty($type["engine_horse"])) $display_parts[] = $type["engine_horse"] . 'л.с.';
                    if (!empty($type["type_year"])) $display_parts[] = $type["type_year"];
                    
                    $types[] = [
                        'id' => 'to_type_' . $type["id"],
                        'name' => implode(', ', $display_parts),
                        'alias' => 'type_' . $type["id"],
                        'url' => '/shop/katalogi-ucats/to/' . $mark_id . '/' . $model_id . '/' . $type["id"],
                        'level' => 3,
                        'parent_id' => 'to_model_' . $model_id,
                        'has_subcategories' => false,
                        'published' => true,
                        'type' => 'ucats_to_type',
                        'to_mark_id' => $mark_id,
                        'to_model_id' => $model_id,
                        'to_type_id' => $type["id"],
                        'count' => 0 
                    ];
                }
            }
            
            $response = [
                'success' => true,
                'data' => $types,
                'total' => count($types),
                'level' => 'types',
                'mark_id' => $mark_id,
                'model_id' => $model_id
            ];
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_models_by_mark') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $to_mark = isset($_GET['to_mark']) ? (int)$_GET['to_mark'] : 0;
        
        if (!$to_mark) {
            throw new Exception('Параметр to_mark обязателен');
        }
        
        
        global $DP_Config;
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_car_models.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&car_id=" . urlencode($to_mark));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        
        $curl_result = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        
        if ($curl_error) {
            throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
        }
        
        $result = json_decode($curl_result, true);
        
        if (!$result || $result["status"] !== "ok") {
            throw new Exception('Ошибка получения моделей из каталога ТО');
        }
        
        $models = [];
        if (isset($result["list"]) && is_array($result["list"])) {
            foreach ($result["list"] as $model) {
                $models[] = [
                    'id' => 'to_model_' . $model["id"],
                    'name' => $model["name"] . (!empty($model["content"]) ? ' ' . $model["content"] : ''),
                    'alias' => strtolower(str_replace(' ', '_', $model["name"])),
                    'url' => '/shop/katalogi-ucats/to/' . $to_mark . '/' . $model["id"],
                    'level' => 2,
                    'parent_id' => 'to_mark_' . $to_mark,
                    'has_subcategories' => true,
                    'published' => true,
                    'type' => 'ucats_to_model',
                    'to_mark_id' => $to_mark,
                    'to_model_id' => $model["id"],
                    'count' => 0, 
                    'image' => '/content/files/images/catalog_photos/catalog_to.png'
                ];
            }
        }
        
        echo json_encode([
            'success' => true,
            'models' => $models,
            'mark_id' => (int)$to_mark,
            'total' => count($models)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_model_types_by_model') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $to_model = isset($_GET['to_model']) ? (int)$_GET['to_model'] : 0;
        $to_mark = isset($_GET['to_mark']) ? (int)$_GET['to_mark'] : 0;
        
        if (!$to_model) {
            throw new Exception('Параметр to_model обязателен');
        }
        
        
        global $DP_Config;
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_types.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&model_id=" . urlencode($to_model));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        
        $curl_result = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        
        if ($curl_error) {
            throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
        }
        
        $result = json_decode($curl_result, true);
        
        if (!$result || $result["status"] !== "ok") {
            throw new Exception('Ошибка получения комплектаций из каталога ТО');
        }
        
        $model_types = [];
        if (isset($result["list"]) && is_array($result["list"])) {
            foreach ($result["list"] as $type) {
                $display_parts = [];
                if (isset($type["name"]) && !empty($type["name"])) {
                    $display_parts[] = $type["name"];
                }
                if (isset($type["engine"]) && !empty($type["engine"])) {
                    $display_parts[] = $type["engine"];
                }
                if (isset($type["engine_model"]) && !empty($type["engine_model"])) {
                    $display_parts[] = $type["engine_model"];
                }
                if (isset($type["engine_horse"]) && !empty($type["engine_horse"])) {
                    $display_parts[] = $type["engine_horse"] . 'л.с.';
                }
                if (isset($type["type_year"]) && !empty($type["type_year"])) {
                    $display_parts[] = $type["type_year"];
                }
                
                $model_types[] = [
                    'id' => 'to_type_' . $type["id"],
                    'name' => implode(', ', $display_parts),
                    'alias' => 'type_' . $type["id"],
                    'url' => '/shop/katalogi-ucats/to/' . $to_mark . '/' . $to_model . '/' . $type["id"],
                    'level' => 3,
                    'parent_id' => 'to_model_' . $to_model,
                    'has_subcategories' => false,
                    'published' => true,
                    'type' => 'ucats_to_type',
                    'to_mark_id' => $to_mark,
                    'to_model_id' => $to_model,
                    'to_type_id' => $type["id"],
                    'count' => 0, 
                    'image' => '/content/files/images/catalog_photos/catalog_to.png',
                    
                    'original_name' => isset($type["name"]) ? $type["name"] : '',
                    'engine' => isset($type["engine"]) ? $type["engine"] : '',
                    'engine_model' => isset($type["engine_model"]) ? $type["engine_model"] : '',
                    'engine_horse' => isset($type["engine_horse"]) ? $type["engine_horse"] : '',
                    'type_year' => isset($type["type_year"]) ? $type["type_year"] : ''
                ];
            }
        }
        
        echo json_encode([
            'success' => true,
            'model_types' => $model_types,
            'model_id' => (int)$to_model,
            'mark_id' => (int)$to_mark,
            'total' => count($model_types)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_to_products') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $to_mark_id = isset($_GET['to_mark_id']) ? (int)$_GET['to_mark_id'] : null;
        $to_model_id = isset($_GET['to_model_id']) ? (int)$_GET['to_model_id'] : null;
        $to_type_id = isset($_GET['to_type_id']) ? (int)$_GET['to_type_id'] : null;
        
        
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 20;
        
        
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $article_filter = isset($_GET['article']) ? trim($_GET['article']) : '';
        $manufacturer_filter = isset($_GET['manufacturer']) ? trim($_GET['manufacturer']) : '';
        
        
        if (!$to_type_id) {
            throw new Exception('Для получения товаров ТО необходимо указать ID комплектации (to_type_id)');
        }
        
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $DP_Config->ucats_url . "ucats/to/get_parts.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&type_id=" . urlencode($to_type_id));
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        
        $curl_result = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        
        if ($curl_error) {
            throw new Exception('Ошибка подключения к каталогу ТО: ' . $curl_error);
        }
        
        $result = json_decode($curl_result, true);
        
        if (!$result || $result["status"] !== "ok") {
            throw new Exception('Ошибка получения товаров из каталога ТО');
        }
        
        $raw_products = $result["list"] ?? [];
        
        
        $debug_info = null;
        if (isset($_GET['debug']) || isset($_POST['debug'])) {
            $debug_info = [
                'ucats_response_status' => $result["status"] ?? 'unknown',
                'raw_products_count' => count($raw_products),
                'first_product_keys' => !empty($raw_products) ? array_keys($raw_products[0]) : [],
                'first_product_sample' => !empty($raw_products) ? $raw_products[0] : null,
                'request_url' => $DP_Config->ucats_url . "ucats/to/get_parts.php?login=" . urlencode($DP_Config->ucats_login) . "&password=" . urlencode($DP_Config->ucats_password) . "&type_id=" . urlencode($to_type_id)
            ];
        }
        
        
        $filtered_products = [];
        foreach ($raw_products as $product) {
            $should_include = true;
            
            
            if (!empty($search)) {
                $search_fields = [
                    $product['descr'] ?? '',
                    $product['search'] ?? '', 
                    $product['comment'] ?? '',
                    $product['manufacturer'] ?? '',
                    $product['article'] ?? ''
                ];
                $search_text = strtolower(implode(' ', $search_fields));
                $search_query = strtolower($search);
                
                if (strpos($search_text, $search_query) === false) {
                    $should_include = false;
                }
            }
            
            
            if ($should_include && !empty($article_filter)) {
                $product_article = strtolower($product['search'] ?? $product['article'] ?? '');
                $filter_article = strtolower($article_filter);
                
                if (strpos($product_article, $filter_article) === false) {
                    $should_include = false;
                }
            }
            
            
            if ($should_include && !empty($manufacturer_filter)) {
                $product_manufacturer = strtolower($product['manufacturer'] ?? '');
                $filter_manufacturer = strtolower($manufacturer_filter);
                
                if (strpos($product_manufacturer, $filter_manufacturer) === false) {
                    $should_include = false;
                }
            }
            
            if ($should_include) {
                $filtered_products[] = $product;
            }
        }
        
        
        $total_products = count($filtered_products);
        $total_pages = ceil($total_products / $limit);
        $offset = ($page - 1) * $limit;
        $paginated_products = array_slice($filtered_products, $offset, $limit);
        
        
        $formatted_products = [];
        foreach ($paginated_products as $index => $product) {
            
            $product_id = 'ucats_to_' . $to_mark_id . '_' . $to_model_id . '_' . $to_type_id . '_' . ($product['id'] ?? $index);
            
            
            $image_path = '/content/files/images/catalog_photos/catalog_to.png'; 
            if (!empty($product['img'])) {
                $image_path = $product['img'];
            }
            
            
            $article = $product['search'] ?? $product['article'] ?? '';
            $manufacturer = $product['manufacturer'] ?? '';
            
            
            $price_offers = [[
                'price' => 0,
                'price_formatted' => 'Цена по запросу',
                'exist' => 0,
                'time_to_exe' => 0
            ]];
            
            
            
            if ((!empty($article) && !empty($manufacturer)) && 
                (!empty($search) || !empty($article_filter) || !empty($manufacturer_filter))) {
                try {
                    
                    $customer_offices = [];
                    
                    
                    if (isset($_SESSION['user_id'])) {
                        $user_id = (int)$_SESSION['user_id'];
                        $db_link = $DP_Config->dbLink;
                        
                        $offices_query = $db_link->prepare('SELECT office_id FROM shop_offices_users WHERE user_id = ?;');
                        $offices_query->execute([$user_id]);
                        while ($office = $offices_query->fetch()) {
                            $customer_offices[] = (int)$office['office_id'];
                        }
                    }
                    
                    
                    if (empty($customer_offices)) {
                        $customer_offices = [1]; 
                    }
                    
                    
                    $docpart_price_info = get_ucats_product_price_from_docpart_system($manufacturer, $article, $customer_offices);
                    
                    if ($docpart_price_info['price'] > 0) {
                        $price_offers = [[
                            'price' => $docpart_price_info['price'],
                            'price_formatted' => number_format($docpart_price_info['price'], 0, '.', ' ') . ' ₽',
                            'exist' => $docpart_price_info['exist'],
                            'time_to_exe' => $docpart_price_info['time_to_exe'],
                            'office_id' => $docpart_price_info['office_id'],
                            'storage_id' => $docpart_price_info['storage_id'],
                            'storage_record_id' => $docpart_price_info['storage_record_id']
                        ]];
                    }
                } catch (Exception $e) {
                    
                }
            }
            
            $formatted_products[] = [
                'id' => $product_id,
                'name' => $product['descr'] ?? $product['name'] ?? 'Товар ТО',
                'alias' => $product_id,
                'url' => '/shop/katalogi-ucats/to/' . $to_mark_id . '/' . $to_model_id . '/' . $to_type_id . '/' . $product_id,
                'description' => $product['comment'] ?? $product['description'] ?? '',
                'article' => $article,
                'manufacturer' => $manufacturer,
                'catalog_type' => 'to',
                'category' => [
                    'id' => 'ucats_to',
                    'name' => 'Каталог ТО',
                    'url' => '/shop/katalogi-ucats/to'
                ],
                'images' => [[
                    'id' => 1,
                    'url' => $image_path,
                    'filename' => basename($image_path)
                ]],
                'properties' => [],
                'price_offers' => $price_offers,
                'published' => true,
                'source' => 'ucats_to',
                'to_mark_id' => $to_mark_id,
                'to_model_id' => $to_model_id,
                'to_type_id' => $to_type_id
            ];
        }
        
        
        $response = [
            'success' => true,
            'data' => $formatted_products,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_products' => $total_products,
                'per_page' => $limit,
                'has_next' => $page < $total_pages,
                'has_prev' => $page > 1,
                'next_page' => $page < $total_pages ? $page + 1 : null,
                'prev_page' => $page > 1 ? $page - 1 : null
            ],
            'filters' => [
                'to_mark_id' => $to_mark_id,
                'to_model_id' => $to_model_id,
                'to_type_id' => $to_type_id,
                'search' => $search,
                'article' => $article_filter,
                'manufacturer' => $manufacturer_filter
            ]
        ];
        
        
        if ($debug_info !== null) {
            $response['debug'] = $debug_info;
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_car_to_link') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = $_REQUEST['session_token'] ?? null;
        $car_id = $_REQUEST['car_id'] ?? null;
        
        
        if (empty($car_id)) {
            throw new Exception('Не указан ID автомобиля');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $car_query = $db_link->prepare('SELECT `id`, `caption`, `to_json` FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
        $car_query->execute([$car_id, $user_id]);
        $car = $car_query->fetch();
        
        if (!$car) {
            throw new Exception('Автомобиль не найден');
        }
        
        
        $to_data = null;
        if (!empty($car['to_json'])) {
            $to_data = json_decode($car['to_json'], true);
        }
        
        echo json_encode([
            'success' => true,
            'car_id' => (int)$car['id'],
            'caption' => $car['caption'],
            'to_link' => $to_data,
            'has_to_link' => !empty($to_data)
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'update_car_to_link') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $car_id = null;
        $to_mark = null;
        $to_model = null;
        $to_model_types = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        $fields = ['session_token', 'car_id', 'to_mark', 'to_model', 'to_model_types'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $$field = $_POST[$field];
            } elseif (isset($json_data[$field])) {
                $$field = $json_data[$field];
            }
        }
        
        
        if (empty($car_id) || !is_numeric($car_id)) {
            throw new Exception('Не указан ID автомобиля');
        }
        
        
        $user_id = DP_User::getUserId();
        
        if ($user_id == 0) {
            
            if (empty($session_token)) {
                throw new Exception('Требуется авторизация');
            }
            
            $session_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_query->execute([$session_token]);
            $session_record = $session_query->fetch();
            
            if (!$session_record || $session_record['user_id'] == 0) {
                throw new Exception('Недействительный токен сессии');
            }
            
            $user_id = $session_record['user_id'];
        }
        
        
        $car_check_query = $db_link->prepare('SELECT `id` FROM `shop_docpart_garage` WHERE `id` = ? AND `user_id` = ?');
        $car_check_query->execute([$car_id, $user_id]);
        
        if (!$car_check_query->fetch()) {
            throw new Exception('Автомобиль не найден или не принадлежит пользователю');
        }
        
        
        if (!empty($to_mark) && !is_numeric($to_mark)) {
            throw new Exception('Неверный ID марки ТО');
        }
        
        if (!empty($to_model) && !is_numeric($to_model)) {
            throw new Exception('Неверный ID модели ТО');
        }
        
        if (!empty($to_model_types) && !is_numeric($to_model_types)) {
            throw new Exception('Неверный ID комплектации ТО');
        }
        
        
        $to_json = null;
        if (!empty($to_mark) && !empty($to_model) && !empty($to_model_types)) {
            $to_json = json_encode([
                'mark_id' => (int)$to_mark,
                'model_id' => (int)$to_model,
                'model_type_id' => (int)$to_model_types
            ], JSON_UNESCAPED_UNICODE);
        }
        
        
        $update_query = $db_link->prepare('UPDATE `shop_docpart_garage` SET `to_json` = ? WHERE `id` = ? AND `user_id` = ?');
        
        if (!$update_query->execute([$to_json, $car_id, $user_id])) {
            throw new Exception('Ошибка обновления привязки к каталогу ТО');
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Привязка к каталогу ТО успешно обновлена',
            'to_data' => $to_json ? json_decode($to_json, true) : null
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_order_history') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $session_token = null;
        $page = 1;
        $limit = 20;
        $order_id = null;
        $status_filter = null;
        $paid_filter = null;
        $time_from = null;
        $time_to = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        } elseif (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        }
        
        if (isset($_GET['page'])) {
            $page = max(1, (int)$_GET['page']);
        } elseif (isset($_POST['page'])) {
            $page = max(1, (int)$_POST['page']);
        } elseif (isset($json_data['page'])) {
            $page = max(1, (int)$json_data['page']);
        }
        
        if (isset($_GET['limit'])) {
            $limit = min(100, max(1, (int)$_GET['limit']));
        } elseif (isset($_POST['limit'])) {
            $limit = min(100, max(1, (int)$_POST['limit']));
        } elseif (isset($json_data['limit'])) {
            $limit = min(100, max(1, (int)$json_data['limit']));
        }
        
        if (isset($_GET['order_id'])) {
            $order_id = (int)$_GET['order_id'];
        } elseif (isset($_POST['order_id'])) {
            $order_id = (int)$_POST['order_id'];
        } elseif (isset($json_data['order_id'])) {
            $order_id = (int)$json_data['order_id'];
        }
        
        if (isset($_GET['status'])) {
            $status_filter = (int)$_GET['status'];
        } elseif (isset($_POST['status'])) {
            $status_filter = (int)$_POST['status'];
        } elseif (isset($json_data['status'])) {
            $status_filter = (int)$json_data['status'];
        }
        
        if (isset($_GET['paid'])) {
            $paid_filter = (int)$_GET['paid'];
        } elseif (isset($_POST['paid'])) {
            $paid_filter = (int)$_POST['paid'];
        } elseif (isset($json_data['paid'])) {
            $paid_filter = (int)$json_data['paid'];
        }
        
        if (isset($_GET['time_from'])) {
            $time_from = (int)$_GET['time_from'];
        } elseif (isset($_POST['time_from'])) {
            $time_from = (int)$_POST['time_from'];
        } elseif (isset($json_data['time_from'])) {
            $time_from = (int)$json_data['time_from'];
        }
        
        if (isset($_GET['time_to'])) {
            $time_to = (int)$_GET['time_to'];
        } elseif (isset($_POST['time_to'])) {
            $time_to = (int)$_POST['time_to'];
        } elseif (isset($json_data['time_to'])) {
            $time_to = (int)$json_data['time_to'];
        }
        
        
        $user_id = DP_User::getUserId();
        
        
        if (!empty($session_token)) {
            $session_check_query = $db_link->prepare('SELECT `user_id` FROM `sessions` WHERE `session` = ?');
            $session_check_query->execute([$session_token]);
            $session_record = $session_check_query->fetch();
            
            if ($session_record && $session_record['user_id'] > 0) {
                $user_id = (int)$session_record['user_id'];
            }
        }
        
        if ($user_id <= 0) {
            throw new Exception('Пользователь не авторизован');
        }
        
        
        $user_id = (int)$user_id;
        
        
        $orders_items_statuses_not_count = [];
        $WHERE_statuses_not_count = '';
        
        
        $binding_values = [$user_id];
        
        $WHERE_CONDITIONS = ' WHERE `user_id` = ?';
        
        
        if ($order_id !== null && $order_id > 0) {
            $WHERE_CONDITIONS .= ' AND `id` = ?';
            $binding_values[] = $order_id;
        }
        
        if ($status_filter !== null && $status_filter > 0) {
            $WHERE_CONDITIONS .= ' AND `status` = ?';
            $binding_values[] = $status_filter;
        }
        
        if ($paid_filter !== null && $paid_filter >= 0) {
            $WHERE_CONDITIONS .= ' AND `paid` = ?';
            $binding_values[] = $paid_filter;
        }
        
        if ($time_from !== null && $time_from > 0) {
            $WHERE_CONDITIONS .= ' AND `time` >= ?';
            $binding_values[] = $time_from;
        }
        
        if ($time_to !== null && $time_to > 0) {
            $WHERE_CONDITIONS .= ' AND `time` <= ?';
            $binding_values[] = $time_to;
        }
        
        
        $count_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_orders`' . $WHERE_CONDITIONS);
        $count_query->execute($binding_values);
        $total_orders = (int)$count_query->fetchColumn();
        
        
        $offset = ($page - 1) * $limit;
        $total_pages = ceil($total_orders / $limit);
        
        
        $SQL_SELECT_ORDERS = '
            SELECT 
                `shop_orders`.`id`,
                `shop_orders`.`time`,
                `shop_orders`.`status`,
                `shop_orders`.`paid`,
                `shop_orders`.`paid_type`,
                `shop_orders`.`how_get`,
                `shop_orders`.`how_get_json`,
                `shop_orders`.`office_id`,
                `shop_orders`.`phone_not_auth`,
                `shop_orders`.`email_not_auth`,
                `shop_orders`.`successfully_created`,
                (SELECT `name` FROM `shop_orders_statuses_ref` WHERE `id` = `shop_orders`.`status`) AS `status_name`,
                (SELECT `color` FROM `shop_orders_statuses_ref` WHERE `id` = `shop_orders`.`status`) AS `status_color`,
                "" AS `obtain_caption`,
                "" AS `paid_type_name`,
                "" AS `office_name`,
                0 AS `unread_messages`,
                (SELECT COUNT(*) FROM `shop_orders_items` WHERE `order_id` = `shop_orders`.`id`) AS `total_items`,
                COALESCE((SELECT SUM(`price` * `count_need`) FROM `shop_orders_items` WHERE `order_id` = `shop_orders`.`id`), 0) AS `total_sum`,
                "" AS `garage_ids`
            FROM `shop_orders`' . 
            $WHERE_CONDITIONS . ' 
            ORDER BY `time` DESC 
            LIMIT ' . (int)$offset . ', ' . (int)$limit;
        
        $orders_query = $db_link->prepare($SQL_SELECT_ORDERS);
        $orders_query->execute($binding_values);
        
        $orders = [];
        $order_ids = [];
        
        while ($order = $orders_query->fetch(PDO::FETCH_ASSOC)) {
            
            
            $order['time_formatted'] = date('d.m.Y H:i', $order['time']);
            $order['date_formatted'] = date('d.m.Y', $order['time']);
            $order['total_sum_formatted'] = number_format($order['total_sum'], 2, '.', ' ') . ' руб.';
            $order['paid_status'] = $order['paid'] == 1 ? 'Оплачен' : ($order['paid'] == 2 ? 'Частично оплачен' : 'Не оплачен');
            $order['has_unread_messages'] = $order['unread_messages'] > 0;
            
            
            if (!empty($order['how_get_json'])) {
                $how_get_data = json_decode($order['how_get_json'], true);
                $order['how_get_data'] = $how_get_data;
            } else {
                $order['how_get_data'] = null;
            }
            
            
            if (!empty($order['garage_ids'])) {
                $order['garage_ids'] = array_map('intval', explode(',', $order['garage_ids']));
            } else {
                $order['garage_ids'] = [];
            }
            
            $orders[] = $order;
            $order_ids[] = $order['id'];
        }
        
        
        $order_items = [];
        if (!empty($order_ids)) {
            $items_query = $db_link->prepare('
                SELECT 
                    `order_id`,
                    `id`,
                    `product_type`,
                    `product_id`,
                    `price`,
                    `count_need`,
                    `status`,
                    `t2_manufacturer`,
                    `t2_article`,
                    `t2_name`,
                    `t2_exist`,
                    `t2_time_to_exe`,
                    (SELECT `name` FROM `shop_orders_items_statuses_ref` WHERE `id` = `shop_orders_items`.`status`) AS `status_name`,
                    (SELECT `color` FROM `shop_orders_items_statuses_ref` WHERE `id` = `shop_orders_items`.`status`) AS `status_color`,
                    (`price` * `count_need`) AS `item_total`
                FROM `shop_orders_items` 
                WHERE `order_id` IN (' . str_repeat('?,', count($order_ids) - 1) . '?)
                ORDER BY `order_id`, `id`
            ');
            $items_query->execute($order_ids);
            
            while ($item = $items_query->fetch(PDO::FETCH_ASSOC)) {
                $item['item_total_formatted'] = number_format($item['item_total'], 2, '.', ' ') . ' руб.';
                $item['price_formatted'] = number_format($item['price'], 2, '.', ' ') . ' руб.';
                
                
                $item['image_src'] = '';
                
                if ($item['product_type'] == 1 && !empty($item['product_id'])) {
                    
                    $image_query = $db_link->prepare("SELECT `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `id` ASC LIMIT 1");
                    $image_query->execute([$item['product_id']]);
                    $image_record = $image_query->fetch(PDO::FETCH_ASSOC);
                    
                    if ($image_record && !empty($image_record['file_name'])) {
                        $image_file = trim($image_record['file_name']);
                        if (strpos($image_file, '/') !== false) {
                            
                            $item['image_src'] = $image_file;
                        } else {
                            
                            if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/content/files/images/products_images/" . $image_file)) {
                                $item['image_src'] = "/content/files/images/products_images/" . $image_file;
                            }
                        }
                    }
                } elseif ($item['product_type'] == 2) {
                    
                    if (!empty($item['product_id'])) {
                        
                        $image_query = $db_link->prepare("SELECT `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `id` ASC LIMIT 1");
                        $image_query->execute([$item['product_id']]);
                        $image_record = $image_query->fetch(PDO::FETCH_ASSOC);
                        
                        if ($image_record && !empty($image_record['file_name'])) {
                            $image_file = trim($image_record['file_name']);
                            if (strpos($image_file, '/') !== false) {
                                
                                $item['image_src'] = $image_file;
                            } else {
                                
                                if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/content/files/images/products_images/" . $image_file)) {
                                    $item['image_src'] = "/content/files/images/products_images/" . $image_file;
                                }
                            }
                        }
                    } else {
                        
                        if (!empty($item['t2_manufacturer']) && !empty($item['t2_article'])) {
                            
                            $search_article = mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $item['t2_article']), "UTF-8");
                            
                            
                            $catalog_search_query = $db_link->prepare("
                                SELECT cp.id as product_id
                                FROM `shop_catalogue_products` cp
                                JOIN `shop_properties_values_text` pvt ON cp.id = pvt.product_id
                                JOIN `shop_categories_properties_map` cpm ON pvt.property_id = cpm.id
                                WHERE cpm.value = 'Артикул' 
                                AND cpm.property_type_id = 3
                                AND UPPER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(pvt.value, ' ', ''), '-', ''), '.', ''), '/', ''), '_', '')) = ?
                                LIMIT 1
                            ");
                            $catalog_search_query->execute([$search_article]);
                            $catalog_product = $catalog_search_query->fetch(PDO::FETCH_ASSOC);
                            
                            if ($catalog_product) {
                                
                                $image_query = $db_link->prepare("SELECT `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `id` ASC LIMIT 1");
                                $image_query->execute([$catalog_product['product_id']]);
                                $image_record = $image_query->fetch(PDO::FETCH_ASSOC);
                                
                                if ($image_record && !empty($image_record['file_name'])) {
                                    $image_file = trim($image_record['file_name']);
                                    if (strpos($image_file, '/') !== false) {
                                        
                                        $item['image_src'] = $image_file;
                                    } else {
                                        
                                        if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/content/files/images/products_images/" . $image_file)) {
                                            $item['image_src'] = "/content/files/images/products_images/" . $image_file;
                                        }
                                    }
                                }
                            }
                            
                            
                            if (empty($item['image_src'])) {
                                $ucats_api_url = "https://yap.dev-panda.ru/?action=get_ucats_product_by_article&article=" . urlencode($item['t2_article']) . "&manufacturer=" . urlencode($item['t2_manufacturer']);
                                
                                $context = stream_context_create([
                                    'http' => [
                                        'timeout' => 3, 
                                        'method' => 'GET',
                                        'header' => 'User-Agent: YAP-Internal-API/1.0'
                                    ]
                                ]);
                                
                                $ucats_response = @file_get_contents($ucats_api_url, false, $context);
                                
                                if ($ucats_response) {
                                    $ucats_data = json_decode($ucats_response, true);
                                    if ($ucats_data && isset($ucats_data['success']) && $ucats_data['success'] && 
                                        isset($ucats_data['product']['images']) && !empty($ucats_data['product']['images'])) {
                                        
                                        
                                        $first_image = $ucats_data['product']['images'][0];
                                        if (isset($first_image['url']) && !empty($first_image['url'])) {
                                            $item['image_src'] = $first_image['url'];
                                        }
                                    }
                                }
                            }
                        }
                    }
                    
                    
                    if (empty($item['image_src'])) {
                        
                        if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/content/files/images/no_image.png")) {
                            $item['image_src'] = "/content/files/images/no_image.png";
                        }
                    }
                }
                
                $order_items[$item['order_id']][] = $item;
            }
        }
        
        
        foreach ($orders as &$order) {
            $order['items'] = $order_items[$order['id']] ?? [];
        }
        
        
        $statuses_query = $db_link->prepare('SELECT * FROM `shop_orders_statuses_ref` ORDER BY `order` ASC');
        $statuses_query->execute();
        $available_statuses = [];
        while ($status = $statuses_query->fetch(PDO::FETCH_ASSOC)) {
            $available_statuses[] = [
                'id' => (int)$status['id'],
                'name' => $status['name'],
                'color' => $status['color']
            ];
        }
        

        
        echo json_encode([
            'success' => true,
            'orders' => $orders,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_orders' => $total_orders,
                'limit' => $limit,
                'has_next' => $page < $total_pages,
                'has_prev' => $page > 1
            ],
            'filters' => [
                'order_id' => $order_id,
                'status' => $status_filter,
                'paid' => $paid_filter,
                'time_from' => $time_from,
                'time_to' => $time_to
            ],
            'available_statuses' => $available_statuses,
            'user_id' => $user_id
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'get_order_history_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'add_bookmark') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $session_token = null;
        $product_id = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        } elseif (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        }
        
        if (isset($_POST['product_id'])) {
            $product_id = $_POST['product_id'];
        } elseif (isset($json_data['product_id'])) {
            $product_id = $json_data['product_id'];
        } elseif (isset($_GET['product_id'])) {
            $product_id = $_GET['product_id'];
        }
        
        
        if (empty($product_id)) {
            echo json_encode([
                'success' => false,
                'error' => 'Не указан ID товара'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }

        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $user_session = null;
        if ($session_token) {
            
            $stmt = $db_link->prepare("SELECT * FROM sessions WHERE session = ?");
            $stmt->execute([$session_token]);
            $user_session = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user_session) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Неверный токен сессии'
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }
        } else {
            
            $user_session = DP_User::getUserSession();
            if (!$user_session) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Не найдена сессия пользователя'
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }
        }
        
        
        $user_id = $user_session['user_id'] ?? 0;
        $session_id = ($user_id > 0) ? 0 : $user_session['id'];
        
        
        $bookmarks = [];
        if ($user_id > 0) {
            $bookmarks_query = $db_link->prepare("SELECT data_value FROM users_options WHERE user_id = ? AND data_key = 'bookmarks'");
            $bookmarks_query->execute([$user_id]);
        } else {
            $bookmarks_query = $db_link->prepare("SELECT data_value FROM users_options WHERE session_id = ? AND data_key = 'bookmarks'");
            $bookmarks_query->execute([$session_id]);
        }
        
        $bookmarks_data = $bookmarks_query->fetchColumn();
        if ($bookmarks_data) {
            $bookmarks = json_decode($bookmarks_data, true);
            if (!is_array($bookmarks)) {
                $bookmarks = [];
            }
        }
        
        
        if (in_array($product_id, $bookmarks)) {
            echo json_encode([
                'success' => false,
                'error' => 'Товар уже в закладках',
                'product_id' => $product_id,
                'total_bookmarks' => count($bookmarks)
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        $bookmarks[] = $product_id;
        
        
        if ($user_id > 0) {
            
            $check_query = $db_link->prepare("SELECT id FROM users_options WHERE user_id = ? AND data_key = 'bookmarks'");
            $check_query->execute([$user_id]);
            
            if ($check_query->fetchColumn()) {
                
                $update_query = $db_link->prepare("UPDATE users_options SET data_value = ? WHERE user_id = ? AND data_key = 'bookmarks'");
                $update_query->execute([json_encode($bookmarks), $user_id]);
            } else {
                
                $insert_query = $db_link->prepare("INSERT INTO users_options (user_id, session_id, data_key, data_value) VALUES (?, 0, 'bookmarks', ?)");
                $insert_query->execute([$user_id, json_encode($bookmarks)]);
            }
        } else {
            
            $check_query = $db_link->prepare("SELECT id FROM users_options WHERE session_id = ? AND data_key = 'bookmarks'");
            $check_query->execute([$session_id]);
            
            if ($check_query->fetchColumn()) {
                
                $update_query = $db_link->prepare("UPDATE users_options SET data_value = ? WHERE session_id = ? AND data_key = 'bookmarks'");
                $update_query->execute([json_encode($bookmarks), $session_id]);
            } else {
                
                $insert_query = $db_link->prepare("INSERT INTO users_options (user_id, session_id, data_key, data_value) VALUES (0, ?, 'bookmarks', ?)");
                $insert_query->execute([$session_id, json_encode($bookmarks)]);
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Товар добавлен в закладки',
            'product_id' => $product_id,
            'total_bookmarks' => count($bookmarks),
            'bookmarks' => $bookmarks
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Внутренняя ошибка сервера',
            'debug' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'remove_bookmark') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        $session_token = null;
        $product_id = null;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        } elseif (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        }
        
        if (isset($_POST['product_id'])) {
            $product_id = $_POST['product_id'];
        } elseif (isset($json_data['product_id'])) {
            $product_id = $json_data['product_id'];
        } elseif (isset($_GET['product_id'])) {
            $product_id = $_GET['product_id'];
        }
        
        
        if (empty($product_id)) {
            echo json_encode([
                'success' => false,
                'error' => 'Не указан ID товара'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }

        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $user_session = null;
        if ($session_token) {
            
            $stmt = $db_link->prepare("SELECT * FROM sessions WHERE session = ?");
            $stmt->execute([$session_token]);
            $user_session = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user_session) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Неверный токен сессии'
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }
        } else {
            
            $user_session = DP_User::getUserSession();
            if (!$user_session) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Не найдена сессия пользователя'
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }
        }
        
        
        $user_id = $user_session['user_id'] ?? 0;
        $session_id = ($user_id > 0) ? 0 : $user_session['id'];
        
        
        $bookmarks = [];
        if ($user_id > 0) {
            $bookmarks_query = $db_link->prepare("SELECT data_value FROM users_options WHERE user_id = ? AND data_key = 'bookmarks'");
            $bookmarks_query->execute([$user_id]);
        } else {
            $bookmarks_query = $db_link->prepare("SELECT data_value FROM users_options WHERE session_id = ? AND data_key = 'bookmarks'");
            $bookmarks_query->execute([$session_id]);
        }
        
        $bookmarks_data = $bookmarks_query->fetchColumn();
        if ($bookmarks_data) {
            $bookmarks = json_decode($bookmarks_data, true);
            if (!is_array($bookmarks)) {
                $bookmarks = [];
            }
        }
        
        
        $key = array_search($product_id, $bookmarks);
        if ($key === false) {
            echo json_encode([
                'success' => false,
                'error' => 'Товар не найден в закладках',
                'product_id' => $product_id,
                'total_bookmarks' => count($bookmarks)
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        
        
        array_splice($bookmarks, $key, 1);
        
        
        if ($user_id > 0) {
            $update_query = $db_link->prepare("UPDATE users_options SET data_value = ? WHERE user_id = ? AND data_key = 'bookmarks'");
            $update_query->execute([json_encode($bookmarks), $user_id]);
        } else {
            $update_query = $db_link->prepare("UPDATE users_options SET data_value = ? WHERE session_id = ? AND data_key = 'bookmarks'");
            $update_query->execute([json_encode($bookmarks), $session_id]);
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Товар удален из закладок',
            'product_id' => $product_id,
            'total_bookmarks' => count($bookmarks),
            'bookmarks' => $bookmarks
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Внутренняя ошибка сервера',
            'debug' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'get_bookmarks') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        
        if (!isset($db_link)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
            $DP_Config = new DP_Config();
            $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
            $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db_link->query("SET NAMES utf8;");
        }
        
        
        $session_token = null;
        $with_details = false;
        
        
        $json_data = null;
        $input = file_get_contents('php://input');
        if (!empty($input)) {
            $json_data = json_decode($input, true);
        }
        
        
        if (isset($_POST['session_token'])) {
            $session_token = $_POST['session_token'];
        } elseif (isset($json_data['session_token'])) {
            $session_token = $json_data['session_token'];
        } elseif (isset($_GET['session_token'])) {
            $session_token = $_GET['session_token'];
        }
        
        if (isset($_POST['with_details'])) {
            $with_details = (bool)$_POST['with_details'];
        } elseif (isset($json_data['with_details'])) {
            $with_details = (bool)$json_data['with_details'];
        } elseif (isset($_GET['with_details'])) {
            $with_details = (bool)$_GET['with_details'];
        }
        
        
        require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
        
        
        $user_session = null;
        if ($session_token) {
            
            $stmt = $db_link->prepare("SELECT * FROM sessions WHERE session = ?");
            $stmt->execute([$session_token]);
            $user_session = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user_session) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Неверный токен сессии'
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }
        } else {
            
            $user_session = DP_User::getUserSession();
            if (!$user_session) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Не найдена сессия пользователя'
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }
        }
        
        
        $user_id = $user_session['user_id'] ?? 0;
        $session_id = ($user_id > 0) ? 0 : $user_session['id'];
        
        
        $bookmarks = [];
        if ($user_id > 0) {
            $bookmarks_query = $db_link->prepare("SELECT data_value FROM users_options WHERE user_id = ? AND data_key = 'bookmarks'");
            $bookmarks_query->execute([$user_id]);
        } else {
            $bookmarks_query = $db_link->prepare("SELECT data_value FROM users_options WHERE session_id = ? AND data_key = 'bookmarks'");
            $bookmarks_query->execute([$session_id]);
        }
        
        $bookmarks_data = $bookmarks_query->fetchColumn();
        if ($bookmarks_data) {
            $bookmarks = json_decode($bookmarks_data, true);
            if (!is_array($bookmarks)) {
                $bookmarks = [];
            }
        }
        
        $result = [
            'success' => true,
            'total_bookmarks' => count($bookmarks),
            'bookmarks' => $bookmarks
        ];
        
        
        if ($with_details && !empty($bookmarks)) {
            require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
            $userProfile = DP_User::getUserProfile();
            $group_id = $userProfile["groups"][0] ?? 1; 
            
            
            $stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
            $stmt->bindValue(':iso_code', $DP_Config->shop_currency);
            $stmt->execute();
            $currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
            $currency_sign = $currency_record["sign"] ?? 'руб.';
            
            
            if($DP_Config->currency_show_mode == "no") {
                $currency_indicator = "";
            } else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after") {
                $currency_indicator = $currency_sign;
            } else {
                $currency_indicator = $currency_record["caption_short"] ?? 'руб.';
            }
            
            $products_details = [];
            // Фильтруем только числовые ID для SQL запроса (пропускаем строковые UCats ID)
            $numeric_bookmarks = array_filter($bookmarks, function($id) {
                return is_numeric($id) && intval($id) > 0;
            });
            $bookmarks_str = implode(',', array_map('intval', $numeric_bookmarks));
            
            $catalog_products = [];
            // Выполняем SQL запрос только если есть числовые ID
            if (!empty($numeric_bookmarks) && !empty($bookmarks_str)) {
                $query = "
                    SELECT DISTINCT
                        p.id,
                        p.caption as name,
                        p.alias,
                        p.category_id,
                        (SELECT content FROM shop_products_text WHERE product_id = p.id LIMIT 1) as description,
                        (SELECT file_name FROM shop_products_images WHERE product_id = p.id LIMIT 1) as image_filename,
                        sd.price,
                        sd.price_crossed_out,
                        sd.exist,
                        sd.time_to_exe,
                        (SELECT value FROM shop_properties_values_text 
                         WHERE product_id = p.id 
                         AND property_id = (SELECT id FROM shop_categories_properties_map 
                                           WHERE category_id = p.category_id 
                                           AND value = 'Артикул' 
                                           AND property_type_id = 3 LIMIT 1) LIMIT 1) as article,
                        (SELECT value FROM shop_line_lists_items 
                         WHERE id = (SELECT value FROM shop_properties_values_list 
                                    WHERE product_id = p.id 
                                    AND property_id = (SELECT id FROM shop_categories_properties_map 
                                                      WHERE category_id = p.category_id 
                                                      AND value = 'Производитель' 
                                                      AND property_type_id = 5 LIMIT 1) LIMIT 1) LIMIT 1) as manufacturer,
                        'catalog' as product_type
                    FROM shop_catalogue_products p
                    LEFT JOIN shop_storages_data sd ON p.id = sd.product_id
                    WHERE p.id IN ($bookmarks_str) AND p.published_flag = 1
                    ORDER BY FIELD(p.id, $bookmarks_str)
                ";
                
                $stmt = $db_link->prepare($query);
                $stmt->execute();
                $catalog_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            

            
            foreach ($catalog_products as $product) {
                
                $image_src = '/content/files/images/no_image.png';
                if (!empty($product['image_filename'])) {
                    $image_path = '/content/files/images/products_images/' . $product['image_filename'];
                    if (file_exists($_SERVER["DOCUMENT_ROOT"] . $image_path)) {
                        $image_src = $image_path;
                    }
                }
                
                
                $price = (float)($product['price'] ?: 0);
                $price_crossed_out = (float)($product['price_crossed_out'] ?: 0);
                $exist = (int)($product['exist'] ?: 0);
                $time_to_exe = (int)($product['time_to_exe'] ?: 0);
                
                
                $price_formatted = '';
                if ($price > 0) {
                    if($DP_Config->currency_show_mode == "sign_before") {
                        $price_formatted = $currency_indicator . ' ' . number_format($price, 0, '.', ' ');
                    } else if($DP_Config->currency_show_mode == "sign_after") {
                        $price_formatted = number_format($price, 0, '.', ' ') . ' ' . $currency_indicator;
                    } else if($DP_Config->currency_show_mode == "no") {
                        $price_formatted = number_format($price, 0, '.', ' ');
                    } else {
                        $price_formatted = number_format($price, 0, '.', ' ') . ' ' . $currency_indicator;
                    }
                } else {
                    $price_formatted = 'Цена по запросу';
                }
                
                $products_details[] = [
                    'id' => (int)$product['id'],
                    'name' => $product['name'],
                    'description' => $product['description'] ?: '',
                    'article' => $product['article'] ?: '',
                    'manufacturer' => $product['manufacturer'] ?: '',
                    'price' => $price,
                    'price_formatted' => $price_formatted,
                    'price_crossed_out' => $price_crossed_out,
                    'exist' => $exist,
                    'time_to_exe' => $time_to_exe,
                    'category_id' => (int)$product['category_id'],
                    'image_src' => $image_src,
                    'product_type' => $product['product_type']
                ];
            }
            
            $result['products_details'] = $products_details;
        }
        
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Внутренняя ошибка сервера',
            'debug' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit();
}




header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'message' => 'CMS Catalog API',
    'available_endpoints' => [
        'get_catalog' => [
            'url' => '?action=get_catalog&max_depth=3',
            'method' => 'GET',
            'description' => 'Получить категории каталога с подкатегориями',
            'parameters' => [
                'max_depth' => 'Максимальная глубина вложенности (по умолчанию: 3, максимум: 5)'
            ]
        ],
        'get_category' => [
            'url' => '?action=get_category&id=CATEGORY_ID',
            'method' => 'GET',
            'description' => 'Получить категорию по ID с подкатегориями'
        ],
        'get_catalog_tree' => [
            'url' => '?action=get_catalog_tree',
            'method' => 'GET',
            'description' => 'Получить полное дерево каталога'
        ],
        'get_discount_products' => [
            'url' => '?action=get_discount_products&page=1&limit=4',
            'method' => 'GET',
            'description' => 'Получить товары со скидками с пагинацией',
            'parameters' => [
                'page' => 'Номер страницы (по умолчанию: 1)',
                'limit' => 'Количество товаров на странице (по умолчанию: 4, максимум: 100)'
            ]
        ],
        'get_product' => [
            'url' => '?action=get_product&id=PRODUCT_ID',
            'method' => 'GET',
            'description' => 'Получить полную карточку товара со всеми данными',
            'parameters' => [
                'id' => 'ID товара (обязательно)'
            ],
            'response' => [
                'product' => [
                    'id' => 'ID товара',
                    'name' => 'Название товара',
                    'alias' => 'Алиас товара',
                    'url' => 'URL товара',
                    'description' => 'Текстовое описание',
                    'article' => 'Артикул',
                    'manufacturer' => 'Производитель',
                    'category' => 'Информация о категории',
                    'meta' => 'META-теги для SEO',
                    'images' => 'Массив изображений',
                    'properties' => 'Массив свойств товара',
                    'stickers' => 'Массив стикеров',
                    'price_offers' => 'Массив ценовых предложений',
                    'related_products' => 'Сопутствующие товары',
                    'reviews' => 'Статистика отзывов'
                ]
            ]
        ],
        'get_products' => [
            'url' => '?action=get_products&page=1&limit=20',
            'method' => 'GET',
            'description' => 'Получить список товаров с фильтрацией, поиском и пагинацией',
            'parameters' => [
                'page' => 'Номер страницы (по умолчанию: 1)',
                'limit' => 'Количество товаров на странице (по умолчанию: 20, максимум: 100)',
                'category_id' => 'ID категории для фильтрации',
                'search' => 'Поисковая строка (минимум 3 символа)',
                'manufacturer' => 'Фильтр по производителю',
                'article' => 'Фильтр по артикулу',
                'min_price' => 'Минимальная цена',
                'max_price' => 'Максимальная цена',
                'in_stock' => 'Только товары в наличии (true/false)',
                'sort' => 'Сортировка: price_asc, price_desc, name_asc, name_desc, random'
            ],
            'response' => [
                'data' => 'Массив товаров',
                'pagination' => 'Информация о пагинации',
                'filters' => 'Примененные фильтры'
            ],
            'examples' => [
                'Все товары' => '?action=get_products',
                'Поиск' => '?action=get_products&search=масло&sort=price_asc',
                'По категории' => '?action=get_products&category_id=5&page=2',
                'В наличии' => '?action=get_products&in_stock=true&limit=50',
                'Ценовой диапазон' => '?action=get_products&min_price=100&max_price=1000'
            ]
        ],
        'get_ucats_catalog' => [
            'url' => '?action=get_ucats_catalog',
            'method' => 'GET',
            'description' => 'Получить каталоги Ucats (шины, диски, аксессуары, масла, аккумуляторы, ТО и т.д.)',
            'parameters' => [],
            'response' => [
                'success' => 'Статус успеха',
                'data' => 'Массив каталогов Ucats в том же формате что и get_catalog',
                'total' => 'Общее количество каталогов'
            ],
            'catalog_types' => [
                'shiny' => 'Шины',
                'disky' => 'Диски',
                'oil' => 'Масла и жидкости',
                'to' => 'Техническое обслуживание (ТО) - марки автомобилей',
                'bolty_gayki_prostavki' => 'Болты, гайки, проставки',
                'akb' => 'Аккумуляторы',
                'kolpaki' => 'Колпаки',
                'accessories' => 'Аксессуары'
            ],
            'to_catalog_structure' => [
                'level_1' => 'Марки автомобилей (отображаются в get_ucats_catalog)',
                'level_2' => 'Модели марки (используйте get_to_models_by_mark)',
                'level_3' => 'Комплектации модели (используйте get_to_model_types_by_model)',
                'level_4' => 'Товары ТО (используйте get_to_products или get_ucats_products с catalog_type=to)'
            ],
            'note' => 'Формат ответа аналогичен get_catalog, но содержит каталоги автотоваров Ucats. Для каталога ТО реализована иерархическая навигация с 4 уровнями.'
        ],
        'get_ucats_products' => [
            'url' => '?action=get_ucats_products&catalog_type=shiny&group=shiny_letnie&page=1&limit=20',
            'method' => 'GET',
            'description' => 'Получить товары UCats по выбранной категории с пагинацией и фильтрацией',
            'parameters' => [
                'catalog_type' => 'Тип каталога UCats (обязательно): shiny, disky, oil, to, bolty_gayki_prostavki, akb, kolpaki, accessories',
                'group' => 'Группа товаров внутри каталога (опционально, зависит от catalog_type)',
                'page' => 'Номер страницы (по умолчанию: 1)',
                'limit' => 'Количество товаров на странице (по умолчанию: 20, максимум: 100)',
                'search' => 'Поисковая строка для фильтрации товаров',
                'manufacturer' => 'Фильтр по производителю',
                'article' => 'Фильтр по артикулу',
                'to_mark_id' => 'ID марки для каталога ТО (обязательно при catalog_type=to)',
                'to_model_id' => 'ID модели для каталога ТО (обязательно при catalog_type=to)',
                'to_type_id' => 'ID комплектации для каталога ТО (обязательно при catalog_type=to)'
            ],
            'response' => [
                'success' => 'Статус успеха',
                'data' => 'Массив товаров UCats в том же формате что и get_products',
                'pagination' => 'Информация о пагинации',
                'filters' => 'Примененные фильтры'
            ],
            'examples' => [
                'Летние шины' => '?action=get_ucats_products&catalog_type=shiny&group=shiny_letnie&page=1&limit=10',
                'Литые диски' => '?action=get_ucats_products&catalog_type=disky&group=disky_litye&page=1&limit=20',
                'Поиск масла' => '?action=get_ucats_products&catalog_type=oil&search=castrol&limit=5',
                'Болты с фильтром' => '?action=get_ucats_products&catalog_type=bolty_gayki_prostavki&group=bolty&manufacturer=febi',
                'Товары ТО для комплектации' => '?action=get_ucats_products&catalog_type=to&to_mark_id=1&to_model_id=123&to_type_id=456',
                'Поиск масла ТО' => '?action=get_ucats_products&catalog_type=to&to_mark_id=1&to_model_id=123&to_type_id=456&search=масло',
                'Фильтр ТО по производителю' => '?action=get_ucats_products&catalog_type=to&to_mark_id=1&to_model_id=123&to_type_id=456&manufacturer=Bosch'
            ],
            'note' => 'Формат ответа полностью аналогичен get_products, но содержит товары из внешних каталогов UCats'
        ],
        'get_ucats_product' => [
            'url' => '?action=get_ucats_product&id=ucats_shiny_shiny_letnie_0&catalog_type=shiny&group=shiny_letnie',
            'method' => 'GET',
            'description' => 'Получить полную карточку товара UCats со всеми данными',
            'parameters' => [
                'id' => 'ID товара UCats (обязательно, формат: ucats_catalog_type_[group_]index)',
                'catalog_type' => 'Тип каталога UCats (обязательно): shiny, disky, oil, to, bolty_gayki_prostavki, akb, kolpaki, accessories',
                'group' => 'Группа товаров внутри каталога (опционально для некоторых каталогов)'
            ],
            'response' => [
                'success' => 'Статус успеха',
                'product' => [
                    'id' => 'ID товара UCats',
                    'name' => 'Название товара',
                    'alias' => 'Алиас товара',
                    'url' => 'URL товара UCats',
                    'description' => 'Описание товара',
                    'article' => 'Артикул',
                    'manufacturer' => 'Производитель',
                    'category' => 'Информация о категории UCats',
                    'meta' => 'META-теги для SEO',
                                         'images' => 'Массив изображений товара UCats',
                     'properties' => 'Массив технических характеристик товара UCats',
                     'price_offers' => 'Ценовые предложения',
                     'related_products' => 'Связанные товары UCats из той же группы (до 10 штук)',
                     'source' => 'ucats (источник данных)',
                     'ucats_data' => 'Дополнительные данные UCats'
                ]
            ],
            'examples' => [
                'Шина летняя' => '?action=get_ucats_product&id=ucats_shiny_shiny_letnie_0&catalog_type=shiny&group=shiny_letnie',
                'Диск литой' => '?action=get_ucats_product&id=ucats_disky_disky_litye_5&catalog_type=disky&group=disky_litye',
                'Масло моторное' => '?action=get_ucats_product&id=ucats_oil_oil_0_12&catalog_type=oil&group=oil_0',
                'Аккумулятор' => '?action=get_ucats_product&id=ucats_akb_3&catalog_type=akb',
                'Товар ТО' => '?action=get_ucats_product&id=ucats_to_1_123_456_0&catalog_type=to'
            ],
            'note' => 'Формат ответа полностью аналогичен get_product, но содержит данные товара из внешних каталогов UCats с дополнительными полями ucats_data'
        ],
        'get_ucats_product_by_article' => [
            'url' => '?action=get_ucats_product_by_article&article=1704582&manufacturer=FORD',
            'method' => 'GET',
            'description' => 'Получить товар UCats по артикулу (аналогично get_ucats_product, но поиск по артикулу)',
            'parameters' => [
                'article' => 'Артикул товара для поиска (обязательно, минимум 2 символа)',
                'manufacturer' => 'Производитель товара (опционально, улучшает точность поиска)',
                'catalog_type' => 'Тип каталога UCats для ограничения поиска (опционально): shiny, disky, oil, bolty_gayki_prostavki, akb, kolpaki, accessories'
            ],
            'search_logic' => [
                'search_method' => 'Получает все товары UCats через get_products.php и фильтрует по артикулу/производителю',
                'catalog_priority' => 'Если catalog_type не указан, ищет во ВСЕХ каталогах UCats в указанном порядке',
                'result_selection' => 'Возвращает ПЕРВЫЙ найденный товар, прерывая поиск',
                'api_compatibility' => 'Возвращает данные в том же формате что и get_ucats_product'
            ],
            'response' => [
                'success' => 'Статус успеха',
                'product' => 'Полные данные товара в формате get_ucats_product',
                'search_params' => [
                    'article' => 'Параметр поиска - артикул',
                    'manufacturer' => 'Параметр поиска - производитель',
                    'catalog_type' => 'Ограничение каталога (если указано)',
                    'found_in_catalog' => 'Каталог, в котором найден товар'
                ]
            ],
            'examples' => [
                'Поиск колпаков Ford' => '?action=get_ucats_product_by_article&article=1704582&manufacturer=FORD',
                'Поиск только в конкретном каталоге' => '?action=get_ucats_product_by_article&article=195/65R15&catalog_type=shiny',
                'Поиск по артикулу без производителя' => '?action=get_ucats_product_by_article&article=5W-30',
                'Отладочный режим' => '?action=get_ucats_product_by_article&article=1704582&manufacturer=FORD&debug=1'
            ],
            'use_cases' => [
                '🎯 Получение карточки товара по известному артикулу',
                '🔍 Альтернатива get_ucats_product когда нет ID товара',
                '⚡ Быстрый поиск без необходимости использовать search_ucats_products',
                '🎪 Совместимость с существующими системами работающими с артикулами'
            ],
            'differences_from_search' => [
                'search_ucats_products' => 'Возвращает СПИСОК товаров с пагинацией',
                'get_ucats_product_by_article' => 'Возвращает ОДИН товар в формате карточки',
                'related_products' => 'get_ucats_product_by_article включает связанные товары',
                'performance' => 'get_ucats_product_by_article останавливается на первом найденном товаре'
            ],
            'note' => 'Работает аналогично get_ucats_product, но вместо поиска по ID использует поиск по артикулу через UCats search API. Возвращает полную карточку первого найденного товара со связанными товарами.'
        ],
        'search_ucats_products' => [
            'url' => '?action=search_ucats_products&article=1704582&manufacturer=FORD&page=1&limit=20&include_local=true',
            'method' => 'GET',
            'description' => 'Поиск товаров по артикулю и/или производителю во всех каталогах UCats и локальной базе данных',
            'parameters' => [
                'article' => 'Артикул товара для поиска (минимум 2 символа)',
                'manufacturer' => 'Производитель товара для поиска (минимум 2 символа)',
                'page' => 'Номер страницы (по умолчанию: 1)',
                'limit' => 'Количество товаров на странице (по умолчанию: 20, максимум: 100)',
                'include_local' => 'Включать поиск в локальной базе данных (по умолчанию: true)'
            ],
            'search_logic' => [
                'required_fields' => 'Необходимо указать артикул ИЛИ производителя (можно оба)',
                'search_scope' => 'Поиск выполняется во ВСЕХ каталогах UCats И локальной базе данных',
                'catalogs_searched' => 'akb, disky, shiny, kolpaki, bolty_gayki_prostavki, oil, accessories + local_database',
                'local_sources' => 'Прайс-листы (shop_docpart_prices_data), каталог товаров системы',
                'response_format' => 'Объединенный список товаров из всех источников с пагинацией'
            ],
            'response' => [
                'success' => 'Статус успеха',
                'data' => 'Массив найденных товаров в формате get_products',
                'pagination' => 'Информация о пагинации общего списка результатов',
                'filters' => 'Параметры поиска',
                'search_results_by_catalog' => 'Детализация результатов по каталогам',
                'catalogs_searched' => 'Список всех каталогов, в которых выполнялся поиск',
                'catalogs_with_results' => 'Список каталогов, в которых найдены товары'
            ],
            'examples' => [
                'Поиск FORD в локальной БД' => '?action=search_ucats_products&article=1704582&manufacturer=FORD',
                'Поиск по артикулу во всех источниках' => '?action=search_ucats_products&article=225/65R17',
                'Поиск по производителю' => '?action=search_ucats_products&manufacturer=BOSCH',
                'Только UCats, без локальной БД' => '?action=search_ucats_products&article=castrol&include_local=false',
                'С пагинацией' => '?action=search_ucats_products&article=5W-30&page=2&limit=10',
                'Поиск аккумуляторов' => '?action=search_ucats_products&manufacturer=VARTA&include_local=true'
            ],
            'response_structure' => [
                'each_product' => [
                    'id' => 'Уникальный ID товара (формат: ucats_catalog_type_[group_]real_id)',
                    'article' => 'Артикул товара',
                    'manufacturer' => 'Производитель товара',
                    'name' => 'Название товара',
                    'catalog_type' => 'Тип каталога (shiny, disky, oil и т.д.)',
                    'catalog_name' => 'Человекочитаемое название каталога',
                    'group' => 'Группа товара внутри каталога (если есть)',
                    'url' => 'URL страницы товара',
                    'images' => 'Массив изображений товара',
                    'category' => 'Информация о категории',
                    'source' => 'ucats (источник данных)'
                ],
                'search_results_by_catalog' => [
                    'catalog_type' => [
                        'catalog_name' => 'Название каталога',
                        'products_count' => 'Количество найденных товаров',
                        'products' => 'Массив товаров из этого каталога'
                    ]
                ]
            ],
            'performance_notes' => [
                '⚡ Параллельный поиск во всех каталогах для максимальной скорости',
                '🛡️ Защита от таймаутов - игнорируются недоступные каталоги',
                '📊 Детализация результатов по каталогам для аналитики',
                '🔍 Интеллектуальное формирование ID товаров с учетом групп'
            ],
            'note' => 'Этот эндпоинт объединяет поиск по всем каталогах UCats И локальной базе данных, возвращая результаты в едином формате с детализацией по источникам'
        ],
        'create_guest_session' => [
             'url' => '?action=create_guest_session',
             'method' => 'POST',
             'description' => 'Создать сессию для неавторизованного пользователя',
             'parameters' => [
                 'client_info' => 'Информация о клиенте (опционально): может быть объектом {user_agent, screen_resolution, language} или строкой'
             ],
             'examples' => [
                 'JSON объект' => 'POST {"client_info": {"user_agent": "...", "screen_resolution": "1440x1808", "language": "ru"}}',
                 'JSON строка' => 'POST {"client_info": "{\\"user_agent\\":\\"...\\"}"}',
                 'Form data' => 'POST client_info={"user_agent":"..."}'
             ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'session_token' => 'Токен сессии для использования в других запросах',
                'session_id' => 'ID сессии в базе данных',
                'expires' => 'Время истечения сессии (Unix timestamp)',
                'user_id' => '0 (для неавторизованных пользователей)'
            ],
            'note' => 'Этот эндпоинт создает новую сессию для неавторизованного пользователя. Токен сессии нужно сохранить на фронтенде и передавать в других запросах.'
        ],
        'add_to_cart' => [
            'url' => '?action=add_to_cart',
            'method' => 'POST',
            'description' => 'Универсальное добавление товаров в корзину с поддержкой разных типов товаров',
            'parameters' => [
                'product_type' => 'Тип товара (обязательно). Поддерживаемые значения: "ucats", "catalog", "docpart"',
                'session_token' => 'Токен сессии пользователя (обязательно для неавторизованных пользователей)',
                'user_id' => 'ID пользователя (опционально, по умолчанию определяется из cookies)',
                '+ поля product' => 'Дополнительные поля зависят от product_type (см. ниже)'
            ],
            'product_types' => [
                'ucats' => [
                    'description' => 'Товары из внешних каталогов UCats (шины, диски, масла, аккумуляторы и т.д.)',
                    'database_product_type' => 2,
                    'required_fields' => [
                        'product_type' => '"ucats"',
                        'article' => 'Артикул товара (строка)',
                        'manufacturer' => 'Производитель товара (строка)',
                        'name' => 'Название товара (строка)'
                    ],
                    'optional_fields' => [
                        'count_need' => 'Количество товара (число, по умолчанию 1)',
                        'update_if_exists' => 'Обновлять количество если товар уже есть (bool, по умолчанию false)',
                        'update_mode' => 'Режим обновления: "add" или "replace" (строка, по умолчанию "add")'
                    ],
                    'price_source' => 'Автоматически через API search_article_prices',
                    'examples' => [
                        'Колпаки Ford' => '{"product_type":"ucats","article":"1704582","manufacturer":"FORD","name":"КОМП.КОЛП.КОЛ.","count_need":2}',
                        'Шина летняя' => '{"product_type":"ucats","article":"225/65R17","manufacturer":"MICHELIN","name":"ENERGY SAVER","count_need":4}',
                        'Аккумулятор' => '{"product_type":"ucats","article":"6СТ-60","manufacturer":"VARTA","name":"Blue Dynamic","count_need":1}'
                    ]
                ],
                'catalog' => [
                    'description' => 'Товары из основного каталога магазина',
                    'database_product_type' => 1,
                    'required_fields' => [
                        'product_type' => '"catalog"',
                        'product_id' => 'ID товара в каталоге (число)',
                        'count_need' => 'Количество товара (число)'
                    ],
                    'optional_fields' => [
                        'update_if_exists' => 'Обновлять количество если товар уже есть (bool)',
                        'update_mode' => 'Режим обновления: "add" или "replace" (строка)'
                    ],
                    'price_source' => 'Из базы данных каталога',
                    'note' => 'Пока не реализовано - будет добавлено в будущих версиях'
                ],
                'docpart' => [
                    'description' => 'Товары из системы DocPart (запчасти от поставщиков)',
                    'database_product_type' => 2,
                    'required_fields' => [
                        'product_type' => '"docpart"',
                        'article' => 'Артикул товара (строка)',
                        'manufacturer' => 'Производитель товара (строка)',
                        'name' => 'Название товара (строка)',
                        'price' => 'Цена товара (число)',
                        'exist' => 'Количество в наличии (число)',
                        'time_to_exe' => 'Срок поставки в днях (число)',
                        'storage_id' => 'ID склада поставщика (число)',
                        'office_id' => 'ID офиса поставщика (число)'
                    ],
                    'optional_fields' => [
                        'count_need' => 'Количество товара (число, по умолчанию 1)',
                        'update_if_exists' => 'Обновлять количество если товар уже есть (bool)',
                        'update_mode' => 'Режим обновления: "add" или "replace" (строка)',
                        'probability' => 'Вероятность поставки в % (число)',
                        'time_to_exe_guaranteed' => 'Гарантированный срок поставки (число)'
                    ],
                    'price_source' => 'Передается в запросе (должна быть актуальной)',
                    'note' => 'Пока не реализовано - будет добавлено в будущих версиях'
                ]
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'action' => 'Тип операции: "added" - новый товар, "updated" - обновлено количество',
                'message' => 'Сообщение о результате операции',
                'product' => 'Информация о добавленном/обновленном товаре с актуальными данными',
                'previous_count' => 'Предыдущее количество (только при action="updated")'
            ],
            'update_quantity_logic' => [
                'default_behavior' => 'По умолчанию дубликаты блокируются (возвращается ошибка)',
                'with_update_if_exists' => 'При update_if_exists=true разрешается изменение количества',
                'add_mode' => 'update_mode="add" - новое количество добавляется к существующему',
                'replace_mode' => 'update_mode="replace" - существующее количество заменяется новым',
                'example_add' => 'Было 2, добавляем 3 → стало 5',
                'example_replace' => 'Было 2, заменяем на 10 → стало 10'
            ],
            'examples' => [
                'UCats новый товар' => 'POST {"product_type":"ucats","article":"1704582","manufacturer":"FORD","name":"КОМП.КОЛП.КОЛ.","count_need":2}',
                'UCats увеличить количество' => 'POST {"product_type":"ucats","article":"1704582","manufacturer":"FORD","name":"КОМП.КОЛП.КОЛ.","count_need":4,"update_if_exists":true,"update_mode":"add"}',
                'UCats заменить количество' => 'POST {"product_type":"ucats","article":"1704582","manufacturer":"FORD","name":"КОМП.КОЛП.КОЛ.","count_need":5,"update_if_exists":true,"update_mode":"replace"}',
                'С токеном сессии' => 'POST {"product_type":"ucats","article":"225/65R17","manufacturer":"MICHELIN","name":"ENERGY SAVER","count_need":4,"session_token":"abc123def456"}'
            ],
            'security_notes' => [
                '🔒 UCats товары: Цена и складские данные автоматически получаются через API поиска цен',
                '🔒 Catalog товары: Цена берется из базы данных каталога',
                '🔒 DocPart товары: Цена должна быть актуальной на момент запроса',
                '🔒 Невозможно подделать цену для UCats товаров'
            ],
            'implementation_status' => [
                'ucats' => '✅ Полностью реализовано и протестировано',
                'catalog' => '✅ Полностью реализовано и протестировано',
                'docpart' => '⏳ Планируется к реализации'
            ]
        ],

        'get_cart_info' => [
            'url' => '?action=get_cart_info',
            'method' => 'POST',
            'description' => 'Получить полную информацию о корзине пользователя с детализацией товаров',
            'parameters' => [
                'session_token' => 'Токен сессии (обязательно для неавторизованных пользователей)',
                'user_id' => 'ID пользователя (опционально, по умолчанию из cookies)'
            ],
            'data_formats' => [
                'JSON body' => 'POST {"session_token": "abc123..."}',
                'Form data' => 'POST session_token=abc123...'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'cart_total_items' => 'Общее количество товаров в корзине (число)',
                'cart_total_sum' => 'Общая сумма корзины (число)',
                'cart_total_sum_formatted' => 'Отформатированная общая сумма',
                'items' => 'Массив товаров в корзине',
                'items_count' => 'Количество уникальных товаров',
                'user_id' => 'ID пользователя',
                'session_info' => 'Информация о сессии',
                'summary' => 'Сводная информация по типам товаров'
            ],
            'item_structure' => [
                'cart_id' => 'ID записи в корзине (число)',
                'product_type' => 'Тип товара в базе (1=catalog, 2=docpart)',
                'product_id' => 'ID товара в каталоге',
                'name' => 'Название товара',
                'manufacturer' => 'Производитель',
                'article' => 'Артикул товара',
                'price' => 'Цена за единицу (число)',
                'price_formatted' => 'Отформатированная цена за единицу',
                'count' => 'Количество в корзине',
                'total_price' => 'Общая стоимость позиции (число)',
                'total_price_formatted' => 'Отформатированная общая стоимость',
                'exist' => 'Количество в наличии на складе',
                'time_to_exe' => 'Срок поставки в днях',
                'added_time' => 'Время добавления (Unix timestamp)',
                'added_time_formatted' => 'Отформатированное время добавления',
                'source' => 'Источник товара: "ucats", "docpart", "catalog"'
            ],
            'ucats_items_additional' => [
                'ucats_data' => 'Полные данные товара UCats',
                'original_product_type' => 'Оригинальный тип товара ("ucats")',
                'original_article' => 'Оригинальный артикул как был введен',
                'original_manufacturer' => 'Оригинальный производитель как был введен',
                'original_name' => 'Оригинальное название как было введено'
            ],
            'summary_structure' => [
                'total_items' => 'Общее количество товаров',
                'unique_items' => 'Количество уникальных позиций',
                'total_sum' => 'Общая сумма (число)',
                'total_sum_formatted' => 'Отформатированная общая сумма',
                'ucats_items' => 'Количество товаров UCats',
                'docpart_items' => 'Количество товаров DocPart',
                'catalog_items' => 'Количество товаров из каталога'
            ],
            'examples' => [
                'Авторизованный пользователь' => 'POST {"user_id": 123}',
                'Неавторизованный пользователь' => 'POST {"session_token": "abc123def456789"}',
                'Form data' => 'POST session_token=abc123def456789'
            ],
            'notes' => [
                'Автоматически определяет UCats товары по метаданным',
                'Форматирует цены с учетом валюты магазина',
                'Предоставляет сводную статистику по типам товаров',
                'Поддерживает авторизованных и неавторизованных пользователей'
            ]
        ],
        'search_article_prices' => [
            'url' => '?action=search_article_prices&article=1704582&manufacturer=ford',
            'method' => 'GET',
            'description' => 'Поиск цен по артикулу товара на складах подрядчиков с указанием лучшей цены',
            'parameters' => [
                'article' => 'Артикул товара (обязательно) - может содержать буквы, цифры и специальные символы',
                'manufacturer' => 'Производитель товара (опционально) - для более точного поиска'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'article' => 'Исходный артикул как был передан',
                'cleaned_article' => 'Очищенный артикул (только буквы и цифры)',
                'manufacturer' => 'Указанный производитель',
                'total_offers' => 'Общее количество найденных предложений',
                'best_price' => 'Лучшее предложение (минимальная цена среди товаров в наличии) или null',
                'price_offers' => 'Массив всех найденных предложений с ценами и складами'
            ],
            'best_price_object' => [
                'price' => 'Цена товара (число)',
                'price_formatted' => 'Отформатированная цена с валютой',
                'storage_name' => 'Название склада',
                'exist' => 'Количество в наличии',
                'time_to_exe' => 'Срок поставки в днях',
                'manufacturer' => 'Производитель',
                'name' => 'Название товара'
            ],
            'price_offer_object' => [
                'storage_id' => 'ID склада',
                'storage_name' => 'Название склада',
                'article' => 'Артикул товара',
                'manufacturer' => 'Производитель',
                'name' => 'Название товара',
                'price' => 'Цена товара (число)',
                'price_formatted' => 'Отформатированная цена с валютой',
                'exist' => 'Количество в наличии',
                'time_to_exe' => 'Срок поставки в днях',
                'storage' => 'Дополнительная информация о складе',
                'probability' => 'Вероятность поставки (%)',
                'min_order' => 'Минимальное количество для заказа'
            ],
            'examples' => [
                'Поиск по артикулу' => '?action=search_article_prices&article=1704582',
                'Поиск с производителем' => '?action=search_article_prices&article=1704582&manufacturer=ford'
            ],
            'note' => 'Endpoint выполняет поиск на всех активных складах подрядчиков. Лучшая цена определяется как минимальная среди товаров в наличии. Если товаров в наличии нет, показывается минимальная цена среди всех предложений.'
        ],

        'get_obtaining_modes' => [
            'url' => '?action=get_obtaining_modes',
            'method' => 'GET',
            'description' => 'Получить доступные способы получения заказа (самовывоз, доставка) и список офисов',
            'parameters' => [],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'obtaining_modes' => 'Массив доступных способов получения',
                'offices' => 'Массив офисов для самовывоза',
                'current_mode' => 'Текущий выбранный способ получения (если есть)'
            ],
            'obtaining_mode_object' => [
                'id' => 'ID способа получения (число)',
                'name' => 'Название способа получения',
                'handler' => 'Обработчик способа получения',
                'available' => 'Доступность способа получения (bool)'
            ],
            'office_object' => [
                'id' => 'ID офиса (число)',
                'name' => 'Название офиса',
                'city' => 'Город',
                'address' => 'Адрес офиса',
                'phone' => 'Телефон офиса',
                'work_hours' => 'Часы работы',
                'coordinates' => 'Координаты офиса (latitude, longitude)'
            ]
        ],

        'remove_cart_item' => [
            'url' => '?action=remove_cart_item',
            'method' => 'POST',
            'description' => 'Удалить товар из корзины по ID записи корзины',
            'parameters' => [
                'cart_id' => 'ID товара в корзине (обязательно)',
                'session_token' => 'Токен сессии (для неавторизованных пользователей)'
            ],
            'data_formats' => [
                'JSON body' => 'POST {"cart_id": 123, "session_token": "abc123..."}',
                'Form data' => 'POST cart_id=123&session_token=abc123...'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'cart_id' => 'ID удаленного товара',
                'cart_total_items' => 'Обновленное общее количество товаров в корзине',
                'cart_total_sum' => 'Обновленная общая сумма корзины',
                'cart_total_sum_formatted' => 'Отформатированная общая сумма'
            ]
        ],

        'set_obtaining_mode' => [
            'url' => '?action=set_obtaining_mode',
            'method' => 'POST',
            'description' => 'Установить способ получения заказа (самовывоз или доставка)',
            'parameters' => [
                'obtaining_mode' => 'ID способа получения (обязательно)',
                'office_id' => 'ID офиса (для самовывоза)',
                'delivery_address' => 'Адрес доставки (для доставки)',
                'additional_params' => 'Дополнительные параметры доставки (объект)'
            ],
            'data_formats' => [
                'JSON body' => 'POST {"obtaining_mode": 1, "office_id": 2}',
                'Form data' => 'POST obtaining_mode=1&office_id=2'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'how_get_data' => 'Сохраненные данные способа получения'
            ],
            'examples' => [
                'Самовывоз' => 'POST {"obtaining_mode": 1, "office_id": 2}',
                'Доставка' => 'POST {"obtaining_mode": 2, "delivery_address": "ул. Пушкина, д. 10"}'
            ]
        ],

        'validate_checkout' => [
            'url' => '?action=validate_checkout',
            'method' => 'POST',
            'description' => 'Валидация данных перед оформлением заказа',
            'parameters' => [
                'phone' => 'Телефон (для неавторизованных пользователей)',
                'email' => 'Email (опционально для неавторизованных)',
                'session_token' => 'Токен сессии (для неавторизованных пользователей)'
            ],
            'data_formats' => [
                'JSON body' => 'POST {"phone": "+7900123456", "email": "test@mail.ru", "session_token": "abc123..."}',
                'Form data' => 'POST phone=+7900123456&email=test@mail.ru&session_token=abc123...'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'is_valid' => 'Результат валидации (bool)',
                'errors' => 'Массив ошибок валидации',
                'user_authorized' => 'Авторизован ли пользователь (bool)',
                'validation_details' => 'Детали валидации по критериям'
            ],
            'validation_checks' => [
                'cart_not_empty' => 'Корзина не пуста',
                'obtaining_mode_set' => 'Выбран способ получения',
                'users_agreement_accepted' => 'Принято пользовательское соглашение',
                'contacts_valid' => 'Контакты указаны корректно (для неавторизованных)'
            ]
        ],

        'get_checkout_summary' => [
            'url' => '?action=get_checkout_summary',
            'method' => 'GET/POST',
            'description' => 'Получить итоговую информацию о заказе перед оформлением',
            'parameters' => [
                'session_token' => 'Токен сессии (для неавторизованных пользователей)'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'items' => 'Массив товаров для заказа',
                'total_items' => 'Количество позиций в заказе',
                'total_sum' => 'Общая сумма заказа',
                'total_sum_formatted' => 'Отформатированная общая сумма',
                'obtaining_info' => 'Информация о способе получения',
                'user_info' => 'Информация о пользователе (если авторизован)',
                'user_authorized' => 'Авторизован ли пользователь'
            ],
            'item_structure' => [
                'cart_id' => 'ID записи в корзине',
                'name' => 'Название товара',
                'manufacturer' => 'Производитель',
                'article' => 'Артикул',
                'price' => 'Цена за единицу',
                'count' => 'Количество',
                'total_price' => 'Общая стоимость позиции',
                'time_to_exe' => 'Срок поставки',
                'exist' => 'Количество в наличии'
            ]
        ],

        'create_order' => [
            'url' => '?action=create_order',
            'method' => 'POST',
            'description' => 'Создать заказ из корзины',
            'parameters' => [
                'phone' => 'Телефон (для неавторизованных пользователей)',
                'email' => 'Email (опционально для неавторизованных)',
                'comment' => 'Комментарий к заказу (опционально)',
                'session_token' => 'Токен сессии (для неавторизованных пользователей)'
            ],
            'data_formats' => [
                'JSON body' => 'POST {"phone": "+7900123456", "email": "test@mail.ru", "comment": "Доставить после 18:00", "session_token": "abc123..."}',
                'Form data' => 'POST phone=+7900123456&email=test@mail.ru&comment=Доставить+после+18:00&session_token=abc123...'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'order_id' => 'ID созданного заказа',
                'order_total' => 'Общая сумма заказа',
                'order_total_formatted' => 'Отформатированная общая сумма',
                'items_count' => 'Количество позиций в заказе',
                'order_url' => 'URL для просмотра заказа',
                'created_time' => 'Время создания заказа (Unix timestamp)',
                'created_time_formatted' => 'Отформатированное время создания'
            ],
            'prerequisites' => [
                'Корзина не должна быть пустой',
                'Должен быть выбран способ получения',
                'Должно быть принято пользовательское соглашение',
                'Для неавторизованных: указан телефон и корректный email (если указан)'
            ],
            'transaction_safety' => 'Операция выполняется в транзакции БД с автоматическим откатом при ошибках'
        ],

        'auth' => [
            'url' => '?action=auth',
            'method' => 'POST',
            'description' => 'Авторизация или регистрация пользователя по коду (упрощенная версия)',
            'parameters' => [
                'code' => 'Код подтверждения (обязательно)',
                'session_data' => 'Данные сессии из send_auth_code (обязательно для работы без cookies)',
                'name' => 'Имя пользователя (опционально, только для регистрации)',
                'surname' => 'Фамилия пользователя (опционально, только для регистрации)'
            ],
            'data_formats' => [
                'POST {"code": "1234", "session_data": {...}, "name": "Иван", "surname": "Петров"}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'action' => 'Автоматически определенное действие (login/register)',
                'is_new_user' => 'Флаг нового пользователя (bool)',
                'message' => 'Сообщение о результате',
                'user_profile' => 'Профиль пользователя',
                'session_token' => 'Токен сессии для установки в cookies',
                'csrf_guard_key' => 'Ключ защиты от CSRF',
                'expires' => 'Время истечения сессии (Unix timestamp)',
                'redirect_url' => 'URL для перенаправления после входа'
            ],
            'workflow' => [
                '1. Отправить код' => 'Использовать send_auth_code для отправки кода подтверждения',
                '2. Подтвердить код' => 'Использовать auth с полученным кодом для входа/регистрации',
                '3. Установить cookies' => 'Сохранить session_token в cookies "session" и user_id в "u_id"'
            ],
            'session_data_structure' => [
                'session_token' => 'Токен сессии',
                'contact' => 'Email или телефон',
                'contact_type' => 'email или phone',
                'action_type' => 'login или register',
                'code_expires' => 'Время истечения кода (timestamp)'
            ],
            'important_notes' => [
                'Контакт и тип действия определяются автоматически' => 'На основе данных из сессии, установленной при send_auth_code',
                'Поля name и surname' => 'Нужны только при регистрации новых пользователей, игнорируются при авторизации',
                'Все данные из сессии' => 'Email/телефон, тип контакта и действие (login/register) берутся из сессии',
                'Работа без cookies' => 'При передаче session_data система использует данные из параметра вместо cookies'
            ]
        ],

        'send_auth_code' => [
            'url' => '?action=send_auth_code',
            'method' => 'POST',
            'description' => 'Отправить код подтверждения для авторизации или регистрации',
            'parameters' => [
                'contact' => 'Универсальный контакт (определяется автоматически как email или phone)',
                'email' => 'Email для отправки кода (опционально, приоритет над contact)',
                'phone' => 'Телефон для отправки кода (опционально, fallback после email)'
            ],
            'data_formats' => [
                'Универсальный' => 'POST {"contact": "user@mail.ru"}',
                'Раздельные поля' => 'POST {"email": "user@mail.ru", "phone": "+7900123456"}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате отправки',
                'expires_in' => 'Время действия кода в секундах (300 = 5 минут)',
                'contact' => 'Контакт куда отправлен код',
                'contact_type' => 'Тип контакта (email/phone)',
                'action_type' => 'Автоматически определенный тип действия (login/register)',
                'user_exists' => 'Существует ли пользователь с таким контактом (bool)',
                'email' => 'Email из запроса',
                'phone' => 'Телефон из запроса',
                'generated_code' => 'Сгенерированный код (для тестирования)',
                'session_data' => 'Данные сессии для передачи в auth (важно для работы без cookies)'
            ],
            'logic' => [
                'auto_detection' => 'Сервер автоматически определяет login/register и тип контакта',
                'priority' => 'Приоритет отправки: 1) Email, 2) SMS на телефон',
                'existing_user' => 'Если пользователь найден и активен -> action_type = "login"',
                'new_user' => 'Если пользователь не найден -> action_type = "register"',
                'fallback' => 'Если email не отправился, попробует SMS (если есть телефон)'
            ]
        ],

        'logout' => [
            'url' => '?action=logout',
            'method' => 'POST',
            'description' => 'Выход из системы (завершение сессии)',
            'parameters' => [
                'session_token' => 'Токен сессии (опционально, для работы без cookies)'
            ],
            'usage_modes' => [
                'POST ?action=logout {"session_token": "..."}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'session_deleted' => 'Результат удаления сессии из БД'
            ],
            'note' => 'Удаляет сессию из базы данных. При использовании cookies они должны быть очищены на клиенте.'
        ],

        'get_profile' => [
            'url' => '?action=get_profile',
            'method' => 'GET/POST',
            'description' => 'Получить профиль текущего пользователя',
            'parameters' => [
                'session_token' => 'Токен сессии (опционально, для работы без cookies)'
            ],
            'usage_modes' => [
                'POST ?action=get_profile {"session_token": "..."}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'is_authorized' => 'Флаг авторизации пользователя (bool)',
                'user_profile' => 'Профиль пользователя (null если не авторизован)'
            ],
            'user_profile_object' => [
                'user_id' => 'ID пользователя',
                'name' => 'Имя пользователя',
                'surname' => 'Фамилия пользователя',
                'patronymic' => 'Отчество пользователя',
                'email' => 'Email пользователя',
                'phone' => 'Телефон пользователя',
                'email_confirmed' => 'Подтвержден ли email (1/0)',
                'phone_confirmed' => 'Подтвержден ли телефон (1/0)',
                'time_registered' => 'Время регистрации (Unix timestamp)',
                'time_last_visit' => 'Время последнего визита (Unix timestamp)'
            ]
        ],

        'update_profile' => [
            'url' => '?action=update_profile',
            'method' => 'POST',
            'description' => 'Обновить данные профиля пользователя',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'name' => 'Имя пользователя (опционально)',
                'surname' => 'Фамилия пользователя (опционально)',
                'patronymic' => 'Отчество пользователя (опционально)'
            ],
            'data_formats' => 'POST {"session_token": "...", "name": "Иван", "surname": "Петров", "patronymic": "Сергеевич"}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'user_profile' => 'Обновленный профиль пользователя'
            ],
            'updatable_fields' => [
                'name' => 'Имя пользователя (сохраняется в users_profiles)',
                'surname' => 'Фамилия пользователя (сохраняется в users_profiles)',
                'patronymic' => 'Отчество пользователя (сохраняется в users_profiles)'
            ],
            'notes' => [
                'Поля обновляются опционально' => 'Передавайте только те поля, которые нужно изменить',
                'Email и телефон' => 'Контакты изменяются отдельно через специальный механизм с подтверждением',
                'Транзакционность' => 'Все изменения выполняются в транзакции БД с автоматическим откатом при ошибках',
                'Авторизация' => 'Требуется авторизация через cookies или session_token'
            ],
            'examples' => [
                'Изменить имя' => 'POST {"session_token": "abc123", "name": "Новое имя"}',
                'Изменить ФИО' => 'POST {"session_token": "abc123", "name": "Иван", "surname": "Петров", "patronymic": "Сергеевич"}',
                'Изменить только отчество' => 'POST {"session_token": "abc123", "patronymic": "Александрович"}'
            ]
        ],

        'change_contact' => [
            'url' => '?action=change_contact',
            'method' => 'POST',
            'description' => 'Запросить смену email или телефона (отправляет код подтверждения)',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'type' => 'Тип контакта: email или phone (обязательно)',
                'new_contact' => 'Новый контакт для смены (обязательно)'
            ],
            'data_formats' => 'POST {"session_token": "...", "type": "email", "new_contact": "new@email.com"}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'type' => 'Тип контакта (email/phone)',
                'new_contact' => 'Новый контакт',
                'expires_in' => 'Время действия кода в секундах (300)',
                'generated_code' => 'Сгенерированный код (для тестирования)'
            ],
            'validation' => [
                'Формат email' => 'Проверяется стандартной функцией filter_var',
                'Формат телефона' => 'Допускаются цифры, пробелы, дефисы, скобки, знак +',
                'Уникальность' => 'Контакт не должен использоваться другим пользователем',
                'Отличие от текущего' => 'Новый контакт должен отличаться от текущего'
            ],
            'security' => [
                'Ограничение частоты' => 'Не чаще 1 раза в 5 минут для одного пользователя',
                'Авторизация' => 'Требуется авторизация через cookies или session_token',
                'Транзакционность' => 'Операция выполняется в транзакции БД'
            ],
            'examples' => [
                'Сменить email' => 'POST {"session_token": "abc123", "type": "email", "new_contact": "newemail@example.com"}',
                'Сменить телефон' => 'POST {"session_token": "abc123", "type": "phone", "new_contact": "+79001234567"}'
            ]
        ],

        'confirm_contact' => [
            'url' => '?action=confirm_contact',
            'method' => 'POST',
            'description' => 'Подтвердить смену email или телефона по коду',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'type' => 'Тип контакта: email или phone (обязательно)',
                'code' => 'Код подтверждения (обязательно)'
            ],
            'data_formats' => 'POST {"session_token": "...", "type": "email", "code": "1234"}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'type' => 'Тип контакта (email/phone)',
                'new_contact' => 'Подтвержденный новый контакт'
            ],
            'validation' => [
                'Активный запрос' => 'Должен существовать активный запрос на смену контакта',
                'Правильность кода' => 'Код должен точно совпадать с отправленным',
                'Срок действия' => 'Код действителен 5 минут с момента отправки',
                'Количество попыток' => 'Максимум 3 попытки ввода кода'
            ],
            'security' => [
                'Автоочистка' => 'При исчерпании попыток или истечении срока данные очищаются',
                'Авторизация' => 'Требуется авторизация через cookies или session_token',
                'Подтверждение контакта' => 'После подтверждения контакт автоматически помечается как подтвержденный'
            ],
            'workflow' => [
                '1. Запрос смены' => 'Использовать change_contact для отправки кода',
                '2. Получение кода' => 'Код придет на новый email/телефон',
                '3. Подтверждение' => 'Использовать confirm_contact для подтверждения',
                '4. Завершение' => 'Контакт будет изменен и подтвержден'
            ],
            'examples' => [
                'Подтвердить email' => 'POST {"session_token": "abc123", "type": "email", "code": "1234"}',
                'Подтвердить телефон' => 'POST {"session_token": "abc123", "type": "phone", "code": "5678"}'
            ]
        ],

        'get_garage_cars' => [
            'description' => 'Получить список автомобилей в гараже пользователя',
            'parameters' => [
                'session_token' => 'Токен сессии'
            ],
            'data_formats' => 'GET/POST {"session_token": "..."}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'cars' => 'Массив автомобилей с полями: id, caption, marka, model, year, body_type, engine_value, fuel_type, vin, frame, color, country, wheel, transmission, note, active, to_link, has_to_link',
                'message' => 'Сообщение в случае ошибки'
            ]
        ],

        'add_garage_car' => [
            'description' => 'Добавить автомобиль в гараж с возможностью привязки к каталогу ТО',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'caption' => 'Название автомобиля (обязательно)',
                'marka' => 'Марка автомобиля (опционально)',
                'model' => 'Модель автомобиля (опционально)',
                'year' => 'Год выпуска (опционально)',
                'body_type' => 'Тип кузова (опционально)',
                'engine_value' => 'Объем двигателя (опционально)',
                'fuel_type' => 'Тип топлива: gas или disel (опционально)',
                'vin' => 'VIN номер (опционально)',
                'frame' => 'Номер кузова (опционально)',
                'color' => 'Цвет (опционально)',
                'country' => 'Страна сборки (опционально)',
                'wheel' => 'Расположение руля: left или right (опционально)',
                'transmission' => 'Тип КПП: akpp, mkpp или robot (опционально)',
                'note' => 'Примечание (опционально)',
                'to_mark' => 'ID марки из каталога ТО (опционально)',
                'to_model' => 'ID модели из каталога ТО (опционально)',
                'to_model_types' => 'ID комплектации из каталога ТО (опционально)'
            ],
            'data_formats' => 'POST {"session_token": "...", "caption": "Мой автомобиль", "marka": "BMW", "model": "X5", "year": 2020, "to_mark": 123, "to_model": 456, "to_model_types": 789}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'car_id' => 'ID созданного автомобиля',
                'message' => 'Сообщение о результате операции'
            ]
        ],

        'update_garage_car' => [
            'description' => 'Обновить данные автомобиля в гараже',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'car_id' => 'ID автомобиля (обязательно)',
                'caption' => 'Название автомобиля (опционально)',
                'marka' => 'Марка автомобиля (опционально)',
                'model' => 'Модель автомобиля (опционально)',
                'year' => 'Год выпуска (опционально)',
                'body_type' => 'Тип кузова (опционально)',
                'engine_value' => 'Объем двигателя (опционально)',
                'fuel_type' => 'Тип топлива: gas или disel (опционально)',
                'vin' => 'VIN номер (опционально)',
                'frame' => 'Номер кузова (опционально)',
                'color' => 'Цвет (опционально)',
                'country' => 'Страна сборки (опционально)',
                'wheel' => 'Расположение руля: left или right (опционально)',
                'transmission' => 'Тип КПП: akpp, mkpp или robot (опционально)',
                'note' => 'Примечание (опционально)',
                'active' => 'Активный автомобиль: 1 или 0 (опционально)'
            ],
            'data_formats' => 'POST {"session_token": "...", "car_id": 123, "caption": "Новое название", "year": 2021}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции'
            ]
        ],

        'delete_garage_car' => [
            'description' => 'Удалить автомобиль из гаража',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'car_id' => 'ID автомобиля (обязательно)'
            ],
            'data_formats' => 'POST {"session_token": "...", "car_id": 123}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции'
            ]
        ],

        'get_garage_notepad' => [
            'description' => 'Получить блокнот автомобиля или общий блокнот',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'car_id' => 'ID автомобиля. 0 для общего блокнота (опционально, по умолчанию 0)'
            ],
            'data_formats' => 'GET/POST {"session_token": "...", "car_id": 123}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'items' => 'Массив позиций блокнота с полями: id, brend, article, name, exist, price, comment',
                'message' => 'Сообщение в случае ошибки'
            ]
        ],

        'add_notepad_item' => [
            'description' => 'Добавить позицию в блокнот',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'car_id' => 'ID автомобиля. 0 для общего блокнота (опционально, по умолчанию 0)',
                'brend' => 'Бренд (опционально)',
                'article' => 'Артикул (обязательно)',
                'name' => 'Наименование (опционально)',
                'exist' => 'Количество (опционально)',
                'price' => 'Цена (опционально)',
                'comment' => 'Комментарий (опционально)'
            ],
            'data_formats' => 'POST {"session_token": "...", "car_id": 123, "article": "12345", "brend": "Bosch", "name": "Тормозные колодки"}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'item_id' => 'ID созданной позиции',
                'message' => 'Сообщение о результате операции'
            ]
        ],

        'update_notepad_item' => [
            'description' => 'Обновить позицию в блокноте',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'item_id' => 'ID позиции (обязательно)',
                'brend' => 'Бренд (опционально)',
                'article' => 'Артикул (опционально)',
                'name' => 'Наименование (опционально)',
                'exist' => 'Количество (опционально)',
                'price' => 'Цена (опционально)',
                'comment' => 'Комментарий (опционально)'
            ],
            'data_formats' => 'POST {"session_token": "...", "item_id": 456, "price": 1500, "exist": 2}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции'
            ]
        ],

        'delete_notepad_item' => [
            'description' => 'Удалить позицию из блокнота',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'item_id' => 'ID позиции (обязательно)'
            ],
            'data_formats' => 'POST {"session_token": "...", "item_id": 456}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции'
            ]
        ],

        'get_to_marks' => [
            'description' => 'Получить список марок автомобилей из каталога ТО (Техническое обслуживание)',
            'parameters' => [],
            'data_formats' => 'GET',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'marks' => 'Массив марок с полями: id, name',
                'error' => 'Сообщение об ошибке (если success = false)'
            ]
        ],

        'get_to_models' => [
            'description' => 'Получить список моделей для выбранной марки из каталога ТО',
            'parameters' => [
                'to_mark' => 'ID марки (обязательно)'
            ],
            'data_formats' => 'GET/POST {"to_mark": 123} или ?to_mark=123',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'models' => 'Массив моделей с полями: id, name, content, display_name',
                'mark_id' => 'ID марки',
                'error' => 'Сообщение об ошибке (если success = false)'
            ]
        ],

        'get_to_model_types' => [
            'description' => 'Получить список комплектаций для выбранной модели из каталога ТО',
            'parameters' => [
                'to_model' => 'ID модели (обязательно)'
            ],
            'data_formats' => 'GET/POST {"to_model": 456} или ?to_model=456',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'model_types' => 'Массив комплектаций с полями: id, name, engine, engine_model, engine_horse, type_year, display_name',
                'model_id' => 'ID модели',
                'error' => 'Сообщение об ошибке (если success = false)'
            ]
        ],

        'get_car_to_link' => [
            'description' => 'Получить привязку автомобиля к каталогу ТО',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'car_id' => 'ID автомобиля (обязательно)'
            ],
            'data_formats' => 'GET/POST {"session_token": "...", "car_id": 123}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'car_id' => 'ID автомобиля',
                'caption' => 'Название автомобиля',
                'to_link' => 'Данные привязки к каталогу ТО (объект с полями: to_mark, to_model, to_model_types) или null',
                'has_to_link' => 'true/false - есть ли привязка к каталогу ТО',
                'error' => 'Сообщение об ошибке (если success = false)'
            ]
        ],

        'update_car_to_link' => [
            'description' => 'Обновить привязку автомобиля к каталогу ТО',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'car_id' => 'ID автомобиля (обязательно)',
                'to_mark' => 'ID марки ТО (опционально)',
                'to_model' => 'ID модели ТО (опционально)',
                'to_model_types' => 'ID комплектации ТО (опционально)'
            ],
            'data_formats' => 'POST {"session_token": "...", "car_id": 123, "to_mark": 1, "to_model": 10, "to_model_types": 100}',
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение о результате операции',
                'to_data' => 'Объект с сохраненными данными привязки: {mark_id, model_id, model_type_id}'
            ]
        ],

        'get_to_catalog' => [
            'url' => '?action=get_to_catalog',
            'method' => 'GET',
            'description' => 'Получить полную иерархию каталога ТО (марки → модели → комплектации) с возможностью выборочной загрузки',
            'parameters' => [
                'mark_id' => 'ID конкретной марки для загрузки только её данных (опционально)',
                'model_id' => 'ID конкретной модели для загрузки только её комплектаций (опционально, требует mark_id)',
                'include_models' => 'Включать модели в ответ (по умолчанию: true)',
                'include_types' => 'Включать комплектации в ответ (по умолчанию: true)'
            ],
            'data_formats' => [
                'GET all data' => '?action=get_to_catalog',
                'GET specific mark' => '?action=get_to_catalog&mark_id=1',
                'GET specific model' => '?action=get_to_catalog&mark_id=1&model_id=123',
                'GET only marks' => '?action=get_to_catalog&include_models=false&include_types=false',
                'GET marks + models' => '?action=get_to_catalog&include_types=false'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'data' => 'Иерархическая структура каталога ТО',
                'total_marks' => 'Общее количество марок',
                'total_models' => 'Общее количество моделей (если include_models=true)',
                'total_types' => 'Общее количество комплектаций (если include_types=true)',
                'filters' => 'Примененные фильтры',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'hierarchy_structure' => [
                'marks' => [
                    'id' => 'ID марки',
                    'name' => 'Название марки',
                    'level' => 'Уровень в иерархии (1)',
                    'parent_id' => 'null (корневой уровень)',
                    'has_subcategories' => 'true (есть модели)',
                    'subcategories_count' => 'Количество моделей',
                    'models' => 'Массив моделей (если include_models=true)'
                ],
                'models' => [
                    'id' => 'ID модели',
                    'name' => 'Название модели',
                    'level' => 'Уровень в иерархии (2)',
                    'parent_id' => 'ID родительской марки',
                    'has_subcategories' => 'true (есть комплектации)',
                    'subcategories_count' => 'Количество комплектаций',
                    'model_types' => 'Массив комплектаций (если include_types=true)'
                ],
                'model_types' => [
                    'id' => 'ID комплектации',
                    'name' => 'Техническое название комплектации',
                    'display_name' => 'Читаемое название',
                    'level' => 'Уровень в иерархии (3)',
                    'parent_id' => 'ID родительской модели',
                    'has_subcategories' => 'false (конечный уровень)',
                    'subcategories_count' => '0',
                    'engine' => 'Тип двигателя',
                    'engine_model' => 'Модель двигателя',
                    'engine_horse' => 'Мощность двигателя',
                    'type_year' => 'Годы выпуска'
                ]
            ],
            'examples' => [
                'Полная иерархия' => '?action=get_to_catalog',
                'Только марки' => '?action=get_to_catalog&include_models=false&include_types=false',
                'Марки и модели' => '?action=get_to_catalog&include_types=false',
                'Конкретная марка с моделями' => '?action=get_to_catalog&mark_id=1&include_types=false',
                'Комплектации конкретной модели' => '?action=get_to_catalog&mark_id=1&model_id=123&include_models=false'
            ],
            'use_cases' => [
                '🌳 Построение полного дерева каталога ТО',
                '⚡ Выборочная загрузка для оптимизации производительности',
                '🔍 Поиск и фильтрация в иерархии',
                '📱 Адаптивная загрузка для мобильных устройств'
            ],
            'performance_notes' => [
                'Полная загрузка может занимать время из-за большого объема данных',
                'Рекомендуется использовать параметры фильтрации для больших каталогов',
                'Кэширование ответов на стороне клиента улучшает UX'
            ],
            'vs_step_by_step' => [
                'get_to_catalog' => 'Загружает полную иерархию за один запрос',
                'get_to_models_by_mark + get_to_model_types_by_model' => 'Пошаговая навигация с отдельными запросами',
                'recommendation' => 'Используйте get_to_catalog для небольших каталогов, пошаговую навигацию для больших'
            ],
            'note' => 'Эндпоинт предоставляет гибкость между полной загрузкой каталога и выборочной загрузкой уровней. Альтернатива пошаговой навигации через get_to_models_by_mark и get_to_model_types_by_model.'
        ],

        'get_to_models_by_mark' => [
            'url' => '?action=get_to_models_by_mark&to_mark=MARK_ID',
            'method' => 'GET',
            'description' => 'Получить список моделей для конкретной марки из каталога ТО (иерархическая навигация)',
            'parameters' => [
                'to_mark' => 'ID марки автомобиля (обязательно)'
            ],
            'data_formats' => [
                'GET parameters' => '?action=get_to_models_by_mark&to_mark=1',
                'POST form' => 'POST to_mark=1',
                'POST JSON' => 'POST {"to_mark": 1}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'data' => 'Массив моделей для указанной марки',
                'total' => 'Общее количество моделей',
                'mark_id' => 'ID марки',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'model_object' => [
                'id' => 'ID модели',
                'name' => 'Название модели',
                'display_name' => 'Отображаемое название модели',
                'level' => 'Уровень в иерархии (всегда 2)',
                'parent_id' => 'ID родительской марки',
                'count' => 'Количество комплектаций в модели',
                'has_subcategories' => 'Есть ли подкатегории (комплектации) - bool',
                'subcategories_count' => 'Количество подкатегорий'
            ],
            'examples' => [
                'Модели Toyota' => '?action=get_to_models_by_mark&to_mark=1',
                'Модели BMW' => '?action=get_to_models_by_mark&to_mark=5'
            ],
            'note' => 'Эндпоинт предназначен для второго уровня иерархической навигации: марки → модели → комплектации → товары'
        ],

        'get_to_model_types_by_model' => [
            'url' => '?action=get_to_model_types_by_model&to_model=MODEL_ID&to_mark=MARK_ID',
            'method' => 'GET',
            'description' => 'Получить список комплектаций для конкретной модели из каталога ТО (иерархическая навигация)',
            'parameters' => [
                'to_model' => 'ID модели автомобиля (обязательно)',
                'to_mark' => 'ID марки автомобиля (обязательно для корректной работы)'
            ],
            'data_formats' => [
                'GET parameters' => '?action=get_to_model_types_by_model&to_model=123&to_mark=1',
                'POST form' => 'POST to_model=123&to_mark=1',
                'POST JSON' => 'POST {"to_model": 123, "to_mark": 1}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'data' => 'Массив комплектаций для указанной модели',
                'total' => 'Общее количество комплектаций',
                'model_id' => 'ID модели',
                'mark_id' => 'ID марки',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'model_type_object' => [
                'id' => 'ID комплектации',
                'name' => 'Техническое название комплектации',
                'display_name' => 'Читаемое название комплектации (составляется из engine, engine_model, engine_horse, type_year)',
                'level' => 'Уровень в иерархии (всегда 3)',
                'parent_id' => 'ID родительской модели',
                'count' => 'Количество товаров в комплектации',
                'has_subcategories' => 'Есть ли подкатегории (всегда false для конечного уровня)',
                'subcategories_count' => 'Количество подкатегорий (всегда 0)',
                'engine' => 'Тип двигателя',
                'engine_model' => 'Модель двигателя',
                'engine_horse' => 'Мощность двигателя',
                'type_year' => 'Годы выпуска'
            ],
            'examples' => [
                'Комплектации Toyota Camry' => '?action=get_to_model_types_by_model&to_model=123&to_mark=1',
                'Комплектации BMW X5' => '?action=get_to_model_types_by_model&to_model=456&to_mark=5'
            ],
            'display_name_format' => 'Формат отображения: "{engine} {engine_model} {engine_horse} ({type_year})"',
            'note' => 'Эндпоинт предназначен для третьего уровня иерархической навигации: марки → модели → комплектации → товары'
        ],

        'get_to_products' => [
            'url' => '?action=get_to_products&to_mark_id=MARK_ID&to_model_id=MODEL_ID&to_type_id=TYPE_ID',
            'method' => 'GET',
            'description' => 'Получить товары технического обслуживания (ТО) для конкретной комплектации автомобиля с пагинацией и фильтрацией',
            'parameters' => [
                'to_mark_id' => 'ID марки автомобиля (обязательно)',
                'to_model_id' => 'ID модели автомобиля (обязательно)',
                'to_type_id' => 'ID комплектации автомобиля (обязательно)',
                'page' => 'Номер страницы (по умолчанию: 1)',
                'limit' => 'Количество товаров на странице (по умолчанию: 20, максимум: 100)',
                'search' => 'Поисковая строка для фильтрации товаров',
                'article' => 'Фильтр по артикулу',
                'manufacturer' => 'Фильтр по производителю'
            ],
            'data_formats' => [
                'GET parameters' => '?action=get_to_products&to_mark_id=1&to_model_id=123&to_type_id=456&page=1&limit=20',
                'POST form' => 'POST to_mark_id=1&to_model_id=123&to_type_id=456&search=масло',
                'POST JSON' => 'POST {"to_mark_id": 1, "to_model_id": 123, "to_type_id": 456, "search": "масло"}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'data' => 'Массив товаров ТО',
                'pagination' => 'Объект с информацией о пагинации',
                'filters' => 'Примененные фильтры',
                'total' => 'Общее количество найденных товаров',
                'catalog_info' => 'Информация о выбранной комплектации',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'to_product_object' => [
                'id' => 'Уникальный ID товара (формат: to_MARK_MODEL_TYPE_INDEX)',
                'name' => 'Название товара',
                'article' => 'Артикул товара',
                'manufacturer' => 'Производитель',
                'price' => 'Цена товара (число)',
                'price_formatted' => 'Отформатированная цена с валютой',
                'availability' => 'Информация о наличии',
                'description' => 'Описание товара',
                'category' => 'Категория товара ТО',
                'subcategory' => 'Подкатегория товара ТО',
                'image_url' => 'URL изображения товара (если доступно)',
                'properties' => 'Дополнительные свойства товара',
                'compatibility' => 'Информация о совместимости'
            ],
            'pagination_object' => [
                'current_page' => 'Текущая страница',
                'total_pages' => 'Общее количество страниц',
                'total_items' => 'Общее количество товаров',
                'limit' => 'Количество товаров на странице',
                'has_next' => 'Есть ли следующая страница (bool)',
                'has_prev' => 'Есть ли предыдущая страница (bool)'
            ],
            'examples' => [
                'Все товары ТО для комплектации' => '?action=get_to_products&to_mark_id=1&to_model_id=123&to_type_id=456',
                'Поиск масла' => '?action=get_to_products&to_mark_id=1&to_model_id=123&to_type_id=456&search=масло',
                'Фильтр по производителю' => '?action=get_to_products&to_mark_id=1&to_model_id=123&to_type_id=456&manufacturer=Bosch',
                'Пагинация' => '?action=get_to_products&to_mark_id=1&to_model_id=123&to_type_id=456&page=2&limit=50'
            ],
            'note' => 'Эндпоинт предназначен для финального уровня иерархической навигации каталога ТО. Все три параметра (to_mark_id, to_model_id, to_type_id) обязательны для получения товаров.',
            'integration' => 'Автоматически интегрируется с get_ucats_products при catalog_type=to для совместимости с существующим интерфейсом'
        ],

        'get_order_history' => [
            'url' => '?action=get_order_history',
            'method' => 'POST',
            'description' => 'Получить историю заказов авторизованного пользователя с фильтрацией и пагинацией',
            'parameters' => [
                'session_token' => 'Токен сессии',
                'page' => 'Номер страницы (по умолчанию: 1)',
                'limit' => 'Количество заказов на странице (по умолчанию: 20, максимум: 100)',
                'order_id' => 'Фильтр по ID заказа (опционально)',
                'status' => 'Фильтр по статусу заказа (опционально)',
                'paid' => 'Фильтр по статусу оплаты: 0 = не оплачен, 1 = оплачен, 2 = частично оплачен (опционально)',
                'time_from' => 'Фильтр по времени от (Unix timestamp, опционально)',
                'time_to' => 'Фильтр по времени до (Unix timestamp, опционально)'
            ],
            'data_formats' => [
                'GET parameters' => '?action=get_order_history&page=1&limit=10&status=1',
                'POST form' => 'POST page=1&limit=10&status=1&session_token=abc123...',
                'POST JSON' => 'POST {"page": 1, "limit": 10, "status": 1, "session_token": "abc123..."}'
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'orders' => 'Массив заказов пользователя',
                'pagination' => 'Объект с информацией о пагинации',
                'filters' => 'Примененные фильтры',
                'available_statuses' => 'Доступные статусы заказов',
                'user_id' => 'ID пользователя'
            ],
            'order_object' => [
                'id' => 'ID заказа',
                'time' => 'Время создания (Unix timestamp)',
                'time_formatted' => 'Отформатированное время (dd.mm.yyyy HH:MM)',
                'date_formatted' => 'Отформатированная дата (dd.mm.yyyy)',
                'status' => 'ID статуса заказа',
                'status_name' => 'Название статуса заказа',
                'status_color' => 'Цвет статуса заказа',
                'paid' => 'Статус оплаты (0/1/2)',
                'paid_status' => 'Текстовое описание статуса оплаты',
                'paid_type' => 'ID способа оплаты',
                'paid_type_name' => 'Название способа оплаты',
                'total_sum' => 'Общая сумма заказа (число)',
                'total_sum_formatted' => 'Отформатированная сумма с валютой',
                'total_items' => 'Количество позиций в заказе',
                'obtain_caption' => 'Способ получения заказа',
                'office_name' => 'Название офиса',
                'unread_messages' => 'Количество непрочитанных сообщений',
                'has_unread_messages' => 'Есть ли непрочитанные сообщения (bool)',
                'garage_ids' => 'Массив ID автомобилей из гаража, связанных с заказом',
                'how_get_data' => 'JSON данные способа получения',
                'items' => 'Массив позиций заказа'
            ],
            'order_item_object' => [
                'id' => 'ID позиции заказа',
                'product_type' => 'Тип товара',
                'product_id' => 'ID товара (для каталожных товаров)',
                'price' => 'Цена за единицу',
                'price_formatted' => 'Отформатированная цена',
                'count_need' => 'Количество',
                'status' => 'ID статуса позиции',
                'status_name' => 'Название статуса позиции',
                'status_color' => 'Цвет статуса позиции',
                't2_manufacturer' => 'Производитель',
                't2_article' => 'Артикул',
                't2_name' => 'Название товара',
                't2_exist' => 'Наличие',
                't2_time_to_exe' => 'Срок поставки',
                'item_total' => 'Общая стоимость позиции',
                'item_total_formatted' => 'Отформатированная стоимость позиции',
                'image_src' => 'URL изображения товара (для каталожных товаров и товаров UCats)'
            ],
            'pagination_object' => [
                'current_page' => 'Текущая страница',
                'total_pages' => 'Общее количество страниц',
                'total_orders' => 'Общее количество заказов',
                'limit' => 'Количество заказов на странице',
                'has_next' => 'Есть ли следующая страница (bool)',
                'has_prev' => 'Есть ли предыдущая страница (bool)'
            ],
            'features' => [
                'Полная информация о заказах включая позиции',
                'Гибкая фильтрация по различным критериям',
                'Пагинация для больших объемов данных',
                'Поддержка и cookies и токенов сессии',
                'Подсчет непрочитанных сообщений',
                'Связь с автомобилями из гаража',
                'Отформатированные даты и суммы'
            ],
            'examples' => [
                'Получить первые 10 заказов' => '?action=get_order_history&page=1&limit=10',
                'Фильтр по статусу оплаты' => '?action=get_order_history&paid=1',
                'Фильтр по периоду' => '?action=get_order_history&time_from=1640995200&time_to=1672531199',
                'Поиск конкретного заказа' => '?action=get_order_history&order_id=12345'
            ],
            'authorization_required' => 'Эндпоинт требует авторизации пользователя через cookies или session_token'
        ],

        'add_bookmark' => [
            'url' => '?action=add_bookmark',
            'method' => 'POST',
            'description' => 'Добавить товар каталога в закладки пользователя (сохраняется в базе данных)',
            'parameters' => [
                'session_token' => 'Токен сессии пользователя (обязательно)',
                'product_id' => 'ID товара из каталога (обязательно)'
            ],
            'data_formats' => [
                'POST JSON' => 'POST {"session_token": "edd1c1337f4e4ebd9c8f68f5161f8aed", "product_id": 60}',
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение об успехе/ошибке',
                'product_id' => 'ID добавленного товара',
                'total_bookmarks' => 'Общее количество закладок пользователя',
                'bookmarks' => 'Массив ID всех товаров в закладках',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'examples' => [
                'Добавить товар в закладки' => '?action=add_bookmark (POST: {"session_token": "token", "product_id": 60})'
            ],
            'error_cases' => [
                'Товар уже в закладках' => 'success: false, error: "Товар уже в закладках"',
                'Неверный токен' => 'success: false, error: "Неверный токен сессии"',
                'Не указан ID товара' => 'success: false, error: "Не указан ID товара"'
            ],
            'storage' => 'Закладки сохраняются в таблице users_options с ключом "bookmarks" в формате JSON',
            'authorization_required' => 'Требует авторизации через session_token'
        ],

        'remove_bookmark' => [
            'url' => '?action=remove_bookmark',
            'method' => 'POST',
            'description' => 'Удалить товар каталога из закладок пользователя',
            'parameters' => [
                'session_token' => 'Токен сессии пользователя (обязательно)',
                'product_id' => 'ID товара для удаления из закладок (обязательно)'
            ],
            'data_formats' => [
                'POST JSON' => 'POST {"session_token": "edd1c1337f4e4ebd9c8f68f5161f8aed", "product_id": 60}',
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'message' => 'Сообщение об успехе/ошибке',
                'product_id' => 'ID удаленного товара',
                'total_bookmarks' => 'Общее количество оставшихся закладок',
                'bookmarks' => 'Массив ID оставшихся товаров в закладках',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'examples' => [
                'Удалить товар из закладок' => '?action=remove_bookmark (POST: {"session_token": "token", "product_id": 60})'
            ],
            'error_cases' => [
                'Товар не в закладках' => 'success: false, error: "Товар не найден в закладках"',
                'Неверный токен' => 'success: false, error: "Неверный токен сессии"',
                'Не указан ID товара' => 'success: false, error: "Не указан ID товара"'
            ],
            'authorization_required' => 'Требует авторизации через session_token'
        ],

        'get_bookmarks' => [
            'url' => '?action=get_bookmarks',
            'method' => 'GET/POST',
            'description' => 'Получить список закладок пользователя с опциональной детальной информацией о товарах',
            'parameters' => [
                'session_token' => 'Токен сессии пользователя (обязательно)',
                'with_details' => 'Получить детальную информацию о товарах: true/false (опционально, по умолчанию false)'
            ],
            'data_formats' => [
                'GET parameters' => '?action=get_bookmarks&session_token=abc123...&with_details=true',
            ],
            'response' => [
                'success' => 'true/false - статус выполнения',
                'total_bookmarks' => 'Общее количество закладок',
                'bookmarks' => 'Массив ID товаров в закладках',
                'products_details' => 'Массив объектов с детальной информацией о товарах (если with_details=true)',
                'error' => 'Сообщение об ошибке (если success = false)'
            ],
            'product_detail_object' => [
                'id' => 'ID товара',
                'name' => 'Название товара',
                'description' => 'Описание товара',
                'article' => 'Артикул товара',
                'manufacturer' => 'Производитель',
                'price' => 'Цена товара (число)',
                'price_formatted' => 'Отформатированная цена с валютой (строка)',
                'price_crossed_out' => 'Зачеркнутая цена (если есть скидка)',
                'exist' => 'Количество в наличии (число)',
                'time_to_exe' => 'Срок поставки в днях (число)',
                'category_id' => 'ID категории товара',
                'image_src' => 'URL изображения товара',
                'product_type' => 'Тип товара (всегда "catalog")'
            ],
            'examples' => [
                'Простой список закладок' => '?action=get_bookmarks',
                'С деталями товаров' => '?action=get_bookmarks&with_details=true',
                'С токеном сессии' => '?action=get_bookmarks&session_token=token&with_details=true'
            ],
            'use_cases' => [
                'Получение списка ID товаров в закладках',
                'Отображение закладок с полной информацией о товарах',
                'Синхронизация закладок между устройствами через API',
                'Работа с закладками в мобильных приложениях'
            ],
            'authorization_required' => 'Требует авторизации через session_token',
        ]
    ]
], JSON_UNESCAPED_UNICODE);



?> 