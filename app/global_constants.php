<?php

define('SIGN_UP_BONUS_AMOUNT', 100);
define('REFERAL_BONUS_AMOUNT', 100);
define('SIGN_UP_BONUS_STMT', 'SIGN UP BONUS');
define('REFERAL_BONUS_STMT', 'REFERAL BONUS AMOUNT');
define('CONFIRMED','confirmed');
/* Global constants for site */
define('FFMPEG_CONVERT_COMMAND', '');
define("ADMIN_FOLDER", "Admin/");
define('DS', DIRECTORY_SEPARATOR);
define('ROOT', base_path());
// echo ROOT;exit;
define('APP_PATH', app_path());

define('WEBSITE_URL', url('/').'/');
define('WEBSITE_JS_URL', WEBSITE_URL . 'js/');
define('WEBSITE_CSS_URL', WEBSITE_URL . 'css/');
define('WEBSITE_IMG_URL', WEBSITE_URL . 'img/');
define('WEBSITE_IMAGE_URL', WEBSITE_URL . 'images/');
define('WEBSITE_IMG_URL_MOBILE', WEBSITE_URL . 'img/image_mobile/');
define('WEBSITE_IMG_URL_ELECTRICITY', WEBSITE_URL . 'img/image_electricity/');
define('WEBSITE_UPLOADS_ROOT_PATH', ROOT . DS . 'uploads' .DS );
define('LOGO_UPLOADS_ROOT_PATH', ROOT . DS . 'images' .DS );
define('logo_UPLOADS_ROOT_PATH', ROOT . DS . 'img/' .DS );
define('WEBSITE_UPLOADS_URL', WEBSITE_URL . 'uploads/');

define('WEBSITE_ADMIN_URL', WEBSITE_URL.ADMIN_FOLDER );
define('WEBSITE_ADMIN_IMG_URL', WEBSITE_ADMIN_URL . 'img/');
define('WEBSITE_ADMIN_IMAGE_URL', WEBSITE_ADMIN_URL . 'images/');
define('WEBSITE_ADMIN_JS_URL', WEBSITE_ADMIN_URL . 'js/');
define('WEBSITE_ADMIN_FONT_URL', WEBSITE_ADMIN_URL . 'fonts/');
define('WEBSITE_ADMIN_CSS_URL', WEBSITE_ADMIN_URL . 'css/');

define('SETTING_FILE_PATH', APP_PATH . DS . 'settings.php');
define('MENU_FILE_PATH', APP_PATH . DS . 'menus.php');

