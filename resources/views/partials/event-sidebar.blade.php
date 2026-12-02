<h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
    <span>{{ $event->name }}</span>
</h6>
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.show') ? 'active' : '' }}" href="{{ route('events.show', $event->id) }}">Overview</a></li>
</ul>
<h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
    <span>Reports</span>
</h6>
<ul class="nav flex-column mb-2">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('reports.capacity') ? 'active' : '' }}" href="{{ route('reports.capacity', $event->id) }}">Room capacity</a></li>
</ul>
