<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Files;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Lang;

class FilesController extends Controller
{
    private $data = [
        'route' => 'files',
        'title' => 'Files',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->appearance_files) && $access->appearance_files == 1){

            if ($request->ajax()) {

                $search = $request->search;

                $data = Files::select('*')
                    ->where('website_id', WEBSITE_ID)
                    ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('file_name', 'LIKE', "%$search%")
                            ->orWhere('file_link', 'LIKE', "%$search%");
                        });
                    })
                    ->orderBy('file_id', 'DESC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('file_name', function ($row) {
                        return '<div class="files__table-preview ps-2">
                                    <img src="' . asset($row->file_link) . '" class="img-fluid img-responsive pe-2" alt=""/>
                                    <a href="' . asset($row->file_link) . '" target="_blank">' . $row->file_name . '</a>
                                </div>';
                    })
                    ->addColumn('url', function ($row) {
                        return '<span id="textToCopy' . $row->file_id . '">' . asset($row->file_link) . '</span>
                            <a class="tooltip-clip" id="copy_pre" data-clipboard-target="#textToCopy' . $row->file_id . '">
                                <span class="fa fa-copy" name="copy_pre"></span>
                            </a>';
                    })
                    ->addColumn('file_size', function ($row) {
                        $imagePath = public_path($row->file_link);
                        if (file_exists($imagePath)) {
                            $sizeInBytes = filesize($imagePath);
                            $sizeInKilobytes = round($sizeInBytes / 1024, 2);
                            return '<p>' . $sizeInKilobytes . ' KB</p>';
                        } else {
                            return '<p>File not found</p>'; // or you can return '0 KB'
                        }
                    })
                    // ->addColumn('file_size', function ($row) {
                    //     $imagePath = public_path($row->file_link);
                    //     $sizeInBytes = filesize($imagePath);
                    //     $sizeInKilobytes = round($sizeInBytes / 1024, 2);
                    //     return '<p>' . $sizeInKilobytes . ' KB</p>';
                    // })
                    ->addColumn('action', function ($row) {
                        return '<form id="delete-form-' . $row->file_id . '" action="' . route('admin.' . $this->data['route'] . '.destroy', [$this->data['route'] => $row->file_id]) . '" method="POST" style="display: inline;">
                                    ' . csrf_field() . '
                                    ' . method_field('DELETE') . '
                                    <button type="submit" class="btn btn-defaul btn-sm border border-secondary me-2">Delete</button>
                                </form>';
                    })
                    ->rawColumns(['file_name', 'url', 'file_size', 'action'])
                    ->make(true);
            }

            return view('admin.' . $this->data['route'] . '.index', $this->data);
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Leave it empty for now
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fileToUpload' => 'required',
        ]);

        $file = $request->file('fileToUpload');
        $randomString = md5(rand(10, 999));
        $file_name = $randomString . '_' . $file->getClientOriginalName();
        $file_path = public_path('uploads');

        if (!file_exists($file_path)) {
            mkdir($file_path, 0777, true);
        }

        $file->move($file_path, $file_name);

        $record = new Files();
        $record->website_id = WEBSITE_ID;
        $record->file_name = $file_name;
        $record->file_link = '/uploads' . '/' . $file_name;
        $record->save();

        return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'File Uploaded Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Files $files)
    {
        // Leave it empty for now
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Files $files)
    {
        // Leave it empty for now
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Files $files)
    {
        // Leave it empty for now
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Files $files)
    {
        $filePath = public_path('uploads/' . $files->file_name);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $files->delete();

        return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'File Deleted Successfully!');
    }
}
