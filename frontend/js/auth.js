// Keeps the JWT in localStorage and reads the user from it.
// This only decides what to SHOW. The backend decides what is allowed.
const Auth = {
    KEY: "kodkere_token",

    saveToken: function (token) {
        localStorage.setItem(Auth.KEY, token);
    },

    getToken: function () {
        return localStorage.getItem(Auth.KEY);
    },

    clear: function () {
        localStorage.removeItem(Auth.KEY);
    },

    // Returns { id, email, role } or null if there is no valid token
    getUser: function () {
        const token = Auth.getToken();
        if (!token) return null;
        try {
            // The middle part of a JWT is the payload (Base64url)
            const payload = JSON.parse(atob(token.split(".")[1].replace(/-/g, "+").replace(/_/g, "/")));
            if (payload.exp * 1000 > Date.now()) return payload.user;
        } catch (e) {
            console.warn("Broken token removed");
        }
        Auth.clear();
        return null;
    },

    isAdmin: function () {
        const user = Auth.getUser();
        return user !== null && user.role === "admin";
    },

    logout: function () {
        Auth.clear();
        MenuPage.cart = {};
        toastr.success("You are logged out.");
        location.hash = "#/login";
    }
};
