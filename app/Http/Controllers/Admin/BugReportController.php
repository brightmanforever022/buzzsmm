<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\BugReports;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;

class BugReportController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $bugReport = BugReports::select('*')->where('website_id', "=", WEBSITE_ID)->get();
            return DataTables::of($bugReport)
                ->addIndexColumn()
                ->addColumn('bug_id', function($row){
                    return (!empty($row->bug_id)) ? $row->bug_id : '';
                })->addColumn('bug_title', function($row){
                    return (!empty($row->bug_title)) ? $row->bug_title : '';
                })->addColumn('bug_status', function($row) {
                    return (!empty($row->bug_status)) ? $row->bug_status : '';
                })->addColumn('bug_date', function($row) {
                    return (!empty($row->bug_date)) ? $row->bug_date : '';
                })->rawColumns(['bug_id', 'bug_title', 'bug_status', "bug_date"])
                ->make(true);
        }
        return view( 'admin.bug-reports.index');
    }

    public function addBugReport( Request $request ) {
        $htmls = view('admin.bug-reports.add')->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function storeBugReport ( Request $request ) {
        $bugReports = new BugReports();
        $message = htmlspecialchars($request->desc);
        $title = htmlspecialchars($request->title);
        $screenshot = htmlspecialchars($request->screenshot);

        $bugReports->bug_title = $title;
        $bugReports->bug_desc = $message;
        $bugReports->screenshots = $screenshot;
        $bugReports->bug_date = date("Y-m-d H:i:s");
        $bugReports->website_id = WEBSITE_ID;
        
        if ( $bugReports->save() ) {
            return redirect()->route('admin.bugReport')->with('success', "Bug Report saved successful.");
        }
    }
}
