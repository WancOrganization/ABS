@extends('layouts.base')
@section('content')
    <style>
        :root {
            --primary: #003969;
            --primary-light: #005199;
            --accent: #ffdd00;
            --light-bg: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e8ecef;
            --text-dark: #1a2530;
            --text-medium: #4a5568;
            --shadow: 0 8px 25px rgba(0, 57, 105, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            background: var(--light-bg);
            line-height: 1.5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            padding: 40px 0;
            margin-bottom: 40px;
            border-bottom: 3px solid var(--accent);
        }

        .page-title {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--accent);
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(550px, 1fr));
            gap: 35px;
            margin-bottom: 50px;
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Product Card */
        .product-card {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 57, 105, 0.15);
        }

        /* Product Header */
        .product-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            padding: 25px 30px;
            position: relative;
            overflow: hidden;
        }

        .product-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1));
        }

        .product-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--accent);
            color: var(--primary);
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(255, 221, 0, 0.3);
        }

        .product-title {
            color: white;
            font-size: 1.4rem;
            margin-bottom: 5px;
            position: relative;
            z-index: 2;
        }

        .product-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            font-weight: 400;
            position: relative;
            z-index: 2;
        }

        /* Product Content */
        .product-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            padding: 30px;
            min-height: 400px;
        }

        @media (max-width: 576px) {
            .product-content {
                grid-template-columns: 1fr;
                gap: 20px;
                min-height: auto;
            }
        }

        /* Product Image - Full Height */
        .product-image-container {
            border-radius: 10px;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 350px;
            padding: 25px;
            position: relative;
        }

        .product-image {
            max-width: 100%;
            max-height: 100%;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(transparent, rgba(0, 57, 105, 0.08));
        }

        /* Specifications */
        .specifications {
            padding: 10px 0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .specifications p {
            color: var(--text-medium);
            margin-bottom: 20px;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .spec-title {
            font-size: 1.2rem;
            color: var(--primary);
            margin-bottom: 20px;
            font-weight: 600;
            position: relative;
            padding-bottom: 12px;
        }

        .spec-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--accent);
        }

        .spec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .spec-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 12px;
            background: rgba(0, 57, 105, 0.02);
            border-radius: 8px;
            border-left: 3px solid var(--accent);
            transition: all 0.2s ease;
        }

        .spec-item:hover {
            background: rgba(0, 57, 105, 0.05);
            transform: translateX(3px);
        }

        .spec-label {
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 600;
        }

        .spec-value {
            font-size: 0.9rem;
            color: var(--text-medium);
            line-height: 1.4;
        }

        /* Buy Now Button */
        .buy-now-btn {
            display: inline-block;
            background: linear-gradient(135deg, var(--accent), #e6b400);
            color: var(--primary);
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            margin-top: 25px;
            box-shadow: 0 4px 15px rgba(255, 221, 0, 0.3);
        }

        .buy-now-btn:hover {
            background: linear-gradient(135deg, #ffed4e, var(--accent));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 221, 0, 0.4);
        }

        .text-center {
            text-align: center;
        }

        .mt-3 {
            margin-top: 20px;
        }

        /* Divider */
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--border-color), var(--accent), var(--border-color), transparent);
            margin: 40px 0;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 1.9rem;
            }

            .product-header {
                padding: 20px;
            }

            .product-content {
                padding: 25px;
            }

            .spec-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 30px 0;
            }

            .product-content {
                grid-template-columns: 1fr;
            }

            .product-image-container {
                min-height: 280px;
            }

            .spec-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .spec-grid {
                grid-template-columns: 1fr;
            }

            .product-image-container {
                min-height: 250px;
            }
        }
    </style>
</head>

