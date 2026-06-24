<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/vendor.js?v=1') }}"></script>

@yield('vendor-scripts')
@yield('datatable-scripts')

@stack('scripts_lib')

<script src="{{ asset('assets/js/ValidationMessage.js?v=1') }}"></script>

@if(!request()->routeIs('projects.chat'))
    <script src="{{ asset('assets/js/scripts.js?v=1') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/Jspanel.js?v=1') }}"></script>
@endif

<script type="text/javascript">
    $(document).ready(function () {
        $('#btnsearch2').on('click', function() {
            var keywords = $('#keywords2').val();
            window.location.href = "{{ url('supplier/stocks/Search_page') }}?keywords=" + keywords;
        });

        $('#btnsearch').on('click', function() {
            var keywords = $('#keywords').val();
            window.location.href = "{{ url('supplier/stocks/Search_page') }}?keywords=" + keywords;
        });

        @foreach (session('flash_notification', collect())->toArray() as $message)
            var titlepage = $('title').text();
            @if ($message['level'] == 'danger')
                toastr.error('{{ $message['message'] }}', titlepage, {
                    "showMethod": "slideDown",
                    "hideMethod": "slideUp",
                    timeOut: 5000,
                    "progressBar": true
                });
            @else
                toastr.success('{{ $message['message'] }}', titlepage, {
                    "showMethod": "slideDown",
                    "hideMethod": "slideUp",
                    timeOut: 5000,
                    "progressBar": true
                });
            @endif
        @endforeach

        $.ajaxSetup({
            beforeSend: function(xhr, settings) {
                if (settings.type == 'POST' || settings.type == 'PUT' || settings.type == 'DELETE') {
                    function getCookie(name) {
                        var cookieValue = null;
                        if (document.cookie && document.cookie != '') {
                            var cookies = document.cookie.split(';');
                            for (var i = 0; i < cookies.length; i++) {
                                var cookie = jQuery.trim(cookies[i]);
                                if (cookie.substring(0, name.length + 1) == (name + '=')) {
                                    cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                                    break;
                                }
                            }
                        }
                        return cookieValue;
                    }

                    if (!(/^http:.*/.test(settings.url) || /^https:.*/.test(settings.url))) {
                        xhr.setRequestHeader("X-CSRFToken", getCookie('csrftoken'));
                    }
                }
            }
        });

        $('#flash-overlay-modal').modal();
    });
</script>

@yield('page-scripts')
@stack('scripts')