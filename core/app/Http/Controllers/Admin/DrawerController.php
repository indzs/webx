<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Drawer;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class DrawerController extends Controller
{
    public function index()
    {
        $pageTitle = "Drawer Item";
        $drawers   = Drawer::paginate(getPaginate());
        return view('admin.drawer.index', compact('pageTitle', 'drawers'));
    }

    public function store(Request $request, $id = 0)
    {

        $iconValidation = $id ? 'nullable' : 'required';

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => [$iconValidation, 'image', 'max:2048', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'url'  => 'required|string|max:255',
        ]);

        if ($id) {
            $drawer       = Drawer::findOrFail($id);
            $notification = 'Drawer item updated successfully';
        } else {
            $drawer       = new Drawer();
            $notification = 'Drawer item added successfully';
        }

        $drawer->name = $request->name;

        if ($request->hasFile('icon')) {
            try {
                $path         = getFilePath('drawer_item');
                $size         = getFileSize('drawer_item');
                $icon         = fileUploader($request->icon, $path, $size, @$drawer->icon);
                $drawer->icon = $icon;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the icon'];
                return back()->withNotify($notify);
            }
        }

        $drawer->url = $request->url;
        $drawer->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Drawer::changeStatus($id);
    }
}
