<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Refill;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class RefillController extends Controller
{
    public function index(Request $request) {
        $access = Session::get('access');  
        $access = json_decode($access);
        $search = $request->search;

        if(isset($access->orders_refills) && $access->orders_refills == 1){
        
        if ($request->ajax()) {
            $candidate_id = $request->candidate_id;
            $refills = Refill::Join('orders', 'orders.order_id', '=','refill.refill_order_id')
                    ->Join('clients', 'clients.client_id', '=', 'refill.refill_client_id')
                    ->leftJoin('services', 'services.service_id', '=', 'refill_service_id')
                    ->where('orders.website_id',WEBSITE_ID)
                    ->where('clients.website_id',WEBSITE_ID)
                    ->where('refill.website_id',WEBSITE_ID)
                    ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('clients.name', 'LIKE', "%$search%")
                            ->orWhereRaw('LOWER(services.service_name) LIKE ?', ["%".strtolower($search)."%"])
                            ->orWhere('orders.order_id', 'LIKE', "%$search%")
                            ->orWhere('refill.refill_mode', 'LIKE', "%$search%")
                            ->orWhere('refill.refill_status', 'LIKE', "%$search%")
                            ->orWhere('refill.refill_created', 'LIKE', "%$search%")
                            ->orWhere('refill.refill_id', 'LIKE', "%$search%");
                        });
                    })
                    ->when(!empty($candidate_id), function ($query) use ($candidate_id) {
                        $query->where('refill.refill_client_id', $candidate_id);
                    })
                    ->orderby('refill.refill_order_id', 'DESC')
                    ->get();

            return DataTables::of($refills)
                ->addColumn('ID', function($row){
                    return (!empty($row->refill_id)) ? $row->refill_id : '';
                })
                ->addColumn('username', function($row){
                    return (!empty($row->username)) ? $row->username : '';
                })
                ->addColumn('order_id', function($row){
                    return (!empty($row->order_id)) ? $row->order_id : '';
                })
                ->addColumn('order_start', function($row){
                    return (!empty($row->order_start)) ? $row->order_start : 0;
                })
                ->addColumn('order_quantity', function($row){
                    return (!empty($row->order_quantity)) ? $row->order_quantity : '';
                })
                ->addColumn('order_remains', function($row){
                    if( $row->order_status == "completed" && substr($row->order_remains, 0,1) == "-" ){
                        return "+".substr($row->order_remains, 1);
                    } else{
                        return $row->order_remains; 
                    } 
                })
                ->addColumn('service', function($row){
                    return (!empty($row->service_id)) ? $row->service_id." ".$row->service_name : '';
                })
                ->addColumn('refill_status', function($row){
                    return (!empty($row->refill_status)) ? ucwords($row->refill_status) : '';
                })
                ->addColumn('refill_created', function($row){
                    return (!empty($row->refill_created)) ? $row->refill_created : '';
                })
                ->addColumn('refill_mode', function($row){
                    $formattedText = str_replace('_', ' ', $row->refill_mode);
                    return ucwords($formattedText);
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary p-0 btn-border-outline dropbtn" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                            <span class="svg-icon svg-icon-5 m-0">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                </svg>
                            </span></a>';
                    
                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px dropdown-content" data-kt-menu="true">';
                    $btn .= '<div class="menu-item px-3 sub-dropdown">';
                    if($row->refill_status == "reject"){
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 refill-order-details-btn" data-id="'. $row->order_id .'">Details</a>';
                    }else{
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3">Change Status</a>';
                        $btn .= '<div class="sub-dropdown-content">';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->refill_id . ',' . $row->order_id . ', \'reject\')" data-id="' . $row->order_id . '" >Reject</a>';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->refill_id . ',' . $row->order_id . ', \'inprogress\')" data-id="' . $row->order_id . '" >In-Progress</a>';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->refill_id . ',' . $row->order_id . ', \'completed\')" data-id="' . $row->order_id . '" >Completed</a>';
                        $btn .= '</div>';
                        
                    }
                    $btn .= '</div>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('paid_order', function ($row) {
                    // dd($row);
                    $btn = '-';
                    if($row->refill_mode == "paid_order"){
                        $btn = "<a href='javascript:void(0);' class='btn btn-sm btn-secondary btn-active-light-primary p-0 btn-border-outline refill-order-details-btn' data-id='" . $row->refill_id . "'>Approve Paid Order</span></a>";
                    }
                    return $btn;
                })
                ->rawColumns(['username','order_id','order_start','order_quantity','order_remains','service','refill_status','refill_created','action','paid_order']) 
                ->make(true);

        }  
        return view('admin.refills.index');
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function referrals(Request $request){

        if ($request->ajax()) {
            $ref_logs =  DB::table('clients')
            ->where('referral_id','!=','')
            ->where('website_id',WEBSITE_ID)
            ->orderby('client_id','DESC')
            ->get();
                
            $ref_logsList = [];
        
            foreach ($ref_logs as $ref_log) {
                $o['client_id']   = $ref_log->client_id;
                
                $reff = DB::table('clients')
                    ->select('username')
                    ->where('affiliate_id',$ref_log->referral_id)
                    ->where('website_id',WEBSITE_ID)
                    ->first();
                $o['affiliate']  = $reff->username;
                $o['referral']   = $ref_log->username ;
                $o['payments']   = $ref_log->referral_payments;
                $o['commission']  = $ref_log->total_commission;
                
                array_push($ref_logsList,$o);

            }

            return DataTables::of($ref_logsList)
                ->addColumn('user_id', function($row){
                    return (!empty($row->client_id)) ? $row->client_id : '';
                })
                ->addColumn('affiliate', function($row){
                    return (!empty($row->affiliate)) ? $row->affiliate : '';
                })
                ->addColumn('referral', function($row){
                    return (!empty($row->referral)) ? $row->referral : '';
                })
                ->addColumn('payments', function($row){
                    return (!empty($row->payments)) ? $row->payments : '';
                })
                ->addColumn('commission', function($row){
                    return (!empty($row->username)) ? $row->commission : '';
                })
                ->make(true);

            
        }

        return view('admin.affiliates.referrals');
        
    }

    public function payouts(Request $request){

        if ($request->ajax()) {
           
            $payouts = Payout::select('payouts.*', 'clients.username')
                    ->join("clients","clients.client_id","=","payouts.client_id")
                    ->where("payouts.website_id",WEBSITE_ID)
                    ->orderby('payouts.updated', 'DESC')
                    ->get();

            return DataTables::of($payouts)
                ->addColumn('user_id', function($row){
                    return (!empty($row->client_id)) ? $row->client_id : '';
                })
                ->addColumn('username', function($row){
                    return (!empty($row->username)) ? $row->username : '';
                })
                ->addColumn('payout_amount', function($row){
                    return (!empty($row->payout_amount)) ? $row->payout_amount : '';
                })
                ->addColumn('created', function($row){
                    return (!empty($row->created)) ? $row->created : '';
                })
                ->addColumn('updated', function($row){
                    return (!empty($row->updated)) ? $row->updated : '';
                })
                ->addColumn('status', function($row){
                    return (!empty($row->status)) ? ucfirst($row->status) : '';
                })
                ->addColumn('mode', function($row){
                    return (!empty($row->mode)) ? ucfirst($row->mode) : '';
                })
                ->addColumn('action', function($row){
                    $html = "";
                    if($row->status == "pendnig"){

                       $html .= '<a class="btn btn-danger btn-sm" href="'.url('admin/affiliates/paystatus/approved/'.$row->payout_id).'">Approve</a>';
                       $html .= '<a class="btn btn-danger btn-sm" href="'.url('admin/affiliates/paystatus/rejected/'.$row->payout_id).'">Reject</a>';
                    
                    }
                    return $html;
                    
                })
                ->rawColumns(['action'])
                ->make(true);

            
        }

        return view('admin.affiliates.payouts');
        
    }

    public function AffiliatesStatus($id){   

        $user = User::where('client_id',$id)->where('website_id',WEBSITE_ID)->first();
        
        if ($user->affiliate_status == "0"){
          $status1 = "1" ;
        }else{
          $status1 = "0" ;
        }

        $update =  User::where('client_id',$id)->where('website_id',WEBSITE_ID)->update([
          'affiliate_status' => $status1
        ]); 
    
        return redirect()->route('admin.affiliates');
      }

      public function AffiliatespayStatus($id){   

        $user = User::where('client_id',$id)->where('website_id',WEBSITE_ID)->first();

        if ($user->affiliate_status == "0"){
          $status1 = 1 ;
        }else{
          $status1 = 0 ;
        }

        $update =  User::where('client_id',$id)->where('website_id',WEBSITE_ID)->update([
          'affiliate_status' => $status1
        ]); 
    
        return redirect()->route('affiliates');
    }

    public function paystatus($paystatus, $id){
        if ($paystatus == "approved"){
            $status1 = 'approved' ;
               
          $payout = DB::table('payouts')->where('payout_id',$id)->where('website_id',WEBSITE_ID)->first();
          $update =  DB::table('payouts')->where('payout_id',$id)->where('website_id',WEBSITE_ID)->update([
            'status' => $status1,
            'updated' => date("Y-m-d H:i:s")
          ]); 
          
          $user = DB::table('clients')->where('client_id',$payout->client_id)->where('website_id',WEBSITE_ID)->first();
          $update2 =  DB::table('clients')->where('client_id',$payout->client_id)->where('website_id',WEBSITE_ID)->update([
            'balance' => $user->balance + $payout->payout_amount,
          ]); 
      
         return redirect()->route('admin.affiliates.payouts');
          }else{
            $status1 = 'rejected' ;
                     
          $payout = DB::table('payouts')->where('payout_id',$id)->where('website_id',WEBSITE_ID)->first();
          $update =  DB::table('payouts')->where('payout_id',$id)->where('website_id',WEBSITE_ID)->update([
            'status' => $status1,
            'updated' => date("Y-m-d H:i:s")
          ]); 
      
          return redirect()->route('admin.affiliates.payouts');
          }
    }
}
