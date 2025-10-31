@extends('bootstrap.layouts.app')

<style>
    textarea.form-control {
        display: flex;
        align-items: center;
        word-break: break-all;
        font-size: null;
        font-weight: 600;
        font-style: normal;
        color: var(--sidebar_items_text_color) !important;
        background: transparent;
        padding-left: 16px;
        padding-right: 16px;
        padding-top: 8px;
        padding-bottom: 8px;
        margin-right: 20px;
        margin-top: 8px;
        margin-bottom: 8px;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        border-bottom-left-radius: 8px;
        border-bottom-right-radius: 8px;
        border-color: var(--sidebar_items_border_color);
        border-left-width: 0px;
        border-right-width: 0px;
        border-top-width: 0px;
        border-bottom-width: 0px;
        border-style: solid;
        text-decoration: none;
        color: var(--form_group_input_text_color) !important;
    }
    .border-radius-8px{
        border-radius: 8px;
    }
</style>

@section('content')
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>

    <div class="wrapper-content">
        <div class="wrapper-content__header">
        </div>
        <div class="wrapper-content__body">
            <div id="block_76">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
                    <!--begin::Card-->
                    <div class="card">
                        <div class="card-header border-0 pt-5" style="background-color: var(--color-id-112)">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bolder fs-3 mb-1">{{ $ticket->subject }}</span>
                                <hr>
                            </h3>
                        </div>
                        <div class="card-body py-4">
                            <div style="float:left;width:100%;overflow-y: auto;height: 100%;background-color: var(--color-id-112)" class="card-body" id="kt_drawer_chat_messenger_body">
                                <div class="scroll-y me-n5 pe-5" data-kt-element="messages" data-kt-scroll="true"
                                data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                                data-kt-scroll-dependencies="#kt_drawer_chat_messenger_header, #kt_drawer_chat_messenger_footer"
                                data-kt-scroll-wrappers="#kt_drawer_chat_messenger_body" data-kt-scroll-offset="0px">
                                @foreach ($messageList as $message)
                                    @php
                                        $messageTime = \Carbon\Carbon::parse($message->time);
                                    @endphp
                                        @if ($message->client_id != 0)
                                            <div class="d-flex justify-content-end mb-10">
                                                <div class="d-flex flex-column align-items-end">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <div class="me-3">
                                                            <!-- <span class="text-muted fs-7 mb-1">{{ formatChatTime($messageTime) }}</span> -->
                                                            <!-- <a class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">{{ $user->name }}</a> -->
                                                        </div>
                                                    </div>
                                                    <div class="p-1 pl-2 pr-2 text-white bg-primary fw-semibold mw-lg-400px text-end border-radius-8px" data-kt-element="message-text">{!! $message->message !!}</div>
                                                    <span class="text-muted fs-7 mb-1">{{ formatChatTime($messageTime) }}</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex justify-content-start mb-10">
                                                <div class="d-flex flex-column align-items-start">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <div class="ms-3">
                                                            <!-- <a class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Support manager</a> -->
                                                            <!-- <span class="text-muted fs-7 mb-1">{{ formatChatTime($messageTime) }}</span> -->
                                                        </div>
                                                    </div>
                                                    <div class="p-1 pl-2 pr-2 text-white bg-primary fw-semibold mw-lg-400px text-start border-radius-8px" data-kt-element="message-text">{!! $message->message !!}</div>
                                                    <span class="text-muted fs-7 mb-1">{{ formatChatTime($messageTime) }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                </div>
                                <!--end::Messages-->
                            </div>
                            <!--end::Card body-->

                            <div class="card-footer p-0" style="background-color: var(--color-id-112)"
                                id="kt_drawer_chat_messenger_footer">
                                <form action="{{ route('tickets.sendMessage') }}" method="POST">
                                    <!--begin::Input-->
                                    <input type="hidden" name="ticket_id" value="{{ $ticket->ticket_id }}">
                                    <textarea class="form-control form-control-flush mb-3" rows="2" data-kt-element="input" placeholder="Type a message" required name="message"></textarea>
                                    <!--end::Input-->
                                    <!--begin:Toolbar-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Send-->
                                        <button class="btn btn-big-primary" type="submit"
                                            data-kt-element="send">Send</button>
                                        <!--end::Send-->
                                    </div>
                                    <!--end::Toolbar-->
                                </form>
                            </div>
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Card-->
                </div>
            </div>
        </div>
        <!--end::Content container-->
    </div>
@endsection
