<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    public function systemSetting()
    {
        $pageTitle = 'System Settings';
        $settings  = json_decode(file_get_contents(resource_path('views/admin/setting/settings.json')));
        return view('admin.setting.system', compact('pageTitle', 'settings'));
    }

    public function index()
    {
        $pageTitle = 'App Setting';
        return view('admin.setting.app', compact('pageTitle'));
    }

    public function generalUpdate(Request $request)
    {
        $request->validate([
            'site_name'         => 'required|string|max:40',
            'web_url'           => 'required|string|max:255',
            'about_description' => 'required',
            'base_color'        => 'nullable|regex:/^[a-f0-9]{6}$/i',
            'link'              => 'required_if:link_share_status,' . gs('link_share_status'),
            'paginate_number'   => 'required|integer'
        ]);

        $general                    = gs();
        $general->site_name         = $request->site_name;
        $general->about_description = $request->about_description;
        $general->paginate_number   = $request->paginate_number;
        $general->base_color        = str_replace('#', '', $request->base_color);
        $general->web_url           = $request->web_url;

        if ($general->link_share_status) {
            $general->link = $request->link;
        }

        $general->save();

        $notify[] = ['success', 'General setting updated successfully'];
        return back()->withNotify($notify);
    }

    public function systemConfiguration()
    {
        $pageTitle = 'System Configuration';
        return view('admin.setting.configuration', compact('pageTitle'));
    }


    public function systemConfigurationSubmit(Request $request)
    {
        $general                    = gs();
        $general->multi_language    = $request->multi_language ? Status::ENABLE : Status::DISABLE;
        $general->on_board_screen   = $request->on_board_screen ? Status::ENABLE : Status::DISABLE;
        $general->qr_code           = $request->qr_code ? Status::ENABLE : Status::DISABLE;
        $general->ba_ads            = $request->ba_ads ? Status::ENABLE : Status::DISABLE;
        $general->int_ads           = $request->int_ads ? Status::ENABLE : Status::DISABLE;
        $general->pop_ads           = $request->pop_ads ? Status::ENABLE : Status::DISABLE;
        $general->link_share_status = $request->link_share_status ? Status::ENABLE : Status::DISABLE;
        $general->pn                = $request->pn ? Status::ENABLE : Status::DISABLE;
        $general->nav_status        = $request->nav_status ? Status::ENABLE : Status::DISABLE;
        $general->dw_status         = $request->dw_status ? Status::ENABLE : Status::DISABLE;
        $general->multi_language    = $request->multi_language ? Status::ENABLE : Status::DISABLE;
        $general->in_app_message    = $request->in_app_message ? Status::ENABLE : Status::DISABLE;
        $general->save();
        $notify[] = ['success', 'System configuration updated successfully'];
        return back()->withNotify($notify);
    }


    public function logoIcon()
    {
        $pageTitle = 'Logo & Favicon';
        return view('admin.setting.logo_icon', compact('pageTitle'));
    }

    public function logoIconUpdate(Request $request)
    {
        $request->validate([
            'logo'    => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'favicon' => ['image', new FileTypeValidate(['png'])],
        ]);
        $path = getFilePath('logoIcon');
        if ($request->hasFile('logo')) {
            try {
                fileUploader($request->logo, $path, filename: 'logo.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the logo'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                fileUploader($request->favicon, $path, filename: 'favicon.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the favicon'];
                return back()->withNotify($notify);
            }
        }
        $notify[] = ['success', 'Logo & favicon updated successfully'];
        return back()->withNotify($notify);
    }

    public function sitemap()
    {
        $pageTitle   = 'Sitemap XML';
        $file        = 'sitemap.xml';
        $fileContent = @file_get_contents($file);
        return view('admin.setting.sitemap', compact('pageTitle', 'fileContent'));
    }

    public function sitemapSubmit(Request $request)
    {
        $file = 'sitemap.xml';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->sitemap);
        $notify[] = ['success', 'Sitemap updated successfully'];
        return back()->withNotify($notify);
    }



    public function robot()
    {
        $pageTitle   = 'Robots TXT';
        $file        = 'robots.xml';
        $fileContent = @file_get_contents($file);
        return view('admin.setting.robots', compact('pageTitle', 'fileContent'));
    }

    public function robotSubmit(Request $request)
    {
        $file = 'robots.xml';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->robots);
        $notify[] = ['success', 'Robots txt updated successfully'];
        return back()->withNotify($notify);
    }
}
