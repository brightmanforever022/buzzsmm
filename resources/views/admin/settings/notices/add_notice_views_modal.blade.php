<style>
    .method_item {
        border-bottom: 1px solid #dbe7f2;
    }

    .method_item:last-child {
        border-bottom: 0;
    }
</style>

<div class="form-group">
    <label class="form-label">Notice Views</label>
    <input placeholder="Search by username" class="form-control method_search" value="">
    <div class="my-3" style="border: 1px solid #dbe7f2;border-radius: 10px;">
        @foreach ($views as $view)
            <div data-get="{{ $view['notice_view_id'] }}" class="container method_item">
                <p class="m-1 fs-5">
                    #{{ $view['client_id'] }}: {{ $view['username'] }}
                </p>
            </div>
        @endforeach
    </div>
</div>

<script>
    $(".method_search").keyup(function() {
        var filter = $(this).val();
        count = 0;

        $(".method_item").each(function() {
            if ($(this).text().search(new RegExp(filter, "i")) < 0) {
                $(this).hide();
            } else {
                $(this).show();
                count++;
            }
        });
    });
</script>
