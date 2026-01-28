<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdMob;
use App\Models\AdsPopUp;
use App\Models\DeviceToken;
use App\Models\Drawer;
use App\Models\FloatingButton;
use App\Models\Language;
use App\Models\Navbar;
use App\Models\NotificationLog;
use App\Models\OnBoardScreen;
use App\Models\Social;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{

    public function generalSetting(){
        $favIconPath = getFilePath('logoIcon').'/favicon.png';
        $logoPath    = getFilePath('logoIcon').'/logo.png';
        $notify[]    = 'General setting data';
        return response()->json([
            'remark'  => 'general_setting',
            'status'  => 'success',
            'message' => ['success'=>$notify],
            'data'    => [
                'general_setting' => gs(),
                'logo'            => asset($logoPath),
                'favicon'         => asset($favIconPath),
            ],
        ]);
    }

    public function language(){

        $languages = Language::all();

        return response()->json([
            'remark' => 'language',
            'status' => 'success',
            'data'   => [
                'languages'  => $languages,
                'image_path' => getFilePath('language')
            ],

        ]);
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();

        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        $notify = 'Language changed successfully';
        return response()->json([
            'remark'  => 'language',
            'status'  => 'success',
            'message' => ['success'=>$notify],
            'data'    => [
                'language'   => $language,
                'image_path' => getFilePath('language')
            ],
        ]);
    }

    public function translate($code) {

        $language = Language::where('code', $code)->first();
        if (!$language) {
            $code = 'en';
        }
        $languageData = json_decode(file_get_contents(resource_path('lang/' . $code . '.json')));
        $languages    = Language::get();
        $notify[]     = 'Language Data';
        return response()->json([
            'remark'  => 'language_data',
            'status'  => 'success',
            'message' => ['success' => $notify],
            'data'    => [
                'language_data' => $languageData,
                'languages'     => $languages,
                'image_path'    => getFilePath('language')
            ],
        ]);
    }

    public function navbarItem(){
        $navBars = Navbar::active()->get();
        return response()->json([
            'remark' => 'navbar_item',
            'status' => 'success',
            'data'   => [
                'nav_bars' => $navBars,
            ],
        ]);
    }

    public function floatingButton(){
        $floatingButtons = FloatingButton::active()->get();
        return response()->json([
            'remark' => 'floating_buttons',
            'status' => 'success',
            'data'   => [
                    'floating_buttons' => $floatingButtons,
            ],
        ]);
    }

    public function drawerItem(){
        $drawers = Drawer::active()->get();
        return response()->json([
            'remark' => 'drawer_items',
            'status' => 'success',
            'data'   => [
                    'drawers' => $drawers,
            ],
        ]);
    }

    public function ads()
    {
        $response = [];

          // Check if banner ads are enabled
        if (gs('ba_ads')) {
            $bannerAds              = AdMob::select("banner_ads_id")->first();
            $response['banner_ads'] = $bannerAds ? $bannerAds->banner_ads_id : null;
        }

          // Check if interstitial ads are enabled
        if (gs('int_ads')) {
            $interstitialAds             = AdMob::select("interstitial_unit_id")->first();
            $response['interstitial_id'] = $interstitialAds ? $interstitialAds->interstitial_unit_id : null;
        }

          // Check if pop-up ads are enabled
        if (gs('pop_ads')) {
            $popUpAds               = AdsPopUp::active()->get();
            $response['pop_up_ads'] = $popUpAds;
        }

          // Return the collected data as a JSON response
        return response()->json([
            'remark' => 'ads',
            'status' => 'success',
            'data'   => $response,
        ]);
    }


    public function obsContent(){

        $obsContent = OnBoardScreen::active()->get();
        return response()->json([
            'remark' => 'obs_contents',
            'status' => 'success',
            'data'   => [
                'obs_content' => $obsContent,
            ],

        ]);
    }

    public function getDeviceToken(Request $request) {

        $validator = Validator::make($request->all(), [
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'remark'  => 'validation_error',
                'status'  => 'error',
                'message' => ['error' => $validator->errors()->all()],
            ]);
        }

        $deviceToken = DeviceToken::where('token', $request->token)->first();
        if ($deviceToken) {
            $notify[] = 'Already exists';
            return response()->json([
                'remark'  => 'get_device_token',
                'status'  => 'success',
                'message' => ['success' => $notify],
            ]);
        }

        $deviceToken         = new DeviceToken();
        $deviceToken->token  = $request->token;
        $deviceToken->imei   = $request->imei;
        $deviceToken->is_app = 1;
        $deviceToken->save();

        $notify[] = 'Token save successfully';
        return response()->json([
            'remark'  => 'get_device_token',
            'status'  => 'success',
            'message' => ['success' => $notify],
        ]);
    }

    public function socialMedia(){
        $socialsMedia = Social::active()->get();
        return response()->json([
            'remark' => 'social_media_items',
            'status' => 'success',
            'data'   => [
                'socials_media' => $socialsMedia,
            ],

        ]);


    }

    public function pushNotifications(Request $request){
        $deviceToken = DeviceToken::where('token', $request->token)->where('token', $request->imei)->first();

        $notifications = NotificationLog::where('imei',$request->imei)->where('sender','firebase')->orderBy('id','desc')->paginate(getPaginate());
        $notify[]      = 'Push notifications';
        return response()->json([
            'remark'  => 'notifications',
            'status'  => 'success',
            'message' => ['success'=>$notify],
            'data'    => [
                'notifications' => $notifications,
            ]
        ]);
    }


    public function pushNotificationsRead($id){
        $notification = NotificationLog::where('user_id',auth()->id())->where('sender','firebase')->find($id);
        if (!$notification) {
            $notify[] = 'Notification not found';
            return response()->json([
                'remark'  => 'notification_not_found',
                'status'  => 'error',
                'message' => ['error'=>$notify]
            ]);
        }
        $notify[]                = 'Notification marked as read successfully';
        $notification->user_read = 1;
        $notification->save();

        return response()->json([
            'remark'  => 'notification_read',
            'status'  => 'success',
            'message' => ['success'=>$notify]
        ]);
    }
}
