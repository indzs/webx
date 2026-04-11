<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\OnBoardScreen;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class OnBoardScreenController extends Controller
{
    public function screen()
    {
        if (gs('on_board_screen') != Status::ENABLE) {
            return abort(404);
        }
        $pageTitle = "Select On Board Screen Template";
        return view('admin.on_board_screen.setting', compact('pageTitle'));
    }

    public function screenActive(Request $request)
    {
        $general = gs();
        if ($general->on_board_screen != Status::ENABLE) {
            return abort(404);
        }
        $general->active_on_board_screen = $request->name;
        $general->save();

        $notify[] = ['success', strtoupper($request->name) . ' activated successfully'];
        return back()->withNotify($notify);
    }

    public function index()
    {
        $pageTitle      = "On Board Screen Content";
        $onBoardScreens = OnBoardScreen::paginate(getPaginate());
        return view('admin.on_board_screen.index', compact('pageTitle', 'onBoardScreens'));
    }

    public function store(Request $request, $id = 0)
    {
        $imageValidation = $id ? 'nullable' : 'required';

        $request->validate([
            'image'       => [$imageValidation, 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'heading'     => 'required|string|max:255',
            'description' => 'required',
        ]);

        if ($id) {
            $onBoardScreen = OnBoardScreen::findOrFail($id);
            $notification  = 'Content updated successfully';
        } else {
            $onBoardScreen = new OnBoardScreen();
            $notification  = 'Content added successfully';
        }

        if ($request->hasFile('image')) {
            try {
                $screenKey            = gs('active_on_board_screen') ?? 'onBoardScreen';
                $path                 = getFilePath($screenKey);
                $size                 = getFileSize($screenKey);
                $image                = fileUploader($request->image, $path, $size, @$onBoardScreen->image);
                $onBoardScreen->image = $image;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the image'];
                return back()->withNotify($notify);
            }
        }

        $onBoardScreen->heading     = $request->heading;
        $onBoardScreen->description = $request->description;
        $onBoardScreen->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }


    public function status($id)
    {
        return OnBoardScreen::changeStatus($id);
    }
}
