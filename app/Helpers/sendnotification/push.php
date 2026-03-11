<?php

/**
 * @author Ravi Tamada
 * @link URL Tutorial link
 */
class Push {

    // push message title
    private $title;
    private $message;
	private $userid;
	private $userName;
	private $senderId;
    private $image;
    private $data;
    // flag indicating whether to show the push
    // notification or not
    // this flag will be useful when perform some opertation
    // in background when push is recevied
    private $is_background;

    function __construct() {
        
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function setMessage($message) {
        $this->message = $message;
    }

    public function setImage($imageUrl) {
        $this->image = $imageUrl;
    }

    public function setPayload($data) {
        $this->data = $data;
    }

    public function setIsBackground($is_background) {
        $this->is_background = $is_background;
    }
	
    public function setUserId($userid) {
        $this->userid = $userid;
    }
	
    public function setuserName($userName) {
        $this->userName = $userName;
    }
    public function setsenderId($senderId) {
        $this->senderId = $senderId;
    }
     public function setNotificationType($NotificationType){
	$this->NotificationType = $NotificationType;
	}
    public function getPush() {
        $res = array();
        $res['data']['title'] = $this->title;
        $res['data']['is_background'] = $this->is_background;
        $res['data']['message'] = $this->message;
        $res['data']['image'] = $this->image;
        $res['data']['payload'] = $this->data;
        $res['data']['userid'] = $this->userid;
        $res['data']['userName'] = $this->userName;
        $res['data']['senderId'] = $this->senderId;
        $res['data']['type'] = $this->NotificationType;
        $res['data']['timestamp'] = date('Y-m-d G:i:s');
        return $res;
    }

}
