@php
    $admin = auth('admin')->user();
    $trash = \App\Http\Controllers\Admin\TrashController::counts();
    $trashTotal = array_sum($trash);
@endphp

<aside class="main-sidebar">
    <section class="sidebar">
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ $admin->avatar_url }}" class="img-circle" alt="Profile photo">
            </div>
            <div class="pull-left info">
                <p>{{ $admin->full_name }}</p>
                <a><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">REPORTS</li>

            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
            </li>
            <li class="{{ request()->routeIs('admin.reports.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.reports.dashboard') }}"><i class="fa fa-bar-chart"></i> <span>Reports Center</span></a>
            </li>

            <li class="treeview {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-file-text"></i> <span>Generate Reports</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.reports.alumni') }}"><i class="fa fa-angle-right"></i> Alumni Report</a></li>
                    <li><a href="{{ route('admin.reports.events') }}"><i class="fa fa-angle-right"></i> Event Participation</a></li>
                    <li><a href="{{ route('admin.reports.surveys') }}"><i class="fa fa-angle-right"></i> Survey Report</a></li>
                    <li><a href="{{ route('admin.reports.analytics') }}"><i class="fa fa-angle-right"></i> Analytics &amp; Membership</a></li>
                </ul>
            </li>

            <li class="header">MANAGE</li>

            <li class="treeview {{ request()->routeIs('admin.alumni.*', 'admin.categories.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-graduation-cap"></i> <span>Alumni</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.alumni.index') }}"><i class="fa fa-angle-right"></i> Manage Alumni</a></li>
                    <li><a href="{{ route('admin.alumni.status') }}"><i class="fa fa-angle-right"></i> Alumni Status</a></li>
                    <li><a href="{{ route('admin.categories.index') }}"><i class="fa fa-angle-right"></i> Category</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.news.*', 'admin.events.*', 'admin.gallery.*', 'admin.jobs.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-newspaper-o"></i> <span>Contents</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.news.index') }}"><i class="fa fa-angle-right"></i> News</a></li>
                    <li><a href="{{ route('admin.events.index') }}"><i class="fa fa-angle-right"></i> Events</a></li>
                    <li><a href="{{ route('admin.gallery.index') }}"><i class="fa fa-angle-right"></i> Gallery</a></li>
                    <li><a href="{{ route('admin.jobs.index') }}"><i class="fa fa-angle-right"></i> Job Offer</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.surveys.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-check-square-o"></i> <span>Survey</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.surveys.index') }}"><i class="fa fa-angle-right"></i> Survey List</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.courses.*', 'admin.batches.*', 'admin.app-versions.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-cogs"></i> <span>Maintenance</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="{{ route('admin.courses.index') }}"><i class="fa fa-angle-right"></i> Courses &amp; Departments</a></li>
                    <li><a href="{{ route('admin.batches.index') }}"><i class="fa fa-angle-right"></i> Batch Years</a></li>
                    <li><a href="{{ route('admin.app-versions.index') }}"><i class="fa fa-angle-right"></i> Mobile App Builds</a></li>
                </ul>
            </li>

            <li class="{{ request()->routeIs('admin.inbox.*') ? 'active' : '' }}">
                <a href="{{ route('admin.inbox.index') }}">
                    <i class="fa fa-envelope"></i> <span>Inbox</span>
                    @if ($unreadContact = \App\Models\ContactQuery::unread()->count())
                        <span class="pull-right-container"><small class="label pull-right bg-yellow">{{ $unreadContact }}</small></span>
                    @endif
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                <a href="{{ route('admin.logs.index') }}"><i class="fa fa-th"></i> <span>Logs</span></a>
            </li>

            <li class="treeview {{ request()->routeIs('admin.trash.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-trash"></i> <span>Trash</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i> &nbsp;
                        <small class="label pull-right bg-red">{{ $trashTotal }}</small>
                    </span>
                </a>
                <ul class="treeview-menu">
                    @foreach (['alumni' => 'Alumni', 'news' => 'News', 'events' => 'Event', 'gallery' => 'Gallery', 'jobs' => 'Job', 'surveys' => 'Survey'] as $key => $label)
                        <li>
                            <a href="{{ route('admin.trash.index', $key) }}">
                                <i class="fa fa-angle-right"></i>
                                <small class="label bg-red">{{ $trash[$key] }}</small> {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
        </ul>
    </section>
</aside>
