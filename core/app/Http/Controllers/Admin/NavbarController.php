<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Navbar;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class NavbarController extends Controller
{
    public function index()
    {
        $pageTitle = "Navbar Item";
        $navBars   = Navbar::paginate(getPaginate());
        return view('admin.navbar.index', compact('pageTitle', 'navBars'));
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
            $navbar       = Navbar::findOrFail($id);
            $notification = 'Navbar item updated successfully';
        } else {
            $navbar       = new Navbar();
            $notification = 'Navbar item added successfully';
        }

        $navbar->title = $request->title;

        if ($request->hasFile('icon')) {
            try {
                $path         = getFilePath('navbar_item');
                $size         = getFileSize('navbar_item');
                $icon         = fileUploader($request->icon, $path, $size, @$navbar->icon);
                $navbar->icon = $icon;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the icon'];
                return back()->withNotify($notify);
            }
        }

        $navbar->url = $request->url;
        $navbar->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Navbar::changeStatus($id);
    }
}
