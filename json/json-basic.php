<?php
/**
 * 構造化データ（JSON-LD）：歯科医院の基本情報（Dentist）
 * ・サイト名や運営者（WebSite / Organization）は Yoast SEO が出力するため、ここでは医院情報のみ出力
 * ・2026-12-17：別医院のテンプレート値（店舗名・座標・診療時間）が残っていたため、富士見台さくら歯科の情報に修正
 * ・診療時間：月〜土 9:00〜12:00／13:00〜18:00（木曜午後は休診。祝日のある週のみ木曜午後も診療）、日曜・祝日休診
 */
$fdc_dentist = array(
    '@context'           => 'https://schema.org',
    '@type'              => 'Dentist',
    'name'               => '富士見台さくら歯科',
    'parentOrganization' => array(
        '@type' => 'Organization',
        'name'  => '医療法人社団以和貴会',
    ),
    'image'              => get_template_directory_uri() . '/img/OGP-2026.jpg',
    'logo'               => get_template_directory_uri() . '/img/Logo.png',
    'url'                => home_url( '/' ),
    'telephone'          => '+81-3-5848-9373',
    'address'            => array(
        '@type'           => 'PostalAddress',
        'postalCode'      => '165-0031',
        'addressRegion'   => '東京都',
        'addressLocality' => '中野区',
        'streetAddress'   => '上鷺宮3-16-9',
        'addressCountry'  => 'JP',
    ),
    'geo'                => array(
        '@type'     => 'GeoCoordinates',
        'latitude'  => 35.7351669,
        'longitude' => 139.6320792,
    ),
    'openingHoursSpecification' => array(
        array(
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
            'opens'     => '09:00',
            'closes'    => '12:00',
        ),
        array(
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Friday', 'Saturday' ),
            'opens'     => '13:00',
            'closes'    => '18:00',
        ),
    ),
    'sameAs'             => array(
        'https://www.instagram.com/sakura0828we/',
    ),
);
echo '<script type="application/ld+json">' . wp_json_encode( $fdc_dentist, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
