<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GORENGAN AL-GHIFARI</title>
I
<style>
/* =========================
   ROOT
========================= */
:root{
  --red:#FF355E;
  --gold:#FFD700;
  --white:#ffffff;
  --dark:#111;
  --glass:rgba(255,255,255,.12);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Segoe UI,sans-serif;
}

html{
  scroll-behavior:smooth;
}

body{
  background:#fff;
  color:#222;
}

/* =========================
   NAVBAR
========================= */
.navbar{
  position:fixed;
  top:0;
  width:100%;
  z-index:999;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 25px;
  transition:.3s;
}

.navbar.scrolled{
  background:white;
  box-shadow:0 5px 20px rgba(0,0,0,.1);
}

.logo{
  color:white;
  font-weight:700;
}

.navbar.scrolled .logo{
  color:var(--red);
}

.nav-links{
  display:flex;
  gap:20px;
}

.nav-links a{
  text-decoration:none;
  color:white;
}

.navbar.scrolled a{
  color:#222;
}

/* =========================
   HERO
========================= */
.hero{
  height:100vh;
  background:url("9.jpg") center/cover;
  position:relative;
  display:flex;
  align-items:center;
  justify-content:center;
}

.overlay{
  position:absolute;
  inset:0;
  background:rgba(0,0,0,.55);
}

.hero-content{
  position:relative;
  text-align:center;
  color:white;
  z-index:2;
  padding:20px;
}

.badge{
  display:inline-block;
  background:var(--red);
  padding:10px 20px;
  border-radius:30px;
  margin-bottom:15px;
}

.hero h1{
  font-size:3rem;
}

.hero p{
  margin:15px 0;
}

.btn{
  background:var(--red);
  color:white;
  border:none;
  padding:15px 25px;
  border-radius:50px;
  cursor:pointer;
  transition:.3s;
}

.btn:hover{
  transform:scale(1.05);
}

/* =========================
   STATS
========================= */
.stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(150px,1fr));
  gap:20px;
  padding:60px 20px;
  text-align:center;
}

.stat{
  background:white;
  border-radius:20px;
  box-shadow:0 10px 30px rgba(0,0,0,.08);
  padding:25px;
}

/* =========================
   SECTION
========================= */
section{
  padding:80px 20px;
}

.section-title{
  text-align:center;
  margin-bottom:40px;
  color:var(--red);
}

/* =========================
   PRODUCT
========================= */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:25px;
}

.card{
  border-radius:25px;
  overflow:hidden;
  box-shadow:0 10px 30px rgba(0,0,0,.1);
  transition:.3s;
  background:white;
}

.card:hover{
  transform:translateY(-5px);
}

.card img{
  width:100%;
  height:220px;
  object-fit:cover;
}

.card-body{
  padding:15px;
}

.price{
  color:var(--red);
  font-weight:bold;
  margin:10px 0;
}

.add-btn{
  width:100%;
  border:none;
  background:var(--red);
  color:white;
  padding:12px;
  border-radius:12px;
  cursor:pointer;
}

/* =========================
   CART
========================= */
.cart{
  position:fixed;
  right:15px;
  bottom:15px;
  width:320px;
  background:white;
  border-radius:20px;
  box-shadow:0 15px 40px rgba(0,0,0,.15);
  padding:15px;
  z-index:999;
}

.cart h3{
  margin-bottom:10px;
}

#cartItems{
  max-height:180px;
  overflow:auto;
}

.checkout{
  width:100%;
  margin-top:10px;
  background:#25D366;
  color:white;
  border:none;
  padding:12px;
  border-radius:12px;
  cursor:pointer;
}


/* =========================
   MAP
========================= */
.map iframe{
  width:100%;
  height:400px;
  border:none;
  border-radius:20px;
}

/* =========================
   FOOTER
========================= */
footer{
  background:#111;
  color:white;
  text-align:center;
  padding:30px;
}

/* =========================
   TOAST
========================= */
.toast{
  position:fixed;
  top:90px;
  right:20px;
  background:#22c55e;
  color:white;
  padding:15px 20px;
  border-radius:10px;
  opacity:0;
  transition:.3s;
}

.toast.show{
  opacity:1;
}

/* =========================
   FLOAT WA
========================= */
.wa-float{
  position:fixed;
  left:20px;
  bottom:20px;
  width:60px;
  height:60px;
  background:#25D366;
  border-radius:50%;
  display:flex;
  justify-content:center;
  align-items:center;
  text-decoration:none;
  color:white;
  font-size:28px;
  animation:float 2s infinite;
}

@keyframes float{
  50%{transform:translateY(-8px);}
}
</style>

</head>

<body>

<nav class="navbar" id="navbar">
<div class="logo">GORENGAN AL-GHIFARI</div>

