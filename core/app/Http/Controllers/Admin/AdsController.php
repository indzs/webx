<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdMob;
use App\Models\AdsPopUp;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class AdsController extends Controller
{
    public function index()
    {
        $pageTitle = "Google AdMob Configuration";
        $adMob     = AdMob::first();
        return view('admin.ads.index', compact('pageTitle', 'adMob'));
    }

    public function storeAdMOb(Request $request)
    {
        $request->validate([
            'banner_ads_id'        => 'required|string|max:255',
            'interstitial_unit_id' => 'required|string|max:255',
        ]);
        $adMob = AdMob::first();

        if (!$adMob) {
            $adMob = new AdMob();
        }
        $adMob->banner_ads_id        = $request->banner_ads_id;
        $adMob->interstitial_unit_id = $request->interstitial_unit_id;
        $adMob->save();
        $notify[] = ['success', "Ads Update Successfully"];
        return back()->withNotify($notify);
    }


    public function popUpIndex()
    {
        $pageTitle = "Pop-Up Ads Configuration";
        $popUps    = AdsPopUp::paginate(getPaginate());
        return view('admin.ads.pop_up', compact('pageTitle', 'popUps'));
    }

    public function storePopUp(Request $request, $id = null)
    {
        $imageValidation = $id ? ['nullable', new FileTypeValidate(['jpg', 'jpeg', 'png'])] : [new FileTypeValidate(['jpg', 'jpeg', 'png'])];

        $request->validate([
            'image' => $imageValidation,
            'url'   => 'required|string|max:255',
        ]);

        if ($id) {
            $popUp        = AdsPopUp::findOrFail($id);
            $notification = 'Ads updated successfully';
        } else {
            $popUp        = new AdsPopUp();
            $notification = 'Ads added successfully';
        }

        if ($request->hasFile('image')) {
            try {
                $path         = getFilePath('popUp');
                $image        = fileUploader($request->image, $path, getFileSize('popUp'), @$popUp->image);
                $popUp->image = $image;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the image'];
                return back()->withNotify($notify);
            }
        }

        $popUp->url = $request->url;
        $popUp->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return AdsPopUp::changeStatus($id);
    }
}
