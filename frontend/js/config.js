// Where the API lives.
// Apache/XAMPP: http://localhost/kod-kere/frontend/ -> http://localhost/kod-kere/backend
// PHP servers:  http://localhost:5500               -> http://localhost:8080
window.KK_API = location.pathname.includes("/frontend/")
    ? location.origin + location.pathname.split("/frontend/")[0] + "/backend"
    : "http://localhost:8080";
