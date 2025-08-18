<?php
// Получаем текущий URL страницы
$url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// Подготавливаем запрос к базе данных
$prepared= $db_link->prepare('SELECT * FROM `content` WHERE `url` = ?;');
$result = $prepared->execute(array($url));

// Если результат успешен и есть соответствующая запись в базе данных
if($result > 0){
    $result = $prepared->fetch(PDO::FETCH_ASSOC);
}

// Задаем значения для мета-тегов OpenGraph
$opengraph_title_tag            =  $DP_Config->site_name;
$opengraph_description_tag      =  "Магазин автозапчастей в городе ".trim($customer_office_info['city']) ." по адресу: ".trim($customer_office_info['address']).". Телефон: ".trim($customer_office_info['phone']).". У нас вы можете найти широкий ассортимент запчастей для различных марок автомобилей. Посетите наш магазин и найдите все необходимые детали для вашего автомобиля!";
$opengraph_image_tag            =  $DP_Template->data_value->logo_file;
$opengraph_type_tag             =  "website";
$opengraph_url_tag              =  $url; // Используем текущий URL
$opengraph_street_address_tag   =  trim($customer_office_info['city'])." ".trim($customer_office_info['address']);
$opengraph_phone_number_tag     =  trim($customer_office_info['phone']);
?>
<?php 
    if (isset($product_id) && $product_id > 0) { 

        require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/product_meta.php");
    
        $opengraph_title_tag =  $product_meta['caption'];
        // Проверка на пустоту $description_tag_product и присвоение значения переменной $opengraph_description_tag
        $opengraph_description_tag = $product_meta['description'];
        // Сначала заменяем HTML-теги на пробелы
        $opengraph_description_tag = preg_replace('/<[^>]+>/', ' ', $opengraph_description_tag);
        
        // Затем удаляем все оставшиеся HTML-теги (на всякий случай) и лишние пробелы
        $opengraph_description_tag = strip_tags($opengraph_description_tag);
        
        // Удаляем лишние пробелы
        $opengraph_description_tag = trim(preg_replace('/\s+/', ' ', $opengraph_description_tag));

        $opengraph_image_tag       =  $product_meta['image'];
?>

    <script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "Product",
        "name": "<?= $product_meta['caption']; ?>",
        "image": "<?= $product_meta['image']; ?>",
        "description": "<?= $opengraph_description_tag; ?>",
        "brand": {
            "@type": "Brand",
            "name": "<?= $product_meta['manufacturer']; ?>"
        },
        "offers": {
            "@type": "Offer",
            "priceCurrency": "RUB",
            "price": "<?= $product_meta['price']; ?>",
            "url": "<?= substr($DP_Config->domain_path, 0, -1) . $_SERVER['REQUEST_URI']; ?>",
            "availability": "<?= $product_meta['exist'] > 0 ? 'http://schema.org/InStock' : 'http://schema.org/OutOfStock'; ?>",
						"hasMerchantReturnPolicy": {
	            "@type": "MerchantReturnPolicy",
	            "name": "No Return Policy",
	            "url": "http://schema.org/NoReturnPolicy"
		        },
						"shippingDetails": {
	            "@type": "OfferShippingDetails",
	            "shippingRate": {
	                "@type": "MonetaryAmount",
	                "value": "0",
	                "currency": "RUB"
	            },
	            "deliveryTime": {
	                "@type": "ShippingDeliveryTime",
	                "businessDays": {
	                    "@type": "OpeningHoursSpecification",
	                    "dayOfWeek": [
	                        "http://schema.org/Monday",
	                        "http://schema.org/Tuesday",
	                        "http://schema.org/Wednesday",
	                        "http://schema.org/Thursday",
	                        "http://schema.org/Friday",
	                        "http://schema.org/Saturday",
	                        "http://schema.org/Sunday"
	                    ],
	                    "opens": "10:00",
	                    "closes": "20:00"
	                }
	            },
	            "shippingDestination": {
	                "@type": "DefinedRegion",
	                "addressCountry": "RU"
	            }
        		}
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "worstRating": "1",
            "bestRating": "5",
            "reviewCount": "<?= !empty($product_meta['reviews_count']) ? $product_meta['reviews_count'] : 0; ?>",
            "ratingValue": "<?= !empty($product_meta['reviews_total']) ? $product_meta['reviews_total'] : 0; ?>"
        },
        "review": [
            <?php foreach ($product_meta['reviews'] as $index => $review) { ?>
            {
                "@type": "Review",
                "author": {
                    "@type": "Person",
                    "name": "<?= $review['author']; ?>"
                },
                "datePublished": "<?= date('c', $review['time']); ?>",
                "reviewBody": "<?= ($review['text_plus'] == '') ? $review['text'] : $review['text_plus']; ?>",
                "reviewRating": {
                    "@type": "Rating",
                    "ratingValue": "<?= $review['mark']; ?>",
                    "bestRating": "5",
                    "worstRating": "1"
                }
							}<?= $index + 1 === count($product_meta['reviews']) ? '' : ','; ?>
						<?php } ?>
        ]
    }
    </script>

<?php } ?>
<!-- Разметка JSON-LD -->
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "LocalBusiness",
  "name": "<?=$opengraph_title_tag?>",
  "description": "<?=$opengraph_description_tag;?>",
  "image": [
    "<?=$opengraph_image_tag?>"
  ],
  "telephone": "<?=$opengraph_phone_number_tag?>",
  "email": "<?= trim($customer_office_info['email']); ?>",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "г. <?=trim($customer_office_info['city']);?> ул. <?=trim($customer_office_info['address']);?>"
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": "пн-вс",
      "opens": "10:00",
      "closes": "20:00"
    }
  ],
  "url": "<?php echo $url;?>"
}
</script>



<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Organization",
  "name": "<?= $DP_Config->site_name; ?>",
  "url": "<?= $DP_Config->domain_path; ?>",
  "logo": "<?= $opengraph_image_tag; ?>",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "<?= trim($customer_office_info['city']); ?>",
    "streetAddress": "<?= trim($customer_office_info['address']); ?>"
  },
  "telephone": "<?= trim($customer_office_info['phone']); ?>",
  "email": "<?= trim($customer_office_info['email']); ?>"
}
</script>

<?php
// Выводим мета-теги OpenGraph
echo <<<TXT
<!--  OpenGraph   -->
<meta property="og:title" content="$opengraph_title_tag"/>
<meta property="og:description" content="$opengraph_description_tag"/>
<meta property="og:image" content="$opengraph_image_tag"/>
<meta property="og:type" content="$opengraph_type_tag"/>
<meta property="og:url" content="$opengraph_url_tag"/>
<meta property="og:address" content="$opengraph_street_address_tag"/>
<meta property="og:phone" content="$opengraph_phone_number_tag"/>
<meta property="og:locale" content="ru_RU"/>
<meta property="og:site_name" content="$opengraph_title_tag"/>
<meta name="twitter:card" content="summary_large_image" />
TXT;
?>