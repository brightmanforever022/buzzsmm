<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Yajra\DataTables\Facades\DataTables;

class ThemeController extends Controller
{
    private $data = [
        'route' => 'theme',
        'title' => 'Themes',
    ];

    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);
        $themes = DB::connection('mysql')->table('themes')->where('theme_name', 'Classic')->get();
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if (isset($access->appearance_blog) && $access->appearance_blog == 1) {

            return view('admin.' . $this->data['route'] . '.index', compact('themes', 'settings'));
        } else {
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function changeTheme(Request $request)
    {
        $theme['site_theme'] = $request->theme;
        $theme['site_theme_alt'] = strtolower($request->colour);
        Setting::where('website_id', WEBSITE_ID)->update($theme);
        return redirect()->route('admin.theme.index')->with('success', 'Theme Updated Successfully!'    );
    }
}