define('CK_EDITOR_URL', WEBSITE_UPLOADS_URL . 'ckeditor_pic/');
define('CK_EDITOR_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH . 'ckeditor_pic' . DS);

define('MEDIA_IMAGE_URL', WEBSITE_UPLOADS_URL . 'media/');
define('MEDIA_IMAGE_URL_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'media' . DS);

define('USER_PROFILE_IMAGE_URL', WEBSITE_UPLOADS_URL . 'user/');
define('USER_PROFILE_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'user' . DS);

define('BANK_IMAGE_URL', WEBSITE_UPLOADS_URL . 'bank_image/');
define('BANK_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'bank_image' . DS);

define('PAN_IMAGE_URL', WEBSITE_UPLOADS_URL . 'pan_image/');
define('PAN_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'pan_image' . DS);

define('USER_IMPORT_EXCEL_FILE_URL', WEBSITE_UPLOADS_URL .  'user_import_excel/');
define('USER_IMAGES_URL', WEBSITE_UPLOADS_URL . 'user/');
define('USER_IMAGES_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'user' . DS);

define('ADVERTISMENTS_PROFILE_IMAGE_URL', WEBSITE_UPLOADS_URL . 'banners/');
define('ADVERTISMENTS_PROFILE_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'banners' . DS);

define('PLAYER_IMAGE_URL', WEBSITE_UPLOADS_URL .  'players/' . DS);
define('PLAYER_IMAGE_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'players' . DS);

define('DEFAULT_PLAYER_IMAGE_URL', PLAYER_IMAGE_URL.'dummy-player.jpg');

define('TEAM_IMAGE_URL', WEBSITE_UPLOADS_URL .  'teams' . DS);
define('TEAM_IMAGE_URL_ROOT_PATH', WEBSITE_UPLOADS_ROOT_PATH .  'teams' . DS);
//define('TEAM_CLOUD_URL', 'https://royal11.sgp1.digitaloceanspaces.com/uploads/teams/');
define('TEAM_CLOUD_URL', 'https://royal11new.sgp1.digitaloceanspaces.com/uploads/teams/');

define('DEFAULT_TEAM_IMAGE_URL',TEAM_IMAGE_URL.'dummy-team.png');

define('PDF_DIRECTORY',ROOT . DS . 'pdffolders' .DS);

define('COUPON_TYPE_DAILY', 2);
define('COUPON_TYPE_REFER', 1);
define('ACTIVE_COUPON_CODE', 1);

define('SCRATCHED', 1);
define('NOT_SCRATCHED', 0);
/* Testimonial Admin add limit */
define('TESTIMONIAL_ADMIN_LIMIT', 6);


/**  Banners type **/
define('BANNER_TYPE_HOME','home');
define('BANNER_TYPE_ADD_CASH','addcash');
define('BANNER_TYPE_POPUP','popup');

/* changes by irfan */

define('S3_KEY','BMMXXNY63YKBO3V64FQ2');
define('S3_SECRET','GZ8Drw7WB3/ekinYQ8xmbRWHNKwaKEbBAdy8+LdJ7ag');
//by royal
//define('S3_NAME','11capsimages');
define('S3_NAME','royal11new');
define('ENDPOINT','https://sgp1.digitaloceanspaces.com/');
define('ENDPOINT_URL','sgp1.digitaloceanspaces.com/');


/* define('S3_KEY','WKUJLGCOKVKJZPSZNWUE');
define('S3_SECRET','1PLO02CHAc48KGriHLWo00Uxc3qV7gf8Z/oshwE955k');
//by royal
//define('S3_NAME','11capsimages');
define('S3_NAME','royal11');
define('ENDPOINT','https://sgp1.digitaloceanspaces.com/'); */

/**  Active Inactive global constant **/
define('VERIFIED',1);
define('ACTIVE',1);
define('INACTIVE',0);
define('DELETE',1);
define('NOT_DELETE',0);
define('IS_VERIFIED',1);
define('NOT_IS_VERIFIED',0);
define('IS_PROVIDER_PROFILE_COMPLETE',1);
define('IS_CONSUMER_PROFILE_COMPLETE',1);
define('IS_CONSUMER_PROFILE_NOT_COMPLETE',0);
define('IS_PROVIDER_PROFILE_NOT_COMPLETE',0);
define('NOT_PROFILE_COMPLETE',0);
define('IS_SEEN',1);
define('NOT_SEEN',0);
define('NOT_SENT',0);
define('SENT',1);
define('GST',10);
define('MIN_PAYABLE_AMOUNT',1000);

define('IMAGE_EXTENSION','jpeg,jpg,png,JPEG,JPG,PNG');
define('MAX_IMAGE_SIZE','Please upload image size less than or upto 2 mb.');
define('UPLOAD_FILE_SIZE','2048');
define('IMAGE_DETAIL_WIDTH','1900');
define('IMAGE_DETAIL_HIGHT','762');
define('SUCCESS_STORY_IMAGE_WIDTH','270');
define('SUCCESS_STORY_IMAGE_HIGHT','241');
define('PDF_EXTENSION','pdf');
define('DOC_EXTENSION','doc,xls,xlsx,docx,pdf');
define('VIDEO_EXTENSION','mpeg,avi,mp4,webm,flv,3gp,m4v,mkv,mov,moov,wmv');
define('PROFILE_IMAGE_SIZE','377*460');
define('PROFILE_IMAGE_WIDTH','377');
define('PROFILE_IMAGE_HEIGHT','460');
define('VIDEO_EXTENSION_ERROR_MSG','The video must be a type of: mpeg, avi, mp4, webm, flv, 3gp, m4v, mkv, mov, moov, wmv.');
define('IMAGE_EXTENSION_ERROR_MSG','The image must be a type of: '.IMAGE_EXTENSION);
define('TEXT_ADMIN_ID',1);
define('TEXT_FRONT_USER_ID',2);
Config::set('input_type', array(
    'text'=>'Text',
    'textarea'=>'Textarea',
    'select'=>'Select',
    'file'=>'file',
    'checkbox'=>'Checkbox',
));

Config::set('status_type',array(
    ACTIVE      =>    "Active",
    INACTIVE    =>    "Inactive",
));

Config::set('DISCOUNT_TYPE', [
    'F'=>"Fixed Amount",
    'P'=>"Percent",
]);
/*USER ROLE*/
define('SUPER_ADMIN',0);
define('SUB_ADMIN',1);
define('USER',3);
define('DEALER',4);
define('VENDOR',5);
define('INSTITUTE',6);
define('PARENTS',7);
define('SELLER',8);
define('ACTIVE_USER','activated');

/*GLOBAL YES_NO ARRAY*/
Config::set('ROLES', [
    SUB_ADMIN=>"Sub Admin",
    USER=>"Student",
    //DEALER=>"Dealer",
    VENDOR=>"Vendor",
    INSTITUTE=>"Institute",
    PARENTS=>"Parents",
    SELLER=>"Seller",
]);

define('ZERO',0);
define('TWO',2);
define('ONE',1);
define('THREE',3);
define('FOUR',4);

// paypal mode 1 => live/ 0 => sandbox
define('PAYPAL_MODE',0);
define('PAYPAL_EMAIL', 'info-facilitator@rginfotech.com');
define('PAYMENT_CURRENCY', 'USD');


/*GLOBAL YES_NO ARRAY*/
Config::set('GLOBAL_YES_NO', [
    0=>"No",
    1=>"Yes",

]);
/*GLOBAL MEDIA_TYPE ARRAY*/
Config::set('MEDIA_TYPE', [
    1=>"user",
    2=>"slider",
    3=>"testimonial",
]);
/*GLOBAL TICKET_TYPE ARRAY*/
Config::set('TICKET_TYPE', [
    1=>"Silver",
    2=>"Gold",
    3=>"Platinum",
]);

/*GLOBAL Active/Inactive ARRAY*/
Config::set('GLOBAL_ACTIVE_INACTIVE', [
    0=>"Inactive",
    1=>"Active",
]);
/*GENDER ARRAY*/
Config::set('GLOBAL_GENDER', [
    1=>"Male",
    2=>"Female",
]);

/*Commission TYPE ARRAY*/
Config::set('COMMISSION_TYPE', [
    1=>"Fixed Amount",
    2=>"Percent",
]);

$config    =    array();
define('POST_FILE_NAME_MAX_LENGTH',50);
define('ALLOWED_TAGS_XSS','<a><strong><b><p><br><i><font><img><video><h1><h2><h3><h4><h5><h6><span><source><div><em><table><ul><li><section><thead><tbody><tr><td><meta><style><title><figure><section><article><iframe><hr>');

define('IMAGE_INFO', '<div class="mws-form-message info messageNotice">
    <a class="close pull-right" href="javascript:void(0);">&times;</a>
    <ul style="padding-left:12px">
        <li>Allowed file types are '. IMAGE_EXTENSION .'</li>
        <li>Large files may take some time to upload so please be patient and do not hit reload or your back button</li>
    </ul>
</div>');

define('IS_DEFAULT_OTP',0);
define('DEFAULT_OTP', 9999);
define('DEFAULT_MOB', 9874563210);

define('BUNGALOW', 1);
define('SHOP', 2);
define('BUILDING', 3);
define('CHAWL', 4);

define('ALL_DAYS', 1);
define('SPECIFIC_DAYS', 2);
define('WEEKLY', 3);
define('ONCE_IN_MONTH', 4);
define('TWICE_IN_MONTH', 5);
/*GLOBAL days*/
Config::set('DAYS', [
    1=>"Sunday",
    2=>"Monday",
    3=>"Tuesday",
    4=>"Wednesday",
    5=>"Thursday",
    6=>"Friday",
    7=>"Saturday",
]);

/*GLOBAL days*/
Config::set('TYPE', [
    1=>"Global",
    2=>"Shutdown",
    3=>"My holiday",
]);
define('BILLING_CYCLE', 30);
define("BITLY_LOGIN","rahulrginfotech");
define("BITLY_API_KEY","R_4fc06eabdda94bedb05ed006b577a53d");

// cashfree detail
define('CASHFREE_MODE', 1);
define('CASHFREE_WEB_APP_ID_LIVE', '122263f65903b6924ae9e270f62221');
define('CASHFREE_WEB_SECRET_KEY_LIVE', '113d7b364db840e23609d5793c5c400777817bdb');
define('CASHFREE_WEB_APP_ID_TEST', '49299ed442a09da84deedfad9294');
define('CASHFREE_WEB_SECRET_KEY_TEST', 'ee9842b78d2c3c698161834a1c98b3aeca2f5ed2');

/*######################################################### Admin Contstant For layout ######################################*/

define('ADMIN_SITE_COPY_RIGHT','2018 © Metronic. Admin Dashboard Template.');

/*######################################################### Admin Contstant For layout ######################################*/

// define('CF_CLIENT_ID','CF42891EUZ4O8B17O2UUEM'); //live
define('CF_CLIENT_ID','CF76676C6ISEH5JDDO8UP2KFTRG'); //live
define('CF_CLIENT_SECRET','b43935dfb994e43b951e4aa3128e4631ea7243dc'); //live
define('CF_URL','https://payout-api.cashfree.com'); //live
define('GOOGLE_APP_NAME', 'rginfotech Google+ login');

define('11CAPS_USER_IMAGE_DIR', 'http://dev.rglabs.net/repos/keshav/11caps/uploads/users/');

define('11CAPS_URL', 'http://dev.rglabs.net/repos/keshav/11caps');
//define('CONTENT_URL', 'https://royal11.sgp1.digitaloceanspaces.com/');
define('CONTENT_URL', 'https://royal11new.sgp1.digitaloceanspaces.com/');

define('CRICKET_API_URL','https://rest.entitysport.com/'); //live
define('CRICKET_SECRET_KEY','0522f1bc90d7babfb452a50e13162e18'); //live
define('CRICKET_ACCESS_KEY','eab75ed0d5d7b89c6e36c23d4f52f394'); //live

define('CRICKET', 'CRICKET');
define('FOOTBALL', 'FOOTBALL');
define('BASKETBALL', 'BASKETBALL');
define('KABADDI', 'KABADDI');
define('DEPOSIT_REFER_BONUS_PERCENT', 3);


define('ENTITY_SPORT_API_URL_BASKETBALL','http://basketball.entitysport.com/'); //live

define('ENTITY_SPORT_API_URL_BASEBALL','http://baseball.entitysport.com/'); //live

define('ENTITY_SPORT_API_URL_FOOTBALL','http://soccer.entitysport.com/'); //live
define('ENTITY_SPORT_API_URL_HOCKEY','http://hockey.entitysport.com/'); //live
define('ENTITY_SPORT_API_URL_KABADDI','http://kabaddi.entitysport.com/'); //live

### Entity Api Details ###
define('ENTITY_SPORT_API_URL','https://rest.entitysport.com/'); //live
define('ENTITY_SPORT_TOKEN_FOOTBALL','399c33994af4303928db4c598e5d1268'); //dev
define('ENTITY_SPORT_TOKEN_HOCKEY','127eb18957bac37b7479e3f5b281a488'); //live
define('ENTITY_SPORT_TOKEN_KABADDI','127eb18957bac37b7479e3f5b281a488'); //live
// define('ENTITY_SPORT_TOKEN_BASKETBALL','a79838d8e0a75102f2f3b74fb14f37c0');//Live old
define('ENTITY_SPORT_TOKEN_BASKETBALL','5a75a7829dbf8f241bfe33d61fee8493');//Live //New
