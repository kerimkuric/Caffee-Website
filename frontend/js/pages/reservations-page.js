// Customers book and cancel their own tables, admins manage all reservations
const ReservationsPage = {
    rows: [],

    init: function () {
        ReservationsPage.load();

        $("#booking-form").on("submit", function (event) {
            event.preventDefault();
            const form = this;
            RestClient.post("reservations", Utils.formData(form), function () {
                form.reset();
                toastr.success("Table booked. Staff will confirm your reservation.");
                ReservationsPage.load();
            });
        });

        $("#reservations-table")
            .on("click", ".btn-edit", function () {
                Utils.fillForm("#reservation-form", Utils.findById(ReservationsPage.rows, $(this).data("id")));
                $("#reservation-modal").modal("show");
            })
            .on("click", ".btn-cancel", function () {
                if (confirm("Cancel this reservation?")) ReservationsPage.update($(this).data("id"), { status: "cancelled" });
            })
            .on("click", ".btn-delete", function () { ReservationsPage.remove($(this).data("id")); });

        $("#reservation-form").on("submit", function (event) {
            event.preventDefault();
            const data = Utils.formData(this);
            if (!Auth.isAdmin()) delete data.status;
            ReservationsPage.update(data.id, data);
        });
    },

    load: function () {
        const admin = Auth.isAdmin();
        RestClient.get("reservations", function (rows) {
            ReservationsPage.rows = rows;
            const columns = [
                { title: "ID", data: "id" },
                { title: "Date", data: "reservation_date" },
                { title: "Time", data: "reservation_time", render: function (time) { return Utils.esc(time.slice(0, 5)); } },
                { title: "Guests", data: "party_size" },
                { title: "Notes", data: "notes" },
                { title: "Status", data: "status" },
                { title: "", data: "id", orderable: false, render: function (id, type, row) {
                    const edit = Utils.button("edit", "Edit", id, "btn-secondary");
                    if (admin) return edit + Utils.button("delete", "Delete", id, "btn-outline-danger");
                    return row.status === "cancelled" ? "" : edit + Utils.button("cancel", "Cancel", id, "btn-outline-danger");
                } }
            ];
            if (admin) columns.splice(1, 0, { title: "Guest", data: "user_name" });
            Utils.table("#reservations-table", columns, rows);
        });
    },

    update: function (id, data) {
        RestClient.put("reservations/" + id, data, function (row, message) {
            $("#reservation-modal").modal("hide");
            toastr.success(message);
            ReservationsPage.load();
        });
    },

    remove: function (id) {
        if (!confirm("Delete this reservation?")) return;
        RestClient.delete("reservations/" + id, function (data, message) {
            toastr.success(message);
            ReservationsPage.load();
        });
    }
};
