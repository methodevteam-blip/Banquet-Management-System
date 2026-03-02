<li class="nav-item dropdown">
    <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-bell"></i>
        <span class="badge bg-primary badge-number">0</span> <!-- Badge count -->
    </a>

    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
        <li class="dropdown-header">
            You have <span id="notification-count">0</span> new notifications
            <a href="{{ route('admin.online-booking') }}">
                <span class="badge rounded-pill bg-primary p-2 ms-2">View all</span>
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <div id="notification-list" style="max-height: 335px; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #888 #f1f1f1;"></div> <!-- Dynamic notifications here -->
        <li class="dropdown-footer">
            <a href="{{ route('admin.online-booking') }}">Show all notifications</a>
        </li>
    </ul>
</li>


<script>
   $(document).ready(function () {
    function loadNotifications() {
        $.ajax({
            url: "{{ route('notifications.pending') }}", 
            type: "GET",
            dataType: "json",
            success: function (data) {
                let notificationList = $("#notification-list");
                let notificationBadge = $(".badge-number");
                let notificationCount = $("#notification-count");

                notificationList.empty(); // Clear old notifications

                if (data.length > 0) {
                    notificationBadge.text(data.length).show(); // Update badge count
                    notificationCount.text(data.length);

                    $.each(data, function (index, booking) {
                        let portions = Array.isArray(booking.portion) ? booking.portion.join(", ") : booking.portion;

                        notificationList.append(`
                            <li class="notification-item">
                                <i class="bi bi-exclamation-circle text-warning"></i>
                                <div>
                                    <h4>New Booking #${booking.id}</h4>
                                    <p><strong>Name:</strong> ${booking.form_name}</p>
                                    <p><strong>Phone:</strong> ${booking.form_phone}</p>
                                    <p><strong>Event Date:</strong> ${booking.event_datetime}</p>
                                    <p><strong>Portion:</strong> ${portions}</p>
                                    <p><small>${new Date(booking.created_at).toLocaleString()}</small></p>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        `);
                    });
                } else {
                    notificationBadge.hide(); // Hide badge if no notifications
                    notificationList.append(`<li class="dropdown-header">No new notifications</li>`);
                }
            },
            error: function () {
                console.error("Error fetching notifications!");
            }
        });
    }

    loadNotifications(); // Load on page load
    setInterval(loadNotifications, 10000); // Refresh every 10 sec
});

</script>