<body>
    <!-- Main Content -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Plug Valves</h1>
        </div>

        <!-- Product 1: Metal Seated -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">METAL SEATED</div>
                    <p class="product-title h2 text-light">Metal Seated Plug Valve</p>
                    <p class="product-subtitle h4 text-warning">High-performance valves for demanding applications</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/plugvalve1.jpg') }}" alt="Metal Seated Plug Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p>The valves may be water type / lugged water type with lever operation (normally up to
                            DN150/6"), quarter turn gear operated and actuated operated for sizes DN200 and higher. The
                            valves are bi-directional and suitable for on/off and control applications.</p>

                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Actuator</span>
                                <span class="spec-value">Single/Three phase</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Supply</span>
                                <span class="spec-value">220V/110V/415V/380V/24V DC</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Enclosure</span>
                                <span class="spec-value">Weather/Flame Proof</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Type</span>
                                <span class="spec-value">ON-OFF/Modulating</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Manual Override</span>
                                <span class="spec-value">Wheel Type</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">1/2" to 12"</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">MOC</span>
                                <span class="spec-value">WCB/CF8/CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Seals</span>
                                <span class="spec-value">Metal to Metal/PTFE</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pressure</span>
                                <span class="spec-value">150#/300#/600#/900#</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature</span>
                                <span class="spec-value">Up to 180°C/450°C</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">Flanged/Socket</span>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Buy Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 2: PTFE Lined -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">PTFE LINED</div>
                    <p class="product-title h2 text-light">PTFE Line Plug Valve</p>
                    <p class="product-subtitle h4 text-warning">Chemical resistant design for corrosive media</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/plugvalve2.jpg') }}" alt="PTFE Line Plug Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p>Full bore PTFE lined plug valves designed for handling corrosive and abrasive media with
                            excellent chemical resistance and smooth operation across various industrial applications.
                        </p>

                        <h3 class="spec-title">Full Bore Valve Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item"
                                style="grid-column: span 2; text-align: center; background: linear-gradient(135deg, rgba(0, 57, 105, 0.1), rgba(0, 57, 105, 0.05));">
                                <span class="spec-label" style="font-size: 1rem; color: var(--primary);">FULL BORE
                                    DESIGN</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body</span>
                                <span class="spec-value">A216 WCB/SS304/SS316/A395</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Stem</span>
                                <span class="spec-value">A216/SS304/SS316</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ball</span>
                                <span class="spec-value">A216/SS304/SS316</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Hand Lever</span>
                                <span class="spec-value">A216/SS304/SS316</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Seat Ring</span>
                                <span class="spec-value">PTFE</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Gland Packing</span>
                                <span class="spec-value">Chevron PTFE</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Flat Washer/Stub</span>
                                <span class="spec-value">SS304</span>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Buy Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Product card hover effects
            const productCards = document.querySelectorAll('.product-card');

            productCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Specification item hover effects
            const specItems = document.querySelectorAll('.spec-item');

            specItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(3px)';
                    this.style.background = 'rgba(0, 57, 105, 0.05)';
                });

                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                    this.style.background = 'rgba(0, 57, 105, 0.02)';
                });
            });

            // Buy Now button click animation
            const buyNowButtons = document.querySelectorAll('.buy-now-btn');

            buyNowButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Animation feedback
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);

                    // Show simple notification
                    const productCard = this.closest('.product-card');
                    const productName = productCard.querySelector('.product-title').textContent;

                    const notification = document.createElement('div');
                    notification.style.cssText = `
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: linear-gradient(135deg, var(--primary), var(--primary-light));
                        color: white;
                        padding: 15px 20px;
                        border-radius: 8px;
                        box-shadow: 0 8px 25px rgba(0, 57, 105, 0.3);
                        z-index: 1000;
                        border-left: 4px solid var(--accent);
                        transform: translateX(150%);
                        transition: transform 0.4s ease;
                    `;

                    notification.innerHTML = `
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-shopping-cart" style="color: var(--accent);"></i>
                            <span>${productName} added to inquiry!</span>
                        </div>
                    `;

                    document.body.appendChild(notification);

                    // Animate in
                    setTimeout(() => {
                        notification.style.transform = 'translateX(0)';
                    }, 100);

                    // Remove after 3 seconds
                    setTimeout(() => {
                        notification.style.transform = 'translateX(150%)';
                        setTimeout(() => {
                            if (notification.parentNode) {
                                notification.parentNode.removeChild(notification);
                            }
                        }, 400);
                    }, 3000);
                });
            });
        });
    </script>
@endsection
