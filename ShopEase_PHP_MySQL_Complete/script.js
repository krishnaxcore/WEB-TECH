const products = window.SHOP_PRODUCTS || [];
const $ = (s, root=document) => root.querySelector(s);
const $$ = (s, root=document) => [...root.querySelectorAll(s)];
const money = n => "₹" + Number(n).toLocaleString("en-IN");
let cart = JSON.parse(localStorage.getItem("shopease-cart") || "[]");
let activeCategory = "All", searchTerm = "", modalProduct = null;
function toast(message){const el=$("#toast");if(!el)return;el.textContent=message;el.classList.add("show");clearTimeout(window.shopToastTimer);window.shopToastTimer=setTimeout(()=>el.classList.remove("show"),2400);}
function productCard(p){return `<article class="product-card"><button class="favorite-button" data-favorite="${p.id}" aria-label="Add ${p.name} to favourites">♡</button><button class="product-image-button" data-view="${p.id}" aria-label="View ${p.name}"><img class="product-image" src="${p.image||''}" alt="${p.name}" loading="lazy" onerror="this.style.display='none'"><span class="product-tag">${p.tag||''}</span></button><div class="product-info"><p class="product-category">${p.category||''}</p><h3><button class="product-name-button" data-view="${p.id}">${p.name}</button></h3><div class="product-bottom"><strong>${money(p.price)}</strong><button class="add-button" data-add="${p.id}">+ Add</button></div></div></article>`;}
function renderProducts(){
 const featured=$("#featured-products"); if(featured)featured.innerHTML=products.slice(0,4).map(productCard).join("");
 const grid=$("#all-products");if(grid){const list=products.filter(p=>(activeCategory==="All"||p.category===activeCategory)&&`${p.name} ${p.category} ${p.description}`.toLowerCase().includes(searchTerm));grid.innerHTML=list.map(productCard).join("");const count=$("#result-count");if(count)count.textContent=`Showing ${list.length} ${list.length===1?"good find":"good finds"} for you.`;const empty=$("#empty-state");if(empty)empty.hidden=list.length>0;}
 updateCart();
}
function saveCart(){localStorage.setItem("shopease-cart",JSON.stringify(cart));updateCart();}
function addToCart(id){const p=products.find(x=>x.id===Number(id));if(!p)return;const item=cart.find(x=>x.id===p.id);if(item)item.qty++;else cart.push({id:p.id,qty:1});saveCart();toast(`${p.name} added to your bag`);}
function updateCart(){
 $$(".cart-count").forEach(el=>el.textContent=cart.reduce((n,x)=>n+x.qty,0));
 const items=$("#cart-items");if(!items)return;
 if(!cart.length)items.innerHTML='<p class="cart-empty">Your bag is empty for now. Find something you like above.</p>';
 else items.innerHTML=cart.map(item=>{const p=products.find(x=>x.id===item.id);if(!p)return"";return `<div class="cart-item"><img src="${p.image}" alt=""><div class="cart-item-info"><strong>${p.name}</strong><span>${money(p.price)}</span><div class="quantity-controls"><button data-qty="${p.id}" data-change="-1">−</button><span>${item.qty}</span><button data-qty="${p.id}" data-change="1">+</button></div></div><button class="remove-item" data-remove="${p.id}">×</button></div>`;}).join("");
 const qty=$("#cart-quantity");if(qty)qty.textContent=cart.reduce((n,x)=>n+x.qty,0);
 const total=$("#cart-total");if(total)total.textContent=money(cart.reduce((n,x)=>{const p=products.find(y=>y.id===x.id);return n+(p?p.price*x.qty:0);},0));
}
function openModal(id){const p=products.find(x=>x.id===Number(id));if(!p)return;modalProduct=p;const modal=$("#product-modal");if(!modal)return;$("#modal-image").src=p.image;$("#modal-image").alt=p.name;$("#modal-category").textContent=p.category;$("#modal-name").textContent=p.name;$("#modal-price").textContent=money(p.price);$("#modal-description").textContent=p.description;modal.hidden=false;}
function closeModal(){const m=$("#product-modal");if(m)m.hidden=true;modalProduct=null;}
document.addEventListener("click",e=>{
 const add=e.target.closest("[data-add]");if(add){addToCart(add.dataset.add);return;}
 const view=e.target.closest("[data-view]");if(view){openModal(view.dataset.view);return;}
 const fav=e.target.closest("[data-favorite]");if(fav){const id=String(fav.dataset.favorite),saved=JSON.parse(localStorage.getItem("shopease-favourites")||"[]"),next=saved.includes(id)?saved.filter(x=>x!==id):[...saved,id];localStorage.setItem("shopease-favourites",JSON.stringify(next));fav.classList.toggle("is-favorite",next.includes(id));fav.textContent=next.includes(id)?"♥":"♡";toast(next.includes(id)?"Saved to favourites":"Removed from favourites");return;}
 const filter=e.target.closest("[data-category]");if(filter){activeCategory=filter.dataset.category;$$("[data-category]").forEach(b=>b.classList.toggle("selected",b===filter));renderProducts();return;}
 const qty=e.target.closest("[data-qty]");if(qty){const item=cart.find(x=>x.id===Number(qty.dataset.qty));if(item){item.qty+=Number(qty.dataset.change);if(item.qty<=0)cart=cart.filter(x=>x.id!==item.id);saveCart();}return;}
 const remove=e.target.closest("[data-remove]");if(remove){cart=cart.filter(x=>x.id!==Number(remove.dataset.remove));saveCart();return;}
 if(e.target.closest("#clear-cart")){cart=[];saveCart();toast("Your bag is clear");return;}
 if(e.target.closest("#modal-close")||e.target.id==="product-modal"){closeModal();return;}
 if(e.target.closest("#modal-add")&&modalProduct){addToCart(modalProduct.id);closeModal();return;}
 if(e.target.closest(".theme-toggle")){document.body.classList.toggle("dark-mode");localStorage.setItem("shopease-dark",document.body.classList.contains("dark-mode")?"yes":"no");return;}
 if(e.target.closest(".menu-toggle")){const nav=$(".nav-links");if(nav){nav.classList.toggle("nav-open");$(".menu-toggle").setAttribute("aria-expanded",nav.classList.contains("nav-open"));}return;}
 if(e.target.closest("#demo-checkout"))toast("Demo project only — checkout is not enabled");
});
const search=$("#product-search");if(search)search.addEventListener("input",()=>{searchTerm=search.value.trim().toLowerCase();renderProducts();});
if(localStorage.getItem("shopease-dark")==="yes")document.body.classList.add("dark-mode");
const params=new URLSearchParams(location.search);if(params.has("category"))activeCategory=params.get("category");
$$("[data-category]").forEach(b=>b.classList.toggle("selected",b.dataset.category===activeCategory));
renderProducts();
