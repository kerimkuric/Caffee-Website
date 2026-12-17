// Contact page: shop location from the external API (OpenStreetMap Nominatim)
const ContactPage = {
    init: function () {
        $("#shop-location-api").text("Looking up the shop on OpenStreetMap…");
        RestClient.get("location", ContactPage.render, function (message) {
            // Only this card shows the failure, the rest of the page keeps working
            $("#shop-location-api").html(`
                <p class="mb-0">Could not load the live map. The shop is at Ferhadija 1, Sarajevo.</p>
                <p class="text-muted mb-0">${Utils.esc(message)}</p>`);
        });

        // Opens the visitor's own email program with the message filled in
        $("#contact-form").on("submit", function (event) {
            event.preventDefault();
            const data = Utils.formData(this);
            location.href = "mailto:" + $(this).data("email")
                + "?subject=" + encodeURIComponent(data.subject)
                + "&body=" + encodeURIComponent(data.message + "\n\n" + data.name);
        });
    },

    render: function (place) {
        $("#shop-location-api").html(`
            <p class="mb-1"><strong>${Utils.esc(place.display_name)}</strong></p>
            <p class="mb-2 text-muted">Source: ${Utils.esc(place.provider)}</p>
            <a class="btn btn-primary btn-sm" href="${Utils.esc(place.map_url)}" target="_blank" rel="noopener">Open map</a>`);
        $("#shop-map").attr("src", place.embed_url);
    }
};
