<html lang="en">
<head>
    <title>stock management system</title>
</head>
<body>
    <div id="loginbox">
        <h1>login</h1>
        <input type="text" id="login_user" placeholder='username'>
        <input type="password" id="login_pass" placeholder='password'>
        <button onClick="login()">login</button>
        <p id="login_msg"></p>

        <hr/>

        <h2>Signup</h2>
        <input type="text" id="signup_user" placeholder='username'>
        <input type="password" id="signup_pass" placeholder='password'>
        <button onClick="signup()">signup</button>
        <p id="signup_msg"></p>
    </div>

    <div id="app" style="display:none;">
        <h3>welcome</h3>
        <button onClick="logout()">logout</button>

        <hr>

        <!-- add stock -->
        <h3>add stock</h3>

        <input type="text" id="product" placeholder="product">
        <input type="text" id="qty" placeholder="quantity">
        <input type="text" id="price" placeholder="price">

        <button onClick="addStock()">add stock</button>

        <hr/>
        <h3>list stock</h3>
        <p><small>Use the <strong>ID</strong> from this table for stock in / stock out below.</small></p>
        <button onClick="getStocks()">Refresh List</button>
        <div id="list"></div>

        <hr/>
        <!-- stockin -->
        <h3>add stockin</h3>

        <input type="number" id="in_id" placeholder="stock id (from list)" min="1">
        <input type="number" id="in_qty" placeholder="quantity to add" min="1">
        <input type="date" id="in_date">

        <button onClick="StockIn()">add stockin</button>
        <p id="stockin_msg"></p>

        <hr/>
        <!-- stockout -->
        <h3>add stockout</h3>

        <input type="number" id="out_id" placeholder="stock id (from list)" min="1">
        <input type="number" id="out_qty" placeholder="quantity to remove" min="1">
        <input type="date" id="out_date">

        <button onClick="StockOut()">add stockout</button>
        <p id="stockout_msg"></p>
    </div>
    
     <script>
const Api = "http://127.0.0.1:8000/api";

const loginBox = document.getElementById("loginbox");
const app = document.getElementById("app");
const login_msg = document.getElementById("login_msg");
const signup_msg = document.getElementById("signup_msg");
const list = document.getElementById("list");
const stockin_msg = document.getElementById("stockin_msg");
const stockout_msg = document.getElementById("stockout_msg");

function get(id) {
    return document.getElementById(id).value;
}

function today() {
    return new Date().toISOString().slice(0, 10);
}

function setDefaultDates() {
    document.getElementById("in_date").value = today();
    document.getElementById("out_date").value = today();
}

function readStockForm(idField, qtyField, dateField) {
    const stock_id = parseInt(get(idField), 10);
    const quantity = parseInt(get(qtyField), 10);
    const date = get(dateField);

    if (!stock_id || isNaN(stock_id)) {
        throw new Error("Enter a valid stock ID (see list above).");
    }
    if (!quantity || isNaN(quantity) || quantity < 1) {
        throw new Error("Enter a valid quantity (1 or more).");
    }
    if (!date) {
        throw new Error("Pick a date.");
    }

    return { stock_id, quantity, date };
}

function showMsg(el, text, ok) {
    el.style.color = ok ? "green" : "red";
    el.innerText = text;
}

async function request(url, method = "GET", data = null) {
    const res = await fetch(Api + url, {
        method: method,
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
        },
        body: data ? JSON.stringify(data) : null
    });

    let body = {};
    const contentType = res.headers.get("content-type");
    if (contentType && contentType.includes("application/json")) {
        body = await res.json();
    }

    if (!res.ok) {
        const msg = body.message
            || (body.errors ? Object.values(body.errors).flat().join(", ") : null)
            || `Request failed (${res.status})`;
        throw new Error(msg);
    }

    return body;
}

/* SIGNUP */
async function signup() {
    try {
        const res = await request("/signup", "POST", {
            username: get("signup_user"),
            password: get("signup_pass")
        });
        signup_msg.style.color = "green";
        signup_msg.innerText = res.message || "Account created";
    } catch (err) {
        signup_msg.style.color = "red";
        signup_msg.innerText = err.message;
        console.error("signup failed:", err);
    }
}

/* LOGIN */
async function login() {
    try {
        const res = await request("/login", "POST", {
            username: get("login_user"),
            password: get("login_pass")
        });
        login_msg.style.color = "green";
        login_msg.innerText = res.message || "Login success";
        loginBox.style.display = "none";
        app.style.display = "block";
        setDefaultDates();
        getStocks();
    } catch (err) {
        login_msg.style.color = "red";
        login_msg.innerText = err.message;
        console.error("login failed:", err);
    }
}

/* LOGOUT */
function logout() {
    loginBox.style.display = "block";
    app.style.display = "none";
}

/* ADD STOCK */
async function addStock() {
    try {
        const res = await request("/stocks", "POST", {
            product_name: get("product"),
            quantity: parseInt(get("qty"), 10),
            price: parseFloat(get("price"))
        });
        alert(res.message || "Saved");
        getStocks();
    } catch (err) {
        alert("Add stock failed: " + err.message);
        console.error("addStock failed:", err);
    }
}

/* STOCK IN */
async function StockIn() {
    try {
        const payload = readStockForm("in_id", "in_qty", "in_date");
        const res = await request("/stockin", "POST", payload);
        showMsg(stockin_msg, res.message || "Stock in saved", true);
        getStocks();
    } catch (err) {
        showMsg(stockin_msg, err.message, false);
        console.error("StockIn failed:", err);
    }
}

/* STOCK OUT */
async function StockOut() {
    try {
        const payload = readStockForm("out_id", "out_qty", "out_date");
        const res = await request("/stockout", "POST", payload);
        showMsg(stockout_msg, res.message || "Stock out saved", true);
        getStocks();
    } catch (err) {
        showMsg(stockout_msg, err.message, false);
        console.error("StockOut failed:", err);
    }
}

/* GET STOCKS */
async function getStocks() {
    try {
        const data = await request("/stocks");
        console.log(data);

        if (!Array.isArray(data) || data.length === 0) {
            list.innerHTML = "<p>No stocks yet.</p>";
            return;
        }

        let html = '<table border="1"><tr><th>ID</th><th>Product</th><th>Qty</th><th>Price</th></tr>';
        data.forEach(item => {
            html += '<tr>';
            html += '<td><strong>' + item.id + '</strong></td>';
            html += '<td>' + (item.product_name || '-') + '</td>';
            html += '<td>' + (item.quantity ?? '-') + '</td>';
            html += '<td>' + (item.price ?? '-') + '</td>';
            html += '</tr>';
        });
        html += '</table>';
        list.innerHTML = html;
    } catch (err) {
        list.innerHTML = "<p style='color:red'>" + err.message + "</p>";
        console.error("getStocks failed:", err);
    }
}
</script>
</body>
</html>