<div class="nav-links">
<a href="#">Beranda</a>
<a href="#makanan">Makanan</a>
<a href="#minuman">Minuman</a>
<a href="#lokasi">Lokasi</a>
</div>
</nav>

<section class="hero">
<div class="overlay"></div>

<div class="hero-content">

<h1>GORENGAN AL-GHIFARI</h1>

<p>Renyah, Gurih, dan Enak</p>

<button class="btn"
onclick="document.getElementById('makanan').scrollIntoView()">
Pesan Sekarang </button>

</div>
</section>

<section class="stats">
<div class="stat"><h2 class="counter">8</h2><p>Menu Utama</p></div>
</section>

<section id="makanan">
<h2 class="section-title">Menu Makanan</h2>

<div class="grid">

<div class="card">
<img src="1.jpg">
<div class="card-body">
<h3>Bakwan 5pcs</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Bakwan',5000)">Tambah</button>
</div>
</div>

<div class="card">
<img src="2.jpg">
<div class="card-body">
<h3>Tempe Goreng 5pcs</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Tempe Goreng',5000)">Tambah</button>
</div>
</div>

<div class="card">
<img src="3.jpg">
<div class="card-body">
<h3>Tahu Goreng 5pcs</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Tahu Goreng',5000)">Tambah</button>
</div>
</div>

<div class="card">
<img src="4.jpg">
<div class="card-body">
<h3>Pisang Goreng 5pcs</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Pisang Goreng',5000)">Tambah</button>
</div>
</div>

</div>
</section>

<section id="minuman">
<h2 class="section-title">Menu Minuman</h2>

<div class="grid">

<div class="card">
<div class="card-body">
<img src="5.jpg">
<h3>es teh</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Es Teh',5000)">Tambah</button>
</div>
</div>

<div class="card">
<div class="card-body">
<img src="7.jpg">
<h3>Es jeruk</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Es Kopi',5000)">Tambah</button>
</div>
</div>

<div class="card">
<div class="card-body">
<img src="6.jpg">
<h3>Teh Hangat</h3>
<div class="price">Rp4.000</div>
<button class="add-btn" onclick="addToCart('Teh Hangat',4000)">Tambah</button>
</div>
</div>

<div class="card">
<div class="card-body">
<img src="8.jpg">
<h3>Kopi Hangat</h3>
<div class="price">Rp5.000</div>
<button class="add-btn" onclick="addToCart('Kopi Hangat',5000)">Tambah</button>
</div>
</div>

</div>
</section>


<section id="lokasi" class="map">
<h2 class="section-title">Lokasi</h2>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d828.6678906366423!2d104.91985028073556!3d-5.507400582424941!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e4729743b170295%3A0x39af2e9288090996!2sJl.%20Sektor%20Pardasuka%20Timur%2C%20Pardasuka%2C%20Kabupaten%20Pringsewu%2C%20Lampung%2035682!5e1!3m2!1sid!2sid!4v1782320221672!5m2!1sid!2sid"> </iframe> </section>

<div class="cart">
<h3>🛒 Keranjang</h3>

<div id="cartItems"></div>

<h4>Total: Rp<span id="total">0</span></h4>

<button class="checkout" onclick="checkoutWA()">
Checkout WhatsApp
</button>
</div>

<div class="toast" id="toast">
✅ Ditambahkan ke keranjang
</div>

<a class="wa-float"
href="https://wa.me/6283805037020"
target="_blank">
💬 </a>

<footer>
<h3>GORENGAN AL-GHIFARI</h3>
<p>WhatsApp: 083805037020</p>
<p>© 2026 All Rights Reserved</p>
</footer>

<script>
let cart=[];
let total=0;

function addToCart(name,price){

cart.push({name,price});
total+=price;

renderCart();

showToast();

if(navigator.vibrate){
navigator.vibrate(100);
}
}

function renderCart(){

const items=document.getElementById("cartItems");

items.innerHTML=cart
.map(i=>`<p>${i.name} - Rp${i.price}</p>`)
.join("");

document.getElementById("total").innerText=
total.toLocaleString("id-ID");
}

function showToast(){
const toast=document.getElementById("toast");

toast.classList.add("show");

setTimeout(()=>{
toast.classList.remove("show");
},1000);
}

function checkoutWA(){

let text="Halo, saya ingin memesan:%0A";

cart.forEach(item=>{
text+=`- ${item.name}%0A`;
});

text+=`%0ATotal: Rp${total}`;

window.open(
`https://wa.me/6283805037020?text=${text}`,
"_blank"
);
}

window.addEventListener("scroll",()=>{
const nav=document.getElementById("navbar");

if(window.scrollY>50){
nav.classList.add("scrolled");
}else{
nav.classList.remove("scrolled");
}
});
</script>

</body>
</html>
