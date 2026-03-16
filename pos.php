<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Shop - Goku's Gym</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff8c00; }
        
        /* POS GRID LAYOUT */
        .pos-container { 
            display: flex; 
            gap: 30px; 
            padding: 20px; 
            max-width: 1500px; 
            margin: 0 auto; 
            align-items: flex-start; 
        }
        
        .items-section { flex: 2; }
        .category-group { margin-bottom: 40px; }
        .category-title { 
            color: var(--main-color); 
            font-size: 1.2rem; 
            margin-bottom: 20px; 
            border-left: 4px solid var(--main-color); 
            padding-left: 15px; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .items-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); 
            gap: 15px; 
        }
        
        /* PREMIUM ITEM CARDS */
        .item-card { 
            background: #111; 
            padding: 20px 10px; 
            border-radius: 12px; 
            text-align: center; 
            cursor: pointer; 
            border: 1px solid #222;
            transition: 0.3s; 
            color: #fff;
        }
        .item-card:hover { 
            transform: translateY(-3px); 
            border-color: var(--main-color);
            box-shadow: 0 8px 15px rgba(0,0,0,0.5); 
        }
        .item-card i { font-size: 1.8rem; color: var(--main-color); margin-bottom: 12px; display: block; }
        .item-card h3 { font-size: 0.85rem; margin-bottom: 5px; color: #eee; height: 35px; overflow: hidden; }
        .price { display: block; font-weight: 800; color: #4ade80; font-size: 1rem; }
        
        /* THE FULL-SCREEN SIDEBAR */
        .receipt-sidebar { 
            flex: 0.8; 
            background: #111; 
            padding: 25px; 
            border-radius: 20px; 
            color: #fff; 
            border: 1px solid #333;
            position: sticky;
            top: 20px;
            height: calc(100vh - 40px); 
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
        }

        .receipt-header { border-bottom: 1px solid #333; padding-bottom: 15px; margin-bottom: 15px; }
        
        #cart-list {
            flex-grow: 1; 
            margin-bottom: 15px;
            overflow-y: auto; 
            padding-right: 8px;
        }

        #cart-list::-webkit-scrollbar { width: 4px; }
        #cart-list::-webkit-scrollbar-thumb { background: #444; border-radius: 10px; }

        .cart-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            margin-bottom: 8px; 
            padding: 10px; 
            background: #1a1a1a;
            border-radius: 8px;
            font-size: 0.85rem;
            animation: slideIn 0.2s ease;
        }
        
        @keyframes slideIn { from { opacity: 0; transform: translateX(10px); } to { opacity: 1; transform: translateX(0); } }

        .remove-item {
            color: #ff4d4d;
            cursor: pointer;
            margin-left: 10px;
            font-size: 1.1rem;
            transition: 0.2s;
        }
        .remove-item:hover { color: #fff; transform: scale(1.2); }

        .total-section { border-top: 2px solid var(--main-color); padding-top: 15px; margin-top: auto; }
        
        .btn-checkout { 
            width: 100%; 
            padding: 16px; 
            background: var(--main-color); 
            color: #000; 
            border: none; 
            border-radius: 10px; 
            font-weight: 900; 
            text-transform: uppercase; 
            cursor: pointer;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .btn-checkout:hover { background: #fff; }
        .msg-success { background: #27ae60; color: white; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand"><h2>🐉 Goku's Gym</h2></div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_member.php"><i class="fas fa-user-check"></i> Approvals</a></li>
            <li><a href="renewal.php"><i class="fas fa-sync-alt"></i> Renewals</a></li>
            <li><a href="pos.php" class="active"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header style="margin-bottom: 30px;">
            <div class="header-title"><h2>GYM SHOP POS</h2></div>
        </header>

        <main class="pos-container">
            <div class="items-section">
                
                <div class="category-group">
                    <h2 class="category-title"><i class="fas fa-wine-glass"></i> Beverages</h2>
                    <div class="items-grid">
                        <div class="item-card" onclick="addToCart('Vitamilk Choco', 35)">
                            <i class="fas fa-glass-water" style="color: #795548;"></i><h3>Vitamilk Choco</h3><span class="price">₱35.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Vitamilk Milk', 35)">
                            <i class="fas fa-glass-water" style="color: #fff;"></i><h3>Vitamilk Milk</h3><span class="price">₱35.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Vitamilk Banana', 35)">
                            <i class="fas fa-glass-water" style="color: #ffeb3b;"></i><h3>Vitamilk Banana</h3><span class="price">₱35.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Pocari Sweat', 45)">
                            <i class="fas fa-bottle-water" style="color: #00aaff;"></i><h3>Pocari Sweat</h3><span class="price">₱45.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Gatorade Blue', 50)">
                            <i class="fas fa-flask-vial" style="color: #e67e22;"></i><h3>Gatorade Blue</h3><span class="price">₱50.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Mineral Water', 20)">
                            <i class="fas fa-droplet" style="color: #3498db;"></i><h3>Mineral Water</h3><span class="price">₱20.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Cobra Energy', 25)">
                            <i class="fas fa-bolt" style="color: #f1c40f;"></i><h3>Cobra Energy</h3><span class="price">₱25.00</span>
                        </div>
                    </div>
                </div>

                <div class="category-group">
                    <h2 class="category-title"><i class="fas fa-capsules"></i> Supplements</h2>
                    <div class="items-grid">
                        <div class="item-card" onclick="addToCart('Whey Scoop', 80)">
                            <i class="fas fa-dumbbell"></i><h3>Whey Scoop</h3><span class="price">₱80.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Pre-Workout', 95)">
                            <i class="fas fa-bolt-lightning"></i><h3>Pre-Workout</h3><span class="price">₱95.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Creatine Cap', 15)">
                            <i class="fas fa-pills"></i><h3>Creatine Cap</h3><span class="price">₱15.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Protein Bar', 120)">
                            <i class="fas fa-cookie"></i><h3>Protein Bar</h3><span class="price">₱120.00</span>
                        </div>
                    </div>
                </div>

                <div class="category-group">
                    <h2 class="category-title"><i class="fas fa-tshirt"></i> Towels & Gear</h2>
                    <div class="items-grid">
                        <div class="item-card" onclick="addToCart('Microfiber Towel', 150)">
                            <i class="fas fa-scroll"></i><h3>Microfiber Towel</h3><span class="price">₱150.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Lifting Straps', 250)">
                            <i class="fas fa-tape"></i><h3>Lifting Straps</h3><span class="price">₱250.00</span>
                        </div>
                        <div class="item-card" onclick="addToCart('Gym Tank-top', 350)">
                            <i class="fas fa-vest"></i><h3>Gym Tank-top</h3><span class="price">₱350.00</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="receipt-sidebar">
                <?php if(isset($_GET['sold']) && $_GET['sold'] == 'success') echo "<div class='msg-success'>Sale Recorded!</div>"; ?>
                <div class="receipt-header">
                    <h3 style="margin:0;"><i class="fas fa-file-invoice" style="color: var(--main-color); margin-right: 10px;"></i> Current Order</h3>
                </div>
                
                <div id="cart-list">
                    <p style="color: #555; text-align: center; margin-top: 80px;">Empty Cart</p>
                </div>

                <div class="total-section">
                    <h2 style="display: flex; justify-content: space-between; margin: 0; font-size: 1.5rem;">
                        <span>Total:</span>
                        <span id="total-display" style="color: #4ade80;">₱0.00</span>
                    </h2>
                </div>
                
                <button id="checkout-btn" onclick="processCheckout()" class="btn-checkout" style="margin-top: 20px;">
                    Complete Transaction
                </button>
                <button onclick="clearCart()" style="background:none; border:none; color:#ff4d4d; width:100%; margin-top:15px; cursor:pointer; font-size:0.8rem; font-weight:bold;">
                    <i class="fas fa-trash"></i> VOID ALL ITEMS
                </button>
            </div>
        </main>
    </div>

    <script>
        let cart = [];
        let total = 0;

        function addToCart(name, price) {
            cart.push({name, price});
            total += price;
            updateUI();
        }

        function removeFromCart(index) {
            total -= cart[index].price;
            cart.splice(index, 1);
            updateUI();
        }

        function clearCart() {
            if(cart.length > 0 && confirm("Clear current order?")) {
                cart = [];
                total = 0;
                updateUI();
            }
        }

        function updateUI() {
            const list = document.getElementById('cart-list');
            list.innerHTML = '';
            if(cart.length === 0) {
                list.innerHTML = '<p style="color: #555; text-align: center; margin-top: 80px;">Empty Cart</p>';
            } else {
                cart.forEach((item, index) => {
                    list.innerHTML += `
                        <div class="cart-item">
                            <div>
                                <span>${item.name}</span><br>
                                <b style="color: var(--main-color);">₱${item.price.toFixed(2)}</b>
                            </div>
                            <i class="fas fa-times-circle remove-item" onclick="removeFromCart(${index})" title="Remove Item"></i>
                        </div>`;
                });
                list.scrollTop = list.scrollHeight;
            }
            document.getElementById('total-display').innerText = '₱' + total.toFixed(2);
        }

        function processCheckout() {
            if (total === 0) return alert("Your cart is empty!");
            
            const confirmMsg = "Confirm total payment of ₱" + total.toFixed(2) + "?";
            if(confirm(confirmMsg)) {
                // NEW: Get names of all items in cart to save in database
                const itemNames = cart.map(item => item.name).join(", ");
                const description = "Shop Sale"; 
                
                // NEW: Added item_name parameter to the URL
                window.location.href = `save_sale.php?amount=${total}&desc=${encodeURIComponent(description)}&item_name=${encodeURIComponent(itemNames)}`;
            }
        }
    </script>
</body>
</html>