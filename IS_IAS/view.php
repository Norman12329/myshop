<?php
require "conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MyShop - Products</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
    }

    .header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 20px;
        background-color: #2196f3;
        color: #fff;
    }
    .logo h1 { margin: 0; }

    .search-bar {
        flex: 1;
        margin: 0 20px;
        text-align: center;
    }

    .search-bar input[type="text"] {
        width: 60%;
        padding: 6px 10px;
        border-radius: 4px;
        border: none;
        font-size: 14px;
    }

    .search-bar button {
        padding: 6px 10px;
        border: none;
        border-radius: 4px;
        background-color: #fff;
        color: #2196f3;
        cursor: pointer;
        font-weight: bold;
    }

    .search-bar button:hover { background-color: #f1f1f1; }

    .nav-links { display: flex; gap: 15px; }

    .nav-links a {
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        padding: 8px 12px;
        border-radius: 4px;
    }

    .nav-links a:hover { background-color: rgba(255,255,255,0.2); }

    .main-container {
        display: flex;
        margin-top: 20px;
    }

    .sidebar {
        width: 200px;
        background-color: #2196f3;
        color: #fff;
        padding: 20px;
        box-sizing: border-box;
        min-height: calc(100vh - 70px);
    }

    .sidebar h3 { margin-top: 0; margin-bottom: 15px; }

    .sidebar ul { list-style: none; padding: 0; }

    .sidebar ul li {
        padding: 10px;
        cursor: pointer;
        border-radius: 4px;
    }

    .sidebar ul li:hover { background-color: #1976d2; }

    .products-container {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .product-card {
        background-color: #fff;
        width: 200px;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .product-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 5px;
    }

    .product-card h4 { margin: 10px 0 5px; color: #2196f3; }

    .product-card p { font-size: 14px; color: #555; margin: 5px 0; }

    .product-card .price { font-weight: bold; color: #e91e63; margin-top: 5px; }

    @media (max-width: 768px) {
        .main-container { flex-direction: column; }
        .sidebar { width: 100%; min-height: auto; }
        .search-bar input[type="text"] { width: 100%; margin-bottom: 10px; }
        .nav-links { flex-wrap: wrap; }
    }
</style>
</head>
<body>

<header class="header">
    <div class="logo"><h1>MyShop</h1></div>

    <div class="search-bar">
        <form action="search.php" method="GET">
            <input type="text" name="query" placeholder="Search products...">
            <button type="submit">Search</button>
        </form>
    </div>

    <nav class="nav-links">
        <a href="view.php">Home</a>
        <a href="aboutus.html">About Us</a>
        <a href="order.html">Your Orders</a>
        <a href="profile.html">Profile</a>
        <a href="login.html">Login</a>
    </nav>
</header>

<div class="main-container">

<div class="sidebar">
<h3>Categories</h3>
<ul id="categories">
<li data-category="perfume">Premium Perfume</li>
<li data-category="soap">Classic Soaps</li>
<li data-category="oil">Essential Oils</li>
<li data-category="supplement">Immuvit-Zinc</li>
<li data-category="barley">Barley</li>
<li data-category="coffee">Coffee</li>
<li data-category="all">All Products</li>
</ul>
</div>

<div class="products-container" id="products-container"></div>

</div>

<script>

const products = [
{name:"Luxury Perfume A",category:"perfume",price:"$59.99",img:"https://via.placeholder.com/200x150?text=Perfume+A"},
{name:"Luxury Perfume B",category:"perfume",price:"$69.99",img:"https://via.placeholder.com/200x150?text=Perfume+B"},
{name:"Classic Soap A",category:"soap",price:"$5.99",img:"https://via.placeholder.com/200x150?text=Soap+A"},
{name:"Essential Oil Lavender",category:"oil",price:"$15.99",img:"https://via.placeholder.com/200x150?text=Oil+Lavender"},
{name:"Immuvit-Zinc 30caps",category:"supplement",price:"$25.99",img:"https://via.placeholder.com/200x150?text=Immuvit-Zinc"},
{name:"Barley Organic Pack",category:"barley",price:"$12.99",img:"https://via.placeholder.com/200x150?text=Barley"},
{name:"Coffee Arabica Beans",category:"coffee",price:"$9.99",img:"https://via.placeholder.com/200x150?text=Coffee+Arabica"}
];

const productsContainer=document.getElementById("products-container");
const categoryElements=document.querySelectorAll("#categories li");
const searchInput=document.querySelector(".search-bar input[name='query']");

let cart=[];

function displayProducts(cat="all",searchTerm=""){
productsContainer.innerHTML="";
const filtered=products.filter(p=>{
const matchCat=cat==="all"||p.category===cat;
const matchSearch=p.name.toLowerCase().includes(searchTerm.toLowerCase());
return matchCat&&matchSearch;
});

filtered.forEach((p,i)=>{
const card=document.createElement("div");
card.className="product-card";

card.innerHTML=`
<img src="${p.img}">
<h4>${p.name}</h4>
<p class="price">${p.price}</p>
<input type="number" id="qty-${i}" value="1" min="1" style="width:50px;margin-top:5px;">
<button id="add-${i}">Add to Cart</button>
`;

productsContainer.appendChild(card);

document.getElementById(`add-${i}`).addEventListener("click",()=>{
const qty=document.getElementById(`qty-${i}`).value;
cart.push({name:p.name,price:p.price,quantity:qty});
alert(`${p.name} (Qty:${qty}) added to cart!`);
});
});
}

displayProducts();

categoryElements.forEach(li=>{
li.addEventListener("click",()=>{
const cat=li.getAttribute("data-category");
displayProducts(cat,searchInput.value);
});
});

searchInput.addEventListener("input",()=>{
displayProducts("all",searchInput.value);
});

</script>

</body>
</html>