<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pages;
use App\Models\PagesContent;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Lang;

class PagesController extends Controller
{
    private $data = [
        'route' => 'pages',
        'title' => 'Pages',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->appearance_pages) && $access->appearance_pages == 1){
        if ($request->ajax()) {
            $data = Pages::select('*')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('page_name ', function ($row) {
                    return $row->page_name ?? '';
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . route('admin.' . $this->data['route'] . '.edit', [$this->data['route'] => $row->page_id]) . '" class="btn btn-sky btn-sm">Edit</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.page.index');
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.page.create', $this->data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Pages $pages)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pages $pages)
    {
        $records = Pages::with(['pagesContent' => function ($query) {
            $query->where('website_id', WEBSITE_ID);
        }])
            ->where('page_id', $pages->page_id)
            ->where('page_get', $pages->page_get)
            ->first();

        $this->data['record'] = $records;

        return view('admin.page.create', $this->data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pages $pages)
    {
        $records = PagesContent::with(['pages' => function ($query) use ($pages) {
            $query->where('page_get', $pages->page_get);
        }])
        ->where('website_id', WEBSITE_ID)
        ->where('page_id', $pages->page_id)
        ->first();

        if(!$records) {
            $records = new PagesContent();
            $records->page_id = $pages->page_id;
        }

        $records->website_id = WEBSITE_ID;
        $records->page_content_top = $request->page_content_top;
        $records->page_content_bottom = $request->page_content_bottom;
        $records->content_place = $request->content_place;
        $records->save();

        // return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'Page Settings Updated Successfully!');
        toastr()->success('Page Settings Updated Successfully!');
        return redirect()->route('admin.' . $this->data['route'] . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pages $pages)
    {
        //
    }
}
