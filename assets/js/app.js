let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(name, price) {
    cart.push({ name, price });
    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Added to cart");
}

function loadCart() {
    let list = document.getElementById("cartItems");
    let total = 0;

    if (!list) return;

    list.innerHTML = "";
    cart.forEach(item => {
        total += item.price;
        list.innerHTML += `<li>${item.name} - ₹${item.price}</li>`;
    });

    document.getElementById("total").innerText = total;
    document.getElementById("orderItems").value = JSON.stringify(cart);
    document.getElementById("orderTotal").value = total;
}

loadCart();
function customizePizza(name, basePrice) {
    let size = prompt("Choose size: small / medium / large", "medium");
    let toppings = prompt("Extra toppings? (cheese, olives, corn) or leave blank", "");

    let finalPrice = basePrice;

    if (size === "medium") finalPrice += 50;
    if (size === "large") finalPrice += 100;

    if (toppings.trim() !== "") finalPrice += 40;

    cart.push({
        name: `${name} (${size})`,
        price: finalPrice,
        toppings: toppings
    });

    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Customized pizza added 🍕");
}
