
<button type="button" class="cart-icon" onclick="toggleCart()" aria-label="Cart">
    &#128722; <span id="cart-count">0</span>
</button>

<div id="cart-panel">
    <div class="cart-top">
        <strong>Your cart</strong>
        <button type="button" onclick="toggleCart()" aria-label="Close">&#10005;</button>
    </div>

    <div id="cart-items"></div>

    <div class="cart-top">
        <strong>Total</strong>
        <strong id="cart-total">$0.00</strong>
    </div>

    <!-- checkout.php reads the hidden field named "cart" -->
    <form method="post" action="checkout.php" onsubmit="return sendCart()">
        <input type="hidden" name="cart" id="cart-field">
        <input type="submit" value="Checkout" class="btn-primary">
    </form>
</div>

<script>
    // returns the saved cart as an array (empty if nothing is saved)
    function getCart() {
        var saved = localStorage.getItem("cart");
        if (saved == null) {
            return [];
        }
        return JSON.parse(saved);
    }

    // saves the cart, then redraws it
    function saveCart(cart) {
        localStorage.setItem("cart", JSON.stringify(cart));
        showCart();
    }

    // called by the "Add to cart" buttons; the product info is on the button
    function addToCart(button) {
        var cart = getCart();
        var id = parseInt(button.getAttribute("data-id"));
        var stock = parseInt(button.getAttribute("data-stock"));

        // if it is already in the cart, just add one more
        for (var i = 0; i < cart.length; i++) {
            if (cart[i].product_id == id) {
                if (cart[i].quantity < stock) {
                    cart[i].quantity++;
                }
                saveCart(cart);
                openCart();
                return;
            }
        }

        cart.push({
            product_id: id,
            quantity: 1,
            stock: stock,
            name: button.getAttribute("data-name"),
            price: parseFloat(button.getAttribute("data-price"))
        });
        saveCart(cart);
        openCart();
    }

    // the + and - buttons (amount is 1 or -1)
    function changeQuantity(i, amount) {
        var cart = getCart();
        var quantity = cart[i].quantity + amount;
        if (quantity >= 1 && quantity <= cart[i].stock) {
            cart[i].quantity = quantity;
            saveCart(cart);
        }
    }

    function removeItem(i) {
        var cart = getCart();
        var id = cart[i].product_id;
        // keep every item except the one being removed
        cart = cart.filter(function (item) {
            return item.product_id != id;
        });
        saveCart(cart);
    }

    // draws the items, the total and the number on the icon
    function showCart() {
        var cart = getCart();
        var str = "";
        var total = 0;
        var count = 0;

        for (var i = 0; i < cart.length; i++) {
            total = total + cart[i].price * cart[i].quantity;
            count = count + cart[i].quantity;

            str += "<div class='cart-item'>"
                 + "<div class='cart-name'></div>"
                 + "<div>$" + (cart[i].price * cart[i].quantity).toFixed(2) + "</div>"
                 + "<button type='button' onclick='changeQuantity(" + i + ", -1)'>&minus;</button> "
                 + cart[i].quantity
                 + " <button type='button' onclick='changeQuantity(" + i + ", 1)'>+</button> "
                 + "<button type='button' onclick='removeItem(" + i + ")'>Remove</button>"
                 + "</div>";
        }

        if (cart.length == 0) {
            str = "<div class='cart-item'>Your cart is empty.</div>";
        }
        document.getElementById("cart-items").innerHTML = str;

        // names are added with innerText so they are never read as HTML
        var names = document.querySelectorAll(".cart-name");
        for (var j = 0; j < names.length; j++) {
            names[j].innerText = cart[j].name;
        }

        document.getElementById("cart-total").innerText = "$" + total.toFixed(2);
        document.getElementById("cart-count").innerText = count;
    }

    function openCart() {
        document.getElementById("cart-panel").className = "open";
    }

    function toggleCart() {
        var panel = document.getElementById("cart-panel");
        if (panel.className == "open") {
            panel.className = "";
        } else {
            panel.className = "open";
        }
    }

    // puts the cart into the hidden field just before the form is sent
    function sendCart() {
        var cart = getCart();
        if (cart.length == 0) {
            alert("Your cart is empty.");
            return false;
        }
        document.getElementById("cart-field").value = JSON.stringify(cart);
        return true;
    }

    showCart();
</script>
