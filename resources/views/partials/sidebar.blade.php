@php use App\CPU\Helpers; @endphp

<ul class="sidebar-nav" id="sidebar-nav">

    {{-- ================= Dashboard ================= --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : 'collapsed' }}"
           href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>
    </li>

    {{-- ================= Event Estimates ================= --}}
    @if(Helpers::module_permission_check('event_estimates'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/estimates*') ? 'active' : 'collapsed' }}"
           href="{{ route('admin.estimates.index') }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Event Estimates</span>
        </a>
    </li>
    @endif

    {{-- ================= Event Bookings ================= --}}
    @if(Helpers::module_permission_check('event_bookings'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/bookings*') || request()->is('admin/receipt_vouchers*') ? '' : 'collapsed' }}"
           data-bs-target="#event-bookings-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-calendar-check"></i>
            <span>Event Bookings</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="event-bookings-nav" class="nav-content collapse
            {{ request()->is('admin/refund_vouchers*') || request()->is('admin/bookings*') || request()->is('admin/receipt_vouchers*') ? 'show' : '' }}">

            <li>
                <a href="{{ route('admin.bookings.create') }}"
                   class="{{ request()->is('admin/bookings/create') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Add Booking</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.bookings.index') }}"
                   class="{{ request()->is('admin/bookings') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Bookings</span>
                </a>
            </li>
@if(Helpers::module_permission_check('receipt_voucher'))
            <li>
                <a href="{{ route('admin.receipt_vouchers.index') }}"
                   class="{{ request()->is('admin/receipt_vouchers*') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Receipt Vouchers</span>
                </a>
            </li>
 @endif
            <li>
                <a href="{{ route('admin.bookings.complete-event') }}"
                   class="{{ request()->is('admin/bookings/complete-event') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Complete Booking List</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.bookings.shift-event') }}"
                   class="{{ request()->is('admin/bookings/shift-event') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Shift Booking List</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.bookings.cancel-event') }}"
                   class="{{ request()->is('admin/bookings/cancel-event') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Cancel Booking List</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.bookings.customers') }}"
                   class="{{ request()->is('admin/bookings/customers') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Customer List</span>
                </a>
            </li>
@if(Helpers::module_permission_check('refund'))
            <li>
                <a href="{{ route('admin.refund_vouchers.index') }}"
                   class="{{ request()->is('admin/refund_vouchers*') ? 'active' : '' }}">
                    <i class="bi bi-circle"></i><span>Refund Vouchers</span>
                </a>
            </li>
    @endif

        </ul>
    </li>
    @endif

    {{-- ================= Event Calendar ================= --}}
    @if(Helpers::module_permission_check('event_calendar'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/event-date') ? 'active' : 'collapsed' }}"
           href="{{ route('admin.event-date') }}">
            <i class="bi bi-calendar-event"></i>
            <span>Event Calendar</span>
        </a>
    </li>
    @endif

    {{-- ================= Reports ================= --}}
    @if(Helpers::module_permission_check('reports'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/reports*') ? 'active' : 'collapsed' }}"
           data-bs-target="#reports-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Reports</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="reports-nav" class="nav-content collapse {{ request()->is('admin/reports*') ? 'show' : '' }}">
            <li><a href="{{ route('admin.reports.event') }}" class="{{ request()->is('admin/reports/event') ? 'active' : '' }}"><i class="bi bi-circle"></i>Event Report</a></li>
            <li><a href="{{ route('admin.reports.service') }}" class="{{ request()->is('admin/reports/service') ? 'active' : '' }}"><i class="bi bi-circle"></i>Service Report</a></li>
            <li><a href="{{ route('admin.reports.expense') }}" class="{{ request()->is('admin/reports/expense') ? 'active' : '' }}"><i class="bi bi-circle"></i>Expense Report</a></li>
            <li><a href="{{ route('admin.reports.waiters') }}" class="{{ request()->is('admin/reports/waiters') ? 'active' : '' }}"><i class="bi bi-circle"></i>Waiters Report</a></li>
            <li><a href="{{ route('admin.reports.sound') }}" class="{{ request()->is('admin/reports/sound') ? 'active' : '' }}"><i class="bi bi-circle"></i>Sound System Report</a></li>
        </ul>
    </li>
    @endif

    {{-- ================= Banquet Setup ================= --}}
    @if(Helpers::module_permission_check('banquet_setup'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/portions*') || request()->is('admin/service-card*') || request()->is('admin/occasions*') || request()->is('admin/invoice-footer*') ? 'active' : 'collapsed' }}"
           data-bs-target="#banquet-setup-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-building"></i>
            <span>Banquet Setup</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="banquet-setup-nav" class="nav-content collapse
            {{ request()->is('admin/portions*') || request()->is('admin/service-card*') || request()->is('admin/occasions*') || request()->is('admin/invoice-footer*') ? 'show' : '' }}">

            <li><a href="{{ route('admin.portions.index') }}" class="{{ request()->is('admin/portions') ? 'active' : '' }}"><i class="bi bi-circle"></i>Portions</a></li>
            <li><a href="{{ route('admin.service-card.index') }}" class="{{ request()->is('admin/service-card') ? 'active' : '' }}"><i class="bi bi-circle"></i>Service Cards</a></li>
            <li><a href="{{ route('admin.occasions.index') }}" class="{{ request()->is('admin/occasions') ? 'active' : '' }}"><i class="bi bi-circle"></i>Occasions</a></li>
           <li><a href="{{ route('admin.invoice-footer') }}" class="{{ request()->is('admin/invoice-footer') ? 'active' : '' }}"> <i class="bi bi-circle"></i><span>Event Guidelines</span></a></li>
        </ul>
    </li>
    @endif

    {{-- ================= Online Reservations ================= --}}
    @if(Helpers::module_permission_check('online_reservations'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/online-booking') ? 'active' : 'collapsed' }}"
           href="{{ route('admin.online-booking') }}">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>Online Reservations</span>
        </a>
    </li>
    @endif

    {{-- ================= Expenses ================= --}}
    @if(Helpers::module_permission_check('expenses'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/expenses*') ? 'active' : 'collapsed' }}"
           href="{{ route('admin.expenses.index') }}">
            <i class="bi bi-cash-stack"></i>
            <span>Expenses</span>
        </a>
    </li>
    @endif

    {{-- ================= Procurement ================= --}}
    @if(Helpers::module_permission_check('procurement'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/suppliers*') || request()->is('admin/purchases*') || request()->is('admin/products*') || request()->is('admin/purchase_payments*') ? 'active' : 'collapsed' }}"
           data-bs-target="#procurement-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-truck"></i>
            <span>Procurement</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="procurement-nav" class="nav-content collapse
            {{ request()->is('admin/suppliers*') || request()->is('admin/purchases*') || request()->is('admin/products*') || request()->is('admin/purchase_payments*') ? 'show' : '' }}">
            <li><a href="{{ route('admin.products.index') }}" class="{{ request()->is('admin/products') ? 'active' : '' }}"><i class="bi bi-circle"></i>Products</a></li>
            <li><a href="{{ route('admin.suppliers.index') }}" class="{{ request()->is('admin/suppliers') ? 'active' : '' }}"><i class="bi bi-circle"></i>Suppliers</a></li>
            <li><a href="{{ route('admin.purchases.index') }}" class="{{ request()->is('admin/purchases') ? 'active' : '' }}"><i class="bi bi-circle"></i>Purchases</a></li>
            <li><a href="{{ route('admin.purchase_payments.index') }}" class="{{ request()->is('admin/purchase_payments') ? 'active' : '' }}"><i class="bi bi-circle"></i>Purchase Payments</a></li>
        </ul>
    </li>
    @endif

    {{-- ================= Accounting ================= --}}
    @if(Helpers::module_permission_check('accounting'))
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/chart-of-accounts*') || request()->is('admin/opening_balances*') || request()->is('admin/balance-sheet') || request()->is('admin/profit-loss') || request()->is('admin/trial-balance') || request()->is('admin/ledger') || request()->is('admin/journal-entries') ? 'active' : 'collapsed' }}"
           data-bs-target="#coa-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-journal-text"></i>
            <span>Accounting</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="coa-nav" class="nav-content collapse {{ request()->is('admin/chart-of-accounts*') || request()->is('admin/opening_balances*') || request()->is('admin/balance-sheet') || request()->is('admin/profit-loss') || request()->is('admin/trial-balance') || request()->is('admin/ledger') || request()->is('admin/journal-entries') ? 'show' : '' }}">
            <li><a href="{{ route('admin.opening_balances.index') }}" class="{{ request()->is('admin/opening_balances*') ? 'active' : '' }}"><i class="bi bi-circle"></i>Opening Balances</a></li>
            <li><a href="{{ route('admin.chart_of_accounts.index') }}" class="{{ request()->is('admin/chart-of-accounts*') ? 'active' : '' }}"><i class="bi bi-circle"></i>Chart of Accounts</a></li>
            <li><a href="{{ route('admin.journal-entries') }}" class="{{ request()->is('admin/journal-entries') ? 'active' : '' }}"><i class="bi bi-circle"></i>Journal Entries</a></li>
            <li><a href="{{ route('admin.ledger') }}" class="{{ request()->is('admin/ledger') ? 'active' : '' }}"><i class="bi bi-circle"></i>Account Ledger</a></li>
            <li><a href="{{ route('admin.trial-balance') }}" class="{{ request()->is('admin/trial-balance') ? 'active' : '' }}"><i class="bi bi-circle"></i>Trial Balance</a></li>
            <li><a href="{{ route('admin.profit-loss') }}" class="{{ request()->is('admin/profit-loss') ? 'active' : '' }}"><i class="bi bi-circle"></i>Profit & Loss</a></li>
            <li><a href="{{ route('admin.balance-sheet') }}" class="{{ request()->is('admin/balance-sheet') ? 'active' : '' }}"><i class="bi bi-circle"></i>Balance Sheet</a></li>
        </ul>
    </li>
    @endif

    {{-- ================= Access Control (Admin only) ================= --}}
    @if(auth()->user()->role->title == 'Admin')
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/roles*') || request()->is('admin/users*') ? '' : 'collapsed' }}"
           data-bs-toggle="collapse" href="#access-control">
            <i class="bi bi-shield-lock"></i>
            <span>Access Control</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="access-control"
            class="nav-content collapse {{ request()->is('admin/roles*') || request()->is('admin/users*') ? 'show' : '' }}">
            <li><a href="{{ route('admin.roles.index') }}"  class="{{ request()->is('admin/roles*') ? 'active' : '' }}"><i class="bi bi-circle"></i>Roles</a></li>
            <li><a href="{{ route('admin.users.index') }}"  class="{{ request()->is('admin/users*') ? 'active' : '' }}"><i class="bi bi-circle"></i>Users</a></li>
        </ul>
    </li>
    @endif

</ul>
