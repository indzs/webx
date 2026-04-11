<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Social;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function index()
    {
        $pageTitle = "Social Icons";
        $socials   = Social::paginate(getPaginate());
        return view('admin.social.index', compact('pageTitle', 'socials'));
    }

    public function store(Request $request, $id = 0)
    {
        $iconValidation = $id ? 'nullable' : 'required';

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => [$iconValidation, 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'url'  => 'required|string|max:255',
        ]);

        if ($id) {
            $social       = Social::findOrFail($id);
            $notification = 'Social icon updated successfully';
        } else {
            $social       = new Social();
            $notification = 'Social icon added successfully';
        }

        $social->name = $request->name;

        if ($request->hasFile('icon')) {
            try {
                $path         = getFilePath('socialIcon');
                $size         = getFileSize('socialIcon');
                $icon         = fileUploader($request->icon, $path, $size, @$social->icon);
                $social->icon = $icon;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the icon'];
                return back()->withNotify($notify);
            }
        }

        $social->url = $request->url;
        $social->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Social::changeStatus($id);
    }
}
