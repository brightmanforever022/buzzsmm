<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Integrations;
use App\Models\IntegrationsData;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Lang;

class IntegrationsController extends Controller
{
    private $data = [
        'route' => 'integrations',
        'title' => 'Integrations',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->appearance_integrations) && $access->appearance_integrations == 1){
            if ($request->ajax()) { 
                if ($request->type === 'active') {
                    
                    $filtered = IntegrationsData::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.status')) = '1'")->get()->pluck('int_id');
                    $data = Integrations::whereIn('int_id', $filtered)->get();

                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('int_image', function ($row) {
                            return '<div class="files__table-preview ps-2">
                                        <img src="' . $row->int_image . '" class="img-fluid img-responsive pe-2" alt=""/>
                                    </div>';
                        })
                        ->editColumn('int_name', function ($row) {
                            return '<div class="p-l align-middle"><span class="fw-bolder mg-b-0">' . $row->int_name . '</span><br><span class="tx-color-03 tx-12 mg-b-0 text-break">' . $row->int_desc . '</span></div>';
                        })
                        ->addColumn('action', function ($row) {
                            return '<a href="javascript:void(0)" class="btn btn-sky btn-sm border border-secondary me-2 edit-service-modal-btn" data-id="' . $row->int_id . '">Edit</a>';
                            // return '<a href="' . route('admin.' . $this->data['route'] . '.edit', [$this->data['route'] => $row->int_id]) . '" class="btn btn-sky btn-sm border border-secondary me-2">Edit</a>';
                        })
                        ->rawColumns(['int_image', 'int_name', 'action'])
                        ->make(true);
                }
                if ($request->type === 'other') {
                    // $data = Integrations::select('*')->get();
                     
                    $filtered = IntegrationsData::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.status')) = '1'")->get()->pluck('int_id');
                    $data = Integrations::whereNotIn('int_id', $filtered)->get();

                    return DataTables::of($data)
                        ->addIndexColumn()
                        ->editColumn('int_image', function ($row) {
                            return '<div class="files__table-preview ps-2">
                                        <img src="' . $row->int_image . '" class="img-fluid img-responsive pe-2" alt=""/>
                                    </div>';
                        })
                        ->editColumn('int_name', function ($row) {
                            return '<div class="p-l align-middle"><span class="fw-bolder mg-b-0">' . $row->int_name . '</span><br><span class="tx-color-03 tx-12 mg-b-0 text-break">' . $row->int_desc . '</span></div>';
                        })
                        ->addColumn('action', function ($row) {
                            return '<a href="javascript:void(0)" class="btn btn-sky btn-sm border border-secondary me-2 edit-service-modal-btn" data-id="' . $row->int_id . '">Edit</a>';
                            // return '<a href="' . route('admin.' . $this->data['route'] . '.edit', [$this->data['route'] => $row->int_id]) . '" class="btn btn-sky btn-sm border border-secondary me-2">Edit</a>';
                        })
                        ->rawColumns(['int_image', 'int_name', 'action'])
                        ->make(true);
                }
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
        // Leave it empty for now
    }

    /**
     * Display the specified resource.
     */
    public function show(Integrations $integrations)
    {
        // Leave it empty for now
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Integrations $integrations)
    {
        $this->data['integration'] = $integrations;

        // $integrationsData = IntegrationsData::whereHas('integrations_data_integration', function ($query) use ($integrations) {
        //     $query->where('code', $integrations->code);
        // })->where('website_id', WEBSITE_ID)->first();
        $integrationsData = IntegrationsData::where('int_id',$integrations->int_id)->where('website_id', WEBSITE_ID)->first();

        if ($integrationsData != null) {
            $integrationsData->data = json_decode($integrationsData->data, true);
        }

        // dd(view('admin.' . $this->data['route'] . '.' . $integrations->code, ['integrationsData' => $integrationsData, ...$this->data]));
        return view('admin.' . $this->data['route'] . '.' . $integrations->code, ['integrationsData' => $integrationsData, ...$this->data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Integrations $integrations)
    {
        $expectedFields = [
            'status', 
            'code', 
            // 'color', 
            // 'max', 
            // 'character', 
            // 'speed', 
            // 'follow', 
            'whatsapp_number', 
            // 'prefilled', 
            'name', 
            // 'logo', 
            'position'
        ];

        $validationRules = [];
        foreach ($expectedFields as $field) {
            $validationRules['data.' . $field] = 'sometimes|required';
        }
        $request->validate($validationRules, [
            'data.*.required' => 'This field is required.',
        ]);
        
        // dd($request->data['status']); //0

        // $integrationsData = IntegrationsData::whereHas('integrations_data_integration', function ($query) use ($integrations) {
        //     $query->where('code', $integrations->code);
        // })->where('website_id', WEBSITE_ID)->first();
        // $integrationMain = Integrations::where('int_id', $integrations->int_id)->first();
      
        $integrationsData = IntegrationsData::where('int_id',$integrations->int_id)->where('website_id', WEBSITE_ID)->first();

        if ($integrationsData == null) {
            IntegrationsData::create([
                'website_id' => WEBSITE_ID,
                'int_id' => $integrations->int_id,
                'data' => json_encode($request->data),
            ]);
        } else {
            if ($integrationsData == null) {
                IntegrationsData::create([
                    'website_id' => WEBSITE_ID,
                    'int_id' => $integrations->int_id,
                    'data' => json_encode($request->data),
                ]);
            } else {
                if (isset($request->data['status']) && ($request->data['status'] == "0" || $request->data['status'] == 0)) {
                    $integrationsData->update([
                        'website_id' => WEBSITE_ID,
                        'int_id' => $integrations->int_id,
                        'data' => json_encode([]),
                    ]);
                } else {
                    $integrationsData->update([
                        'website_id' => WEBSITE_ID,
                        'int_id' => $integrations->int_id,
                        'data' => json_encode($request->data),
                    ]);
                }
            }
        }

        return redirect()->route('admin.' . $this->data['route'] . '.index')->with('success', 'Integrations Edited Successfully!');
    }

    public function editModal(Request $request) {
        
        $int_id = $request->id;
        $integration = IntegrationsData::with('integrations_data_integration')->where('int_id', $int_id)->first();
        $integrationsData = IntegrationsData::with('integrations_data_integration')->where('int_id', $int_id)->first();
        // if ($integrationsData != null) {
        //     $integrationsData->data = json_decode($integrationsData->data, true);
        // }
        $keys = [
            "status" => "",
            "color" => "",
            "max" => "",
            "character" => "",
            "speed" => "",
            "follow" => ""
        ];
        if ($integrationsData) {
            $decoded = json_decode($integrationsData->data, true);
            $integrationsData->data = is_array($decoded) ? $decoded : $keys;
        } else {
            $integrationsData = new \stdClass();
            $integrationsData->data = $keys;
        }

        $integration_name = isset($integration->integrations_data_integration) ? $integration->integrations_data_integration->int_name : null;

        if($integration_name == "Whatsapp Chat"){
            $view = view('admin.integrations.edit_wp', compact('integration','integrationsData','int_id'));
            $htmls = $view->render();
            return response()->json(['status' => '1','type' => 'Whatsapp', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls], 'integration' => $integration]);
        }else{
            $view = view('admin.integrations.edit_other', compact('integration','integrationsData','int_id'));
            $htmls = $view->render();
            return response()->json(['status' => '1','type' => 'Subscription', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls], 'integration' => $integration]);
        }
        // if ($integration_name == "Whatsapp Chat") {
        //     $view = view('admin.integrations.edit_service_subscription_modal', compact('refill_services','service', 'categories', 'serviceInfo', 'providers', 'api_details', 'refill_details', 'services','providerCurrency'));
        //     $htmls = $view->render();
        //     return response()->json(['status' => '1','type' => 'Subscription', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls], 'serviceInfo' => $serviceInfo]);
        // } else {
        //     $view = view('admin.integrations.edit_service_modal', compact('refill_services','service','categories', 'serviceInfo', 'providers', 'api_details', 'refill_details', 'services','providerCurrency'));
        //     $htmls = $view->render();
        //     return response()->json(['status' => '1','type' => 'Service', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls, 'service' => $service, 'serviceInfo' => $serviceInfo]]);
        // }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Integrations $integrations)
    {
        // Leave it empty for now
    }
}
