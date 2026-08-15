<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — MCC Alumni Tracker</title>

    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/v4-shims.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/_all-skins.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/style-main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/admin-navy.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/custom_modal.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
    @stack('styles')
</head>

<body class="hold-transition skin-blue sidebar-mini {{ auth('admin')->user()?->toggle_sidebar ? 'sidebar-collapse' : '' }}">
    <div class="wrapper">
        @include('admin.partials.navbar')
        @include('admin.partials.sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    @yield('heading', 'Dashboard')
                    <small>@yield('subheading')</small>
                </h1>
                @hasSection('breadcrumb')
                    <ol class="breadcrumb">@yield('breadcrumb')</ol>
                @endif
            </section>

            <section class="content">
                @include('admin.partials.alerts')
                @yield('content')
            </section>
        </div>

        <footer class="main-footer">
            <div class="pull-right hidden-xs"><b>Version</b> 2.0</div>
            <strong>MCC Alumni Tracker</strong> — Madridejos Community College
        </footer>
    </div>

    <script src="{{ asset('assets/bower_components/datepicker/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/bower_components/chart.js/Chart.js') }}"></script>
    <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>

    <script>
        $(function () {
            $('.select2').select2();
            $('.datepicker').datepicker({ format: 'yyyy-mm-dd', autoclose: true });
            $('table.datatable').DataTable({ paging: false, info: false, searching: true });

            // Remember the sidebar state against the admin record.
            $(document).on('click', '.sidebar-toggle', function () {
                $.post('{{ route('admin.profile.sidebar') }}', {
                    _token: '{{ csrf_token() }}',
                    collapsed: !$('body').hasClass('sidebar-collapse')
                });
            });

            // Any form with data-confirm asks first.
            $(document).on('submit', 'form[data-confirm]', function (e) {
                if (!window.confirm($(this).data('confirm'))) e.preventDefault();
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
