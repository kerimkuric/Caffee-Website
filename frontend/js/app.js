(function () {
    const appEl = document.getElementById("app");

    // page:   object with init(), called every time the view is shown
    // access: "user" = logged in, "admin" = admins only, nothing = everybody
    const routes = {
        "#/home": { view: "home.html" },
        "#/about": { view: "about.html" },
        "#/service": { view: "service.html" },
        "#/menu": { view: "menu.html", page: MenuPage },
        "#/reviews": { view: "reviews.html", page: ReviewsPage },
        "#/contact": { view: "contact.html", page: ContactPage },
        "#/login": { view: "login.html", page: LoginPage },
        "#/register": { view: "register.html", page: RegisterPage },
        "#/reservation": { view: "reservation.html", page: ReservationsPage, access: "user" },
        "#/dashboard": { view: "dashboard.html", page: DashboardPage, access: "user" },
        "#/profile": { view: "profile.html", page: ProfilePage, access: "user" },
        "#/orders": { view: "orders.html", page: OrdersPage, access: "user" },
        "#/products": { view: "products.html", page: ProductsPage, access: "admin" },
        "#/categories": { view: "categories.html", page: CategoriesPage, access: "admin" },
        "#/users": { view: "users.html", page: UsersPage, access: "admin" }
    };

    function currentHash() {
        return routes[location.hash] ? location.hash : "#/home";
    }

    function setActiveNav(hash) {
        $(".navbar-nav .nav-link, .dropdown-item").removeClass("active spa-active");
        const link = $('.navbar-nav a[href="' + hash + '"]').addClass("active spa-active");
        link.closest(".dropdown").find(".dropdown-toggle").addClass("active spa-active");
    }

    // <body class="role-admin|role-customer|role-guest">, spa.css hides the rest
    function showRole(user) {
        $("body").removeClass("role-admin role-customer role-guest")
            .addClass("role-" + (user ? user.role : "guest"));
    }

    // Returns true if the user may open the page, otherwise sends them away
    function checkAccess(route, user) {
        if (route.access && !user) {
            toastr.info("Please log in first.");
            location.hash = "#/login";
            return false;
        }
        if (route.access === "admin" && user.role !== "admin") {
            toastr.error("This page is only available to administrators.");
            location.hash = "#/dashboard";
            return false;
        }
        return true;
    }

    async function loadView() {
        const hash = currentHash();
        const route = routes[hash];
        const user = Auth.getUser();

        showRole(user);
        if (!checkAccess(route, user)) return;

        try {
            const res = await fetch("./views/" + route.view, { cache: "no-cache" });
            if (!res.ok) throw new Error("View not found: " + route.view);
            const html = await res.text();
            if (hash !== currentHash()) return; // the user already clicked something else

            // An open modal leaves its grey background behind when the view changes
            $(".modal-backdrop").remove();
            $("body").removeClass("modal-open").css("padding-right", "");

            appEl.innerHTML = html;
            setActiveNav(hash);
            $("#navbarCollapse").collapse("hide");
            window.scrollTo(0, 0);
            if (route.page) route.page.init();
        } catch (err) {
            appEl.innerHTML = '<div class="container py-5"><div class="alert alert-danger">Failed to load page.</div></div>';
            console.error(err);
        }
    }

    $("#btn-logout").on("click", function (event) {
        event.preventDefault();
        Auth.logout();
    });

    // "Loading" state: while requests run, the page is grey and cannot be clicked twice
    $(document).ajaxStart(function () { $("body").addClass("kk-loading"); });
    $(document).ajaxStop(function () { $("body").removeClass("kk-loading"); });

    window.addEventListener("hashchange", loadView);

    if (!location.hash) location.hash = "#/home";
    else loadView();
})();
