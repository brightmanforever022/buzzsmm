<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tickets;
use App\Models\TicketReply;
use App\Models\ClientReport;
use App\Models\Pages;
use App\Models\Setting;
use App\Services\EmailService;

class TicketController extends Controller

{
    private EmailService $emailService;

    /**
     * Create a new controller instance.
     *
     * @param EmailService $emailService
     * @return void
     */
    public function __construct(EmailService $emailService)
    {
        $this->middleware('auth');

        $this->emailService = $emailService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if (Auth::guard('web')->check()) {

            $user =  Auth::guard('web')->user();

            $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
            
            if ($generalSettings->ticket_system == 1) {
                return redirect()->route('neworder');
            }

            $tickets = Tickets::where("client_id", $user->client_id)
                ->where("website_id", WEBSITE_ID)
                ->orderBy("lastupdate_time", "desc")
                ->get();

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', "tickets")
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();

            $settings = $generalSettings;

            if ($settings->site_theme) {
                return view($settings->site_theme . '.tickets', compact('tickets', 'pageContent', 'settings'));
            } else {
                return view('tickets', compact('tickets', 'pageContent', 'settings'));
            }
        } else {
            return redirect('login');
        }
    }

    public function chat($id)
    {

        $user =  Auth::guard('web')->user();

        Tickets::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update(["support_new" => 1]);

        $messageList = TicketReply::where("ticket_id", $id)->where("website_id", WEBSITE_ID)->orderBy("id", "ASC")->get();

        $ticket = Tickets::where("ticket_id", $id)
            ->where("website_id", WEBSITE_ID)
            ->first();
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if ($settings->site_theme) {
            return view($settings->site_theme . '.chat', compact("messageList", "ticket", "user", "settings"));
        } else {
            return view('chat', compact("messageList", "ticket", "user", "settings"));
        }
    }

    public function sendMessage(Request $request)
    {

        $user =  Auth::guard('web')->user();
        Tickets::where("ticket_id", $request->ticket_id)->where("website_id", WEBSITE_ID)->update(["lastupdate_time" => date("Y.m.d H:i:s"), "status" => "pending", "client_new" => 2]);

        $insertArr = [
            "ticket_id" => $request->ticket_id,
            "message" => $request->message,
            "time" => date("Y-m-d H:i:s"),
            "website_id" => WEBSITE_ID,
            "client_id" => $user->client_id
        ];

        TicketReply::create($insertArr);

        $insertArr = [
            "client_id" => $user->client_id,
            "action" => "Support request answered #" . $request->ticket_id,
            "report_date" => date("Y-m-d H:i:s"),
            "report_ip" => GetIP(),
            "website_id" => WEBSITE_ID
        ];

        ClientReport::create($insertArr);

        return redirect('tickets/chat/' . $request->ticket_id);
    }

    public function create()
    {
        return view('user.tickets.create');
    }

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

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required',
            //'attachment' => 'required|image|max:2048',
        ]);

        $user =  Auth::guard('web')->user();

        $totalOpenTickets = Tickets::where("website_id", WEBSITE_ID)->where("client_id", $user->client_id)->where('status', '!=', 'closed')->count();

        $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();

        $maxNumberOfTicketsAllowed = $generalSettings->max_open_tickets;

        if (!($maxNumberOfTicketsAllowed > $totalOpenTickets)) {
            return redirect()->back()->with('error', "Oops! You've reached the maximum limit for ticket creation. Please try again later.");
        }

        $now_ticket_id = 1;

        $last_ticket = Tickets::where('website_id', WEBSITE_ID)->orderBy('ticket_id', 'DESC')->first();
        if (!empty($last_ticket)) {
            $now_ticket_id = $last_ticket->ticket_id + 1;
        }

        //$file = $request->file('attachment');
        //$file_name = $this->uploadImage($file);

        $file_name = '';

        $ticket = new Tickets();
        $ticket->website_id = WEBSITE_ID;
        $ticket->ticket_id = $now_ticket_id;
        $ticket->client_id = $user->client_id;
        $ticket->subject = htmlspecialchars($request->subject);
        $ticket->support_new = 2;
        $ticket->client_new = 1;
        $ticket->ticket_preview_image = $file_name;
        $ticket->time = date("Y-m-d H:i:s");
        $ticket->lastupdate_time = date("Y-m-d H:i:s");
        $ticket->save();

        $ticket_reply = new TicketReply();
        $ticket_reply->website_id = WEBSITE_ID;
        $ticket_reply->ticket_id = $now_ticket_id;
        $ticket_reply->client_id = $user->client_id;
        $ticket_reply->support = 1;
        $ticket_reply->message = htmlspecialchars($request->message);
        $ticket_reply->time = date("Y-m-d H:i:s");
        $ticket_reply->save();


        // after new ticket creation send mail to admin

        if ($generalSettings->alert_newticket == 2) {
            // send ticket details mail
            $data = [
                'email_to' => $generalSettings->admin_mail,
                'from_email' => $generalSettings->smtp_user,
                'from_name' => config('app.name'),
                'reply_to_email' => $user->email,
                'reply_to_name' => $user->username,
                'subject' => 'New Ticket Created by @' . $user->username,
                'email_template' => 'ticketDetails',
                'content' => [
                    "id" => $ticket->ticket_id,
                    "member" => $user->username,
                    "topic" => $ticket->subject,
                    "message" => $ticket_reply->message,
                    "date" => $ticket_reply->time,
                    "site_name" => config('app.name')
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

        // send sms to admin
        sendSMSToAdmin($generalSettings->admin_telephone, "New Ticket Created");

        return redirect()->route('tickets')->with('success', 'Ticket Added Successfully!');
    }

    function searchTickets(Request $request)
    {
        $search_query = (!empty($request->search_query)) ? $request->search_query : '';
        $user =  Auth::guard('web')->user();
        $tickets = Tickets::where('client_id', $user->client_id)
            ->where('website_id', WEBSITE_ID)
            ->where(function($query) use ($search_query) {
                $query->where('subject', 'like', '%' . $search_query . '%')
                    ->orWhere('status', 'like', '%' . $search_query . '%')
                    ->orWhere('lastupdate_time', 'like', '%' . $search_query . '%');
            })
            ->orderBy('lastupdate_time', 'desc')
            ->get();
      
        return response()->json(['data' => $tickets, 'success' => true]);
    }
}