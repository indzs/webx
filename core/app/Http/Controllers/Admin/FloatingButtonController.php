<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FloatingButton;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class FloatingButtonController extends Controller
{
    public function index()
    {
        $pageTitle = "Floating Button";
        $floatingButtons = FloatingButton::paginate(getPaginate());
        return view('admin.floating_button.index', compact('pageTitle', 'floatingButtons'));
    }

    public function store(Request $request, $id = 0)
    {
        $iconValidation = $id ? 'nullable' : 'required';

        $request->validate([
            'title' => 'required|string|max:255',
            'icon'  => [$iconValidation, 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'url'   => 'required|string|max:255',
        ]);

        if ($id) {
            $floatingButton = FloatingButton::findOrFail($id);
            $notification = 'Floating button updated successfully';
        } else {
            $floatingButton = new FloatingButton();
            $notification = 'Floating button added successfully';
        }

        $floatingButton->title = $request->title;

        if ($request->hasFile('icon')) {
            try {
                $path = getFilePath('floatingButton');
                $size = getFileSize('floatingButton');
                $icon = fileUploader($request->icon, $path, $size, @$floatingButton->icon);
                $floatingButton->icon = $icon;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the icon'];
                return back()->withNotify($notify);
            }
        }

        $floatingButton->url = $request->url;
        $floatingButton->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return FloatingButton::changeStatus($id);
    }
}
