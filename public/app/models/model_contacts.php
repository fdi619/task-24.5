<?php
class Model_Contacts extends Model {
    public function get_data () {
        return array (
            array (
                'Social_media'=>'Telegram',
                'Link'=> 't.me/example',
            ),
            array(
                'Social_media'=>'VK',
                'Link'=> 'vk.ru/example',
            ),
        );
    }
}