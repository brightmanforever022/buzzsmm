<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clients;
use App\Models\Setting;
use App\Models\TicketReply;
use App\Models\Tickets;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;

class TicketController extends Controller
{
    private EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->tickets) && $access->tickets == 1){
            if ($request->ajax()) {
                $search = $request->search;
                // $currency = current_currency();
                // $currency_symbol = $currency->currency_symbol;
                // $currency_value = $currency->currency_value;

                $data = Tickets::select('*')
                    ->where('clients.website_id', WEBSITE_ID)
                    ->join('clients', 'clients.client_id', '=', TICKET_TABLE . '.client_id')
                    ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('clients.name', 'LIKE', "%$search%")
                            ->orWhere('ticket_id', 'LIKE', "%$search%")
                            ->orWhere('status', 'LIKE', "%$search%")
                            ->orWhere('subject', 'LIKE', "%$search%");
                        });
                    })
                    // ->orderBy('ticket_id', 'desc')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('time', function ($row) {
                        return date('Y-m-d H:i:s', strtotime($row->time));
                    })
                    ->addColumn('subject', function ($row) {
                        $htmls = '<a href="' . route('admin.tickets.read_ticket', ['ticket_id' => $row->ticket_id]) . '">';
                        if ($row->client_new == 2) {
                            $htmls .= '<b>' . $row->subject . '</b>';
                        } else {
                            $htmls .= $row->subject;
                        }
                        $htmls .= '</a>';
                        return $htmls;
                    })
                    ->addColumn('lastupdate_time', function ($row) {
                        return date('Y-m-d H:i:s', strtotime($row->lastupdate_time));
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                        <span class="svg-icon svg-icon-5 m-0">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                                                </svg>
                                                            </span></a>';
                        $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                        if ($row->client_new == 1) {
                            $btn .= '<div class="menu-item px-3">';
                            $btn .= '<a href="javascript:void(0);" class="menu-link px-3 change-ticket-data-btn" data-action="unread" data-id="' . $row->primary_ticket_id . '">Mark as Unread</a>';
                            $btn .= '</div>';
                        }
                        $btn .= '<div class="menu-item px-3">';
                        if ($row->canmessage == 2) {
                            $btn .= '<a href="javascript:void(0);" class="menu-link px-3 change-ticket-data-btn" data-action="lock" data-id="' . $row->primary_ticket_id . '">Lock support request</a>';
                        } else {
                            $btn .= '<a href="javascript:void(0);" class="menu-link px-3 change-ticket-data-btn" data-action="unlock" data-id="' . $row->primary_ticket_id . '">Unlock support request</a>';
                        }
                        $btn .= '</div>';
                        if ($row->status != 'closed') {
                            $btn .= '<div class="menu-item px-3">';
                            $btn .= '<a href="javascript:void(0);" class="menu-link px-3 change-ticket-data-btn" data-action="close" data-id="' . $row->primary_ticket_id . '">Close support request</a>';
                            $btn .= '</div>';
                        }
                        $btn .= '</div>';
                        return $btn;
                    })
                    ->rawColumns(['action', 'subject', 'time', 'lastupdate_time'])
                    ->make(true);
            }
            return view('admin.tickets.index');
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function store(Request $request)
    {
        $postdata = $request->post();
        $username = $postdata['username'];
        $subject = $postdata['subject'];
        $message = $postdata['message'];
        $now_ticket_id = 1;

        $last_ticket = Tickets::where('website_id', WEBSITE_ID)->orderBy('ticket_id', 'DESC')->first();
        if (!empty($last_ticket)) {
            $now_ticket_id = $last_ticket->ticket_id + 1;
        }

        $userDetail = Clients::where(['username' => $username, 'website_id' => WEBSITE_ID])->first();
        if (empty($userDetail)) {
            return response()->json(['status' => '0', 'message' => Lang::get('auth.user_not_found')]);
        }

        $ticket = new Tickets();
        $ticket->website_id = WEBSITE_ID;
        $ticket->ticket_id = $now_ticket_id;
        $ticket->client_id = $userDetail->client_id;
        $ticket->subject = htmlspecialchars($subject);
        $ticket->support_new = 2;
        $ticket->client_new = 1;
        $ticket->time = date("Y-m-d H:i:s");
        $ticket->lastupdate_time = date("Y-m-d H:i:s");
        $ticket->save();
        $ticket_id = $now_ticket_id;

        $ticket_reply = new TicketReply();
        $ticket_reply->website_id = WEBSITE_ID;
        $ticket_reply->ticket_id = $ticket_id;
        $ticket_reply->client_id = $userDetail->client_id;
        $ticket_reply->support = 2;
        $ticket_reply->message = htmlspecialchars($message);
        $ticket_reply->time = date("Y-m-d H:i:s");
        $ticket_reply->save();
        return response()->json(['status' => '1', 'message' => Lang::get('lang.ticket_created')]);
    }

    public function read_ticket($ticket_id = '0')
    {
        $ticket = Tickets::where(['ticket_id' => $ticket_id, 'website_id' => WEBSITE_ID])->first();
        $client_id = $ticket->client_id;
        $client = Clients::where('client_id', $client_id)->first();
        if (!empty($ticket)) {
            $ticket->client_new = 1;
            $ticket->save();

            $ticketMessages = TicketReply::select(TICKET_REPLY_TABLE . '.*', 'ticket_table.subject', 'ticket_table.client_new', 'ticket_table.status', 'ticket_table.canmessage', 'ticket_table.client_id', 'client_table.username')
                ->where([TICKET_REPLY_TABLE . '.ticket_id' => $ticket_id, TICKET_REPLY_TABLE . '.website_id' => WEBSITE_ID, 'ticket_table.website_id' => WEBSITE_ID, 'client_table.website_id' => WEBSITE_ID])
                ->join(TICKET_TABLE . ' as ticket_table', 'ticket_table.ticket_id', '=', TICKET_REPLY_TABLE . '.ticket_id')
                ->join(CLIENT_TABLE . ' as client_table', 'client_table.client_id', '=', 'ticket_table.client_id')
                ->orderBy(TICKET_REPLY_TABLE . '.ticket_id', 'desc')
                ->get();
            return view('admin.tickets.read', compact('ticketMessages', 'ticket', 'client'));
        }
        return redirect()->route('admin.tickets');
    }

    public function read_ticket_post(Request $request)
    {
        // dump($request->all());
        $postdata = $request->post();
        // dd($postdata);
        $ticket_id = $postdata['ticket_id'];

        // $message = htmlspecialchars($postdata["message"]);
        $ticket = Tickets::where(['primary_ticket_id' => $ticket_id, 'website_id' => WEBSITE_ID])->first();
        $message = $postdata["message"];
        // dd($message);
        if (!empty($ticket)) {
            if (strlen($message) < 3) {
                $errorText = "Message should be at least 3 chracters.";
                return response()->back()->with(['status' => '0', 'message' => $errorText]);
            } else {
                $ticket->canmessage = 2;
                $ticket->status = 'answered';
                $ticket->lastupdate_time = date("Y-m-d H:i:s");
                $ticket->support_new = 2;
                $ticket->save();

                $ticket_reply = new TicketReply();
                $ticket_reply->ticket_id = $ticket->ticket_id;
                $ticket_reply->time = date("Y-m-d H:i:s");
                $ticket_reply->support = '2';
                $ticket_reply->message = $message;
                $ticket_reply->client_id = '0';
                $ticket_reply->website_id = WEBSITE_ID;
                $ticket_reply->save();


                $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
                $user = Clients::where('website_id', WEBSITE_ID)->where('client_id', $ticket->client_id)->first();

                if ($generalSettings->alert_newticket == 2) {
                    // send client ticket reply mail
                    $data = [
                        'email_to' => $user->email,
                        'from_email' => $generalSettings->smtp_user,
                        'from_name' => config('app.name'),
                        'reply_to_email' => $generalSettings->smtp_user,
                        'reply_to_name' => config('app.name'),
                        'subject' => 'Ticket Reply From Admin',
                        'email_template' => 'ticketReply',
                        'content' => [
                            "ticket_id" => $ticket_reply->ticket_id,
                            "ticket_subject" => $ticket->subject,
                            "admin_message" => $ticket_reply->message
                        ],
                    ];
                    $smtpConfig = [
                        "host"  => $generalSettings->smtp_server,
                        "port"  => $generalSettings->smtp_port,
                        "username"  => $generalSettings->smtp_user,
                        "password"  => $generalSettings->smtp_pass,
                        "encryption" => $generalSettings->smtp_protocol,
                    ];
                    $this->emailService->sendEmail($data, $smtpConfig);
                }

                return redirect()->route('admin.tickets.read_ticket', ['ticket_id' => $ticket_id]);
            }
        }
        return redirect()->back()->with(['status' => '0', 'message' => Lang::get('lang.ticket_not_found')]);
    }

    public function change_ticket_data(Request $request)
    {
        $postdata = $request->post();
        $action = $postdata['action'];
        $ticket_id = $postdata['id'];

        $ticket = Tickets::where(['primary_ticket_id' => $ticket_id, 'website_id' => WEBSITE_ID])->first();
        if (empty($ticket)) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.ticket_not_found')]);
        }

        if ($action == 'lock') {
            if (!empty($ticket)) {
                $ticket->canmessage = 1;
                $ticket->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.ticket_lock_success')]);
            }
        }
        if ($action == 'unlock') {
            if (!empty($ticket)) {
                $ticket->canmessage = 2;
                $ticket->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.ticket_unlock_success')]);
            }
        }
        if ($action == 'unread') {
            if (!empty($ticket)) {
                $ticket->client_new = 2;
                $ticket->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.ticket_unread_success')]);
            }
        }
        if ($action == 'close') {
            if (!empty($ticket)) {
                $ticket->status = 'closed';
                $ticket->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.ticket_closed_success')]);
            }
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.invalid_action')]);
    }

    public function getTicketMessage($id) {
        $message = TicketReply::find($id);
        if ($message) {
            return response()->json(['success' => true, 'data' => $message]);
        }
        return response()->json(['success' => false, 'message' => 'Message not found'], 404);
    }

    public function updateMessage(Request $request, $id)
    {
        $message = TicketReply::find($id);
        if ($message) {
            $message->message = $request->message;
            $message->save();
            return response()->json(['success' => true, 'message' => 'Message updated.']);
        }
        return response()->json(['success' => false, 'message' => 'Message not found.'], 404);
    }

    public function DeleteTicketMessage($id) {
        $ticket = TicketReply::find($id);

        if($ticket){
            $ticket->delete();
            return response()->json(['success' => true, 'message' => 'Deleted successfully.'], 200);
        }else{
            return response()->json(['success' => false, 'message' => 'Message not found.'], 404);
        }
    }   
}
