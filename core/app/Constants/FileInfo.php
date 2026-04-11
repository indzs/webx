<?php

namespace App\Constants;

class FileInfo
{

    /*
    |--------------------------------------------------------------------------
    | File Information
    |--------------------------------------------------------------------------
    |
    | This class basically contain the path of files and size of images.
    | All information are stored as an array. Developer will be able to access
    | this info as method and property using FileManager class.
    |
    */

    public function fileInfo()
    {

        $data['default'] = [
            'path' => 'assets/images/default.png',
        ];
        $data['logoIcon'] = [
            'path' => $this->getTenantPath('assets/images/logo_icon'),
        ];
        $data['favicon'] = [
            'size' => '128x128',
        ];
        $data['seo'] = [
            'path' => 'assets/images/seo',
            'size' => '1180x600',
        ];
        $data['adminProfile'] = [
            'path' => 'assets/admin/images/profile',
            'size' => '400x400',
        ];
        $data['push'] = [
            'path' => 'assets/images/push_notification',
        ];
        $data['appPurchase'] = [
            'path' => 'assets/in_app_purchase_config',
        ];
        $data['language'] = [
            'path' => 'assets/images/language',
            'size' => '50x50'
        ];
        $data['pushConfig'] = [
            'path' => 'assets/admin',
        ];
        $data['popUp'] = [
            'path' => 'assets/images/pop_up',
            'size' => '628x1200'
        ];
        $data['loader'] = [
            'path' => 'assets/images/loader',
        ];
        $data['navbar_item'] = [
            'path' => 'assets/images/navbar_item',
            'size' => '75x75'
        ];
        $data['floatingButton'] = [
            'path' => 'assets/images/floating_button',
            'size' => '75x75'
        ];
        $data['drawer_item'] = [
            'path' => 'assets/images/drawer_item',
            'size' => '75x75'
        ];

        $data['screenStyle'] = [
            'path' => 'assets/images/on_board_screen_style',
        ];

        $data['socialIcon'] = [
            'path' => 'assets/images/social_icon',
            'size' => '75x75'
        ];

        $data['firstscreen'] = [
            'path' => 'assets/images/on_board_screen',
            'size' => '1080x2340'
        ];
        $data['secondscreen'] = [
            'path' => 'assets/images/on_board_screen',
            'size' => '1080x2340'
        ];
        $data['thirdscreen'] = [
            'path' => 'assets/images/on_board_screen',
            'size' => '800x600'
        ];
        $data['fourthscreen'] = [
            'path' => 'assets/images/on_board_screen',
            'size' => '500x500'
        ];
        $data['onBoardScreen'] = [
            'path' => 'assets/images/on_board_screen',
            'size' => '800x600'
        ];
        return $data;
    }


    protected function getTenantPath($basePath)
    {
        $tenantId = request()->attributes->get('tenant_id');

        if ($tenantId) {
            // Replace the base path with tenant-specific path
            return str_replace('assets/images/logo_icon', 'assets/images/tenants/' . $tenantId . '/logo_icon', $basePath);
        }

        return $basePath;
    }

}
