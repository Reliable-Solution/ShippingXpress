<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="shopify-api-key" content="{{ config('services.shopify.api_key') }}" />
    <title>Shipping Xpress Order Management</title>
    <!-- Shopify App Bridge v4 -->
    <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-purple: #6366f1;
            --primary-purple-dark: #4f46e5;
            --bg-purple: #f3f4ff;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --success-bg: #ecfdf5;
            --success-text: #065f46;
            --success-border: #10b981;
            --warning-bg: #fffbeb;
            --warning-text: #92400e;
            --warning-border: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--primary-purple);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
        }

        .dashboard-container {
            min-height: 100vh;
            background-color: var(--primary-purple);
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .dashboard-card {
            background: white;
            max-width: 900px;
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 48px;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .header {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .logo {
            height: 120px;
            margin-bottom: 8px;
            object-fit: contain;
        }

        .title-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .title-container h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0;
        }

        .subtitle {
            color: var(--text-light);
            font-size: 18px;
            max-width: 600px;
            line-height: 1.5;
        }

        .sync-bar {
            background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);
            border-radius: 16px;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .sync-mode {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .sync-badge {
            background: white;
            color: var(--primary-purple);
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .sync-dropdown {
            background: white;
            color: var(--primary-purple);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            border: 1px solid transparent;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 36px;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 14px;
            transition: all 0.2s;
        }

        .sync-dropdown:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        .sync-dropdown:focus {
            border-color: rgba(99, 102, 241, 0.5);
        }

        .ship-btn {
            background: white;
            color: var(--primary-purple);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .ship-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .ship-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .banner {
            padding: 16px;
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 14px;
            line-height: 1.5;
        }

        .banner-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .banner-warning {
            background: var(--warning-bg);
            border: 1px solid var(--warning-border);
            color: var(--warning-text);
        }

        .banner-icon {
            font-size: 18px;
            flex-shrink: 0;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-top: 16px;
            margin-bottom: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: border-color 0.2s;
        }

        .card:hover {
            border-color: var(--primary-purple);
        }

        .card-number {
            background: #eff6ff;
            color: #2563eb;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .card-icon {
            font-size: 32px;
        }

        .card-h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .card-p {
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

        .footer {
            border-top: 1px solid #e5e7eb;
            padding-top: 32px;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 8px;
            color: var(--text-light);
            font-size: 14px;
        }

        .footer h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .footer h4 {
            color: var(--text-dark);
            font-weight: 700;
            margin: 0;
        }

        .contact-link {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
        }

        .contact-link:hover {
            text-decoration: underline;
        }

        /* Toast Styles */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .custom-toast {
            background: #333;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            transform: translateY(20px);
            animation: slideIn 0.3s forwards, fadeOut 0.3s 2.7s forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-card">
            <!-- Header Section -->
            <header class="header">
                <img src="{{ asset('img/212.png') }}" alt="Shipping Xpress Logo" class="logo" style="width: 250px; height: 150px;" />
                <div class="title-container">
                    <h1>🚀 Shipping Xpress Order Management</h1>
                </div>
                <p class="subtitle">
                    Streamline your Shopify order fulfillment with automated shipping and tracking
                </p>
            </header>

            <!-- Sync Mode Bar -->
            <div class="sync-bar">
                <div class="sync-mode">
                    <span>Order Sync Mode:</span>
                    <span class="sync-badge">Automatic</span>
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <a href="{{ route('dashboard') }}" target="_blank" class="ship-btn" style="text-decoration: none; background: #ffffff; color: #4f46e5;">
                        <span>🌐</span>
                        <span>Open Shipping Xpress Portal</span>
                    </a>
                    <button class="ship-btn" id="sync-btn" onclick="syncOrders()" style="display: none;">
                        <span class="ship-icon">📦</span>
                        <span id="btn-text">Ship Orders Now</span>
                    </button>
                </div>
            </div>

            <!-- Portal Access Card -->
            <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 16px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="color: #3730a3; margin-bottom: 4px; font-size: 16px;">📦 Manage Shipments, Labels & NDR</h3>
                    <p style="color: #4338ca; font-size: 14px; margin: 0;">Access your full Shipping Xpress merchant portal to book couriers, download labels, and manage tracking.</p>
                </div>
                <a href="{{ route('dashboard') }}" target="_blank" style="background: #4f46e5; color: white; padding: 10px 20px; border-radius: 10px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: background 0.2s; white-space: nowrap;">
                    <span>Go to Portal</span>
                    <span>↗</span>
                </a>
            </div>

            <!-- Banners -->
            <div class="banner banner-success" id="sync-banner">
                <span class="banner-icon" id="banner-icon">✅</span>
                <div id="banner-message">
                    <strong>Automatic Mode:</strong> Orders will automatically sync from Shopify to Shipping Xpress
                </div>
            </div>

            <!-- <div class="banner banner-warning">
                <span class="banner-icon">⚠️</span>
                <div>
                    <strong>Important: Login Required</strong><br />
                    You must be logged in to your Shipping Xpress account for orders to sync automatically and to create shipments.
                    Please ensure you're logged in before attempting to ship orders. Without authentication, order synchronization
                    and shipping features will not work.
                </div>
            </div> -->

            <!-- How It Works Section -->
            <section>
                <h2 class="section-title">
                    <span style="color: #3b82f6;">🗳️</span> How It Works
                </h2>
                <div class="grid" style="margin-top: 20px;">
                    <div class="card">
                        <div class="card-number">1</div>
                        <h3 class="card-h3">Order Sync</h3>
                        <p class="card-p">Orders from your Shopify store are automatically synced to Shipping Xpress in real-time. No manual entry required!</p>
                    </div>
                    <div class="card">
                        <div class="card-number">2</div>
                        <h3 class="card-h3">Review Orders</h3>
                        <p class="card-p">View all your orders in one dashboard. Filter by status, date, or customer to find what you need quickly.</p>
                    </div>
                    <div class="card">
                        <div class="card-number">3</div>
                        <h3 class="card-h3">Create Shipment</h3>
                        <p class="card-p">Click "Ship Now" to create shipments. Select your preferred courier and generate shipping labels instantly.</p>
                    </div>
                    <div class="card">
                        <div class="card-number">4</div>
                        <h3 class="card-h3">Generate Labels</h3>
                        <p class="card-p">Download and print shipping labels with tracking numbers. Labels are automatically generated for your chosen courier.</p>
                    </div>
                    <div class="card">
                        <div class="card-number">5</div>
                        <h3 class="card-h3">Track Shipments</h3>
                        <p class="card-p">Monitor delivery status in real-time. Customers receive automatic tracking updates via email and SMS.</p>
                    </div>
                    <div class="card">
                        <div class="card-number">6</div>
                        <h3 class="card-h3">Manage Returns</h3>
                        <p class="card-p">Handle returns and exchanges efficiently. Track return shipments and update order status automatically.</p>
                    </div>
                </div>
            </section>

            <!-- Key Features Section -->
            <!-- <section>
                <h2 class="section-title">
                    <span style="color: #f59e0b;">⭐</span> Key Features
                </h2>
                <div class="grid">
                    <div class="card">
                        <span class="card-icon">⚡</span>
                        <h3 class="card-h3">Automatic Sync</h3>
                        <p class="card-p">Orders sync automatically from Shopify without any manual intervention</p>
                    </div>
                    <div class="card">
                        <span class="card-icon">🚚</span>
                        <h3 class="card-h3">Multi-Courier Support</h3>
                        <p class="card-p">Choose from multiple courier partners for the best rates and delivery times</p>
                    </div>
                    <div class="card">
                        <span class="card-icon">📈</span>
                        <h3 class="card-h3">Real-Time Tracking</h3>
                        <p class="card-p">Track all shipments in real-time with automatic status updates</p>
                    </div>
                    <div class="card">
                        <span class="card-icon">💵</span>
                        <h3 class="card-h3">COD Management</h3>
                        <p class="card-p">Manage cash-on-delivery orders with automatic remittance tracking</p>
                    </div>
                    <div class="card">
                        <span class="card-icon">📱</span>
                        <h3 class="card-h3">Customer Notifications</h3>
                        <p class="card-p">Automatic SMS and email notifications keep customers informed</p>
                    </div>
                    <div class="card">
                        <span class="card-icon">📊</span>
                        <h3 class="card-h3">Analytics & Reports</h3>
                        <p class="card-p">Get insights on shipping performance, costs, and delivery metrics</p>
                    </div>
                </div>
            </section> -->

            <!-- Footer -->
            <footer class="footer">
                <h3>📞 Need Help?</h3>
                <h4>Shipping Xpress</h4>
                <p>Shop no-310, 3rd Floor, Belgium Tower, Near Japan Market, Surat-395002</p>
                <p>Phone: <a href="tel:+919316809586" class="contact-link">+91 93168 09586</a></p>
                <p>Email: <a href="mailto:inquiry@shippingxpress.in" class="contact-link">inquiry@shippingxpress.in</a></p>
            </footer>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <script>
        function showToast(message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'custom-toast';
            toast.innerHTML = '<span>🔔</span> ' + message;
            container.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        function toggleSyncMode() {
            const select = document.getElementById('sync-mode-select');
            const mode = select ? select.value : 'automatic';
            localStorage.setItem('shopify_sync_mode', mode);

            const syncBtn = document.getElementById('sync-btn');
            const banner = document.getElementById('sync-banner');
            const bannerIcon = document.getElementById('banner-icon');
            const bannerMessage = document.getElementById('banner-message');

            if (mode === 'automatic') {
                if (syncBtn) syncBtn.style.display = 'none';
                if (banner) banner.className = 'banner banner-success';
                if (bannerIcon) bannerIcon.innerText = '✅';
                if (bannerMessage) bannerMessage.innerHTML = '<strong>Automatic Mode:</strong> Orders will automatically sync from Shopify to Shipping Xpress';
            } else {
                if (syncBtn) syncBtn.style.display = 'flex';
                if (banner) banner.className = 'banner banner-warning';
                if (bannerIcon) bannerIcon.innerText = '⚠️';
                if (bannerMessage) bannerMessage.innerHTML = '<strong>Manual Mode:</strong> You must manually click the "Ship Orders Now" button to sync orders from Shopify to Shipping Xpress.<br/><span style="margin-top: 8px; display: inline-block; font-size: 13px; opacity: 0.9;">📝 <strong>Note:</strong> Manually syncing orders can take 2-3 minutes to complete.</span>';
            }
        }

        // Initialize sync mode on page load
        document.addEventListener('DOMContentLoaded', () => {
            const savedMode = localStorage.getItem('shopify_sync_mode') || 'automatic';
            const select = document.getElementById('sync-mode-select');
            if (select) {
                select.value = savedMode;
            }
            toggleSyncMode();
        });

        async function syncOrders() {
            const btn = document.getElementById('sync-btn');
            const btnText = document.getElementById('btn-text');
            const urlParams = new URLSearchParams(window.location.search);
            const shop = "{{ $shop }}" || urlParams.get('shop');

            if (!shop) {
                showToast("Failed to find store shop URL.");
                return;
            }

            btn.disabled = true;
            btnText.innerText = "Processing...";

            try {
                const response = await fetch(`/shopify/sync?shop=${encodeURIComponent(shop)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();
                
                if (data && data.success) {
                    showToast(data.message || "Orders synced successfully!");
                } else {
                    showToast(data.message || "Failed to sync orders.");
                }
            } catch (error) {
                console.error("Sync Error:", error);
                showToast("An error occurred while syncing orders.");
            } finally {
                btn.disabled = false;
                btnText.innerText = "Ship Orders Now";
            }
        }
    </script>
</body>
</html>
