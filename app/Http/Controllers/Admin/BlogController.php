<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Lang;

class BlogController extends Controller
{
    private $data = [
        'route' => 'blog',
        'title' => 'Blog Posts',
    ];

    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->appearance_blog) && $access->appearance_blog == 1){
            if ($request->ajax()) {

                $search = $request->search;

                $data = Blog::select('*')
                    ->where('website_id', WEBSITE_ID)
                    ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('post_title', 'LIKE', "%$search%");
                        });
                    })
                    ->orderBy('post_id', 'DESC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('post_title ', function ($row) {
                        return $row->post_title ?? '';
                    })
                    ->addColumn('action', function ($row) {
                        return '<a href="' . route('admin.' . $this->data['route'] . '.edit', [$this->data['route'] => $row->post_id]) . '" class="btn btn-sky btn-sm">Edit</a>';
                    })
                    ->rawColumns(['action'])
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
        return view('admin.' . $this->data['route'] . '.create', $this->data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'post_image' => 'required|image|max:2048',
            'post_title' => 'required',
            'post_content_short' => 'required',
        ]);

        $file = $request->file('post_image');
        $file_name = $this->uploadImage($file);

        $cleaned = preg_replace('/[^a-zA-Z0-9]+/', '_', $request->post_title);
        $cleaned = trim($cleaned, '_');
        $cleaned_slug = strtolower($cleaned);

        $record = new Blog($request->all());
        $record->website_id = WEBSITE_ID;
        $record->post_url = $cleaned_slug;
        $record->post_title = $request->post_title ?? '';
        $record->post_preview_image = $file_name;
        $record->post_content_short = $request->post_content_short ?? '';
        $record->post_content_full = $request->post_content_full ?? '';
        $record->save();

        // return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'Post Added Successfully!');
        toastr()->success('Post Added Successfully!');
        return redirect()->route('admin.' . $this->data['route'] . '.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $this->data['record'] = Blog::where('post_url', $slug)->firstOrFail();
        // return view specific file
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $this->data['record'] = $blog;

        return view('admin.' . $this->data['route'] . '.create', $this->data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'post_image' => 'image|max:2048',
            'post_title' => 'required',
            'post_content_short' => 'required',
        ]);

        if ($request->hasFile('post_image')) {
            $this->deleteImage($blog->post_preview_image);
            $file = $request->file('post_image');
            $file_name = $this->uploadImage($file);
        } else {
            $file_name = $blog->post_preview_image;
        }

        $blog->update(array_merge($request->all(), ['post_preview_image' => $file_name]));

        // return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'Post Updated Successfully!');
        toastr()->success('Post Updated Successfully!');
        return redirect()->route('admin.' . $this->data['route'] . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $this->deleteImage($blog->post_preview_image);
        $blog->delete();

        // return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'Post Deleted Successfully!');
        toastr()->success('Post Deleted Successfully!');
        return redirect()->route('admin.' . $this->data['route'] . '.index');
    }

    /**
     * Upload an image and return the generated filename.
     */
    protected function uploadImage($file)
    {
        $randomString = md5(rand(10, 999));
        $file_name = $randomString . '.' . $file->getClientOriginalExtension();
        $file_path = public_path('uploads');

        if (!file_exists($file_path)) {
            mkdir($file_path, 0777, true);
        }

        $file->move($file_path, $file_name);

        return $file_name;
    }

    /**
     * Delete an image file.
     */
    protected function deleteImage($fileName)
    {
        $filePath = public_path('uploads/' . $fileName);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }
    }
}
