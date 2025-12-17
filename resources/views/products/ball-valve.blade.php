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

        /* Table styling for specifications */
        .spec-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .spec-table th,
        .spec-table td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid var(--border-color);
        }

        .spec-table th {
            background: rgba(0, 57, 105, 0.05);
            color: var(--primary);
            font-weight: 600;
        }

        .spec-table td {
            color: var(--text-medium);
        }

        .spec-table tr:nth-child(even) {
            background: rgba(0, 57, 105, 0.02);
        }

        .spec-table tr:hover {
            background: rgba(0, 57, 105, 0.05);
        }

        /* Product Description */
        .product-description {
            color: var(--text-medium);
            margin-bottom: 20px;
            font-size: 0.95rem;
            line-height: 1.6;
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

            .spec-table th,
            .spec-table td {
                padding: 10px;
                font-size: 0.9rem;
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

            .spec-table {
                display: block;
                overflow-x: auto;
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
            <h1 class="page-title">Ball Valves</h1>
        </div>

        <!-- Product 1: Two Piece Flanged -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">TWO PIECE</div>
                    <p class="product-title">Two Piece Flanged Ball Valves</p>
                    <p class="product-subtitle">API6D / BS5351 compliant design for industrial applications</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve1.jpg') }}" alt="Two Piece Flanged Ball Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">The valves may be full bore or reduced bore and are with lever
                            operation (normally up to DN150/6"), quarter turn gear operated and actuated operated for
                            sizes DN200 and higher. The valves are bi-directional and suitable for on/off and control
                            applications.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <table class="spec-table">
                            <tr>
                                <td><strong class="spec-label">Design STD</strong></td>
                                <td><span class="spec-value">API6D / BS5351</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Face To Face</strong></td>
                                <td><span class="spec-value">ASME B16.10</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">To Suit</strong></td>
                                <td><span class="spec-value">Flanges as per ANSI B16.5</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Size</strong></td>
                                <td><span class="spec-value">DN15 to DN 600 (0.5" To 24")</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Body</strong></td>
                                <td><span class="spec-value">WCB/CF8/CF8M Etc.</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Ball</strong></td>
                                <td><span class="spec-value">CF8/CF8M</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Seat</strong></td>
                                <td><span class="spec-value">PTFE/Carbon or Glass Filled PTFE</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">General Applications</strong></td>
                                <td><span class="spec-value">Petroleum Processing, Chemicals and Process
                                        Industries</span></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 2: Two Piece & 3 Piece -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">MULTI-PIECE</div>
                    <p class="product-title">Two Piece & 3 Piece Screwed/Socket Weld Ends</p>
                    <p class="product-subtitle">Versatile ball valves for various end connections</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve2.jpg') }}" alt="Two Piece & 3 Piece Ball Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">High-quality ball valves available in multiple configurations for
                            different piping requirements with excellent performance and durability.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <table class="spec-table">
                            <tr>
                                <td><strong class="spec-label">Bore</strong></td>
                                <td><span class="spec-value">Full / Regular</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Size Range</strong></td>
                                <td><span class="spec-value">1/4" - 2" in Screwed End/SW End (1 Piece / 3 Piece)<br>1/2"
                                        - 8" in Flanged End (3 Piece)</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Body</strong></td>
                                <td><span class="spec-value">WCB/CF8/CF8M</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Ball</strong></td>
                                <td><span class="spec-value">SS304 / SS316 / CF8/CF8M Etc.</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Seat</strong></td>
                                <td><span class="spec-value">PTFE/RTFE</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Pressure Rating</strong></td>
                                <td><span class="spec-value">#150 / #300</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Operation</strong></td>
                                <td><span class="spec-value">Manual Lever/ Gear / Pneumatic Operation</span></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 3: Forged 3 Piece -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">FORGED</div>
                    <p class="product-title">Forged 3 Piece Ball Valves</p>
                    <p class="product-subtitle">High-pressure ball valves with superior strength</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve3.jpg') }}" alt="Forged 3 Piece Ball Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">Manufactured using high-quality forged materials for enhanced
                            durability and performance in demanding applications.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <table class="spec-table">
                            <tr>
                                <td><strong class="spec-label">Design STD</strong></td>
                                <td><span class="spec-value">Manufacturer's Standard</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Face To Face</strong></td>
                                <td><span class="spec-value">Manufacturer's Standard Size: 1/4" To 2"</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Body</strong></td>
                                <td><span class="spec-value">A105/ASTM A183 F304/F316 / F316L</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Ball and Stem</strong></td>
                                <td><span class="spec-value">SS304/316 / 316L</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Seat</strong></td>
                                <td><span class="spec-value">PTFE/ RTFE (Glass/Carbon filled) / Metal</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Pressure Rating</strong></td>
                                <td><span class="spec-value">#800 And #1500</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Bore</strong></td>
                                <td><span class="spec-value">Regular (Reduced) And Full Bore</span></td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>THREE WAY VALVES ARE ALSO AVAILABLE with T Port And L Port
                                        Options</strong></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 4: Teflon Lined -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">TEFLON LINED</div>
                    <p class="product-title">Teflon Lined Ball Valves</p>
                    <p class="product-subtitle">Corrosion-resistant valves for chemical applications</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve4.jpg') }}" alt="Teflon Lined Ball Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">Specially designed with Teflon lining for handling corrosive
                            fluids and chemicals with excellent resistance properties.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <table class="spec-table">
                            <tr>
                                <td><strong class="spec-label">Pressure Rating</strong></td>
                                <td><span class="spec-value">Body 15 bar And Seat 10 bar</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Spark Test</strong></td>
                                <td><span class="spec-value">15KV</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Body</strong></td>
                                <td><span class="spec-value">DI With 3mm PFA Lining</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Ball and Internals</strong></td>
                                <td><span class="spec-value">SS With 3mm PFA/FEP lining</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Temperature</strong></td>
                                <td><span class="spec-value">Max 208°C</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Size</strong></td>
                                <td><span class="spec-value">1/2" To 8"</span></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 5: Cast 3 Way -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">CAST 3-WAY</div>
                    <p class="product-title">Cast 3 Way Ball Valves</p>
                    <p class="product-subtitle">Versatile directional control valves for complex systems</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve5.jpg') }}" alt="Cast 3 Way Ball Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">High-performance 3-way ball valves designed for flow direction
                            control in various industrial applications with multiple port options.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <table class="spec-table">
                            <tr>
                                <td><strong class="spec-label">Design STD</strong></td>
                                <td><span class="spec-value">API6D, ISO-17292</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Face To Face</strong></td>
                                <td><span class="spec-value">Manufacturer's Standard Size: 1/2" To 8"</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Body</strong></td>
                                <td><span class="spec-value">WCB/CF8/CF8M</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Ball and Stem</strong></td>
                                <td><span class="spec-value">SS304/316 / 316L</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Seat</strong></td>
                                <td><span class="spec-value">PTFE/RTFE (Glass / Carbon filled)</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Pressure Rating</strong></td>
                                <td><span class="spec-value">#150 And #300</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Bore</strong></td>
                                <td><span class="spec-value">Regular (Reduced) And Full Bore</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Port Type</strong></td>
                                <td><span class="spec-value">L Port / T Port</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Operation</strong></td>
                                <td><span class="spec-value">Manual and Actuated (Pneumatic / Electrical)</span></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 6: Top Entry -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">TOP ENTRY</div>
                    <p class="product-title">Top Entry Ball Valves</p>
                    <p class="product-subtitle">Easy maintenance valves with top access design</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve6.jpg') }}" alt="Top Entry Ball Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">The valves may be full bore or reduced bore and are with lever
                            operation (normally up to DN150/6") and Quarter turn gear operated for sizes DN200 and
                            higher. The valves are bi-directional and suitable for on/off and control applications.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <table class="spec-table">
                            <tr>
                                <td colspan="2" class="text-center"><strong>Applicable Standards</strong></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Design STD</strong></td>
                                <td><span class="spec-value">API6D / BS5351</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Face To Face</strong></td>
                                <td><span class="spec-value">ASME B16.10</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">To Suit</strong></td>
                                <td><span class="spec-value">Flanges as per ANSI B16.5</span></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-center"><strong>Technical Specifications</strong></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Size</strong></td>
                                <td><span class="spec-value">DN25 to DN 600 (1" to 24")</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Pressure Rating</strong></td>
                                <td><span class="spec-value">#150, #300, #600 and #900</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Body</strong></td>
                                <td><span class="spec-value">WCB/CF8/CF8M, Duplex SS etc</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Ball</strong></td>
                                <td><span class="spec-value">CF8/CF8M, Duplex SS etc</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Seat</strong></td>
                                <td><span class="spec-value">PTFE/ Carbon or glass filled PTFE</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">Seat Design</strong></td>
                                <td><span class="spec-value">Floating in small sizes and Trunnion mounting in larger
                                        sizes</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">General Application</strong></td>
                                <td><span class="spec-value">Petroleum processing, chemicals and process
                                        Industries</span></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 7: Actuated Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">ACTUATED</div>
                    <p class="product-title">Actuated Valves</p>
                    <p class="product-subtitle">Automated valve solutions with various actuation options</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve7.jpg') }}" alt="Actuated Ball Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">We supply actuated Ball valves and Butterfly Valves with
                            Pneumatic actuators (rack and Pinion / Scotch Yoke type) with on/off as well as Control
                            accessories. Weather proof / Ex proof accessories included.</p>

                        <h3 class="spec-title">Available Accessories</h3>

                        <table class="spec-table">
                            <tr>
                                <td><strong class="spec-label">1. Solenoid Valve</strong></td>
                                <td><span class="spec-value">For automated control</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">2. Limit Switchboxes</strong></td>
                                <td><span class="spec-value">With mechanical/PCF sensor</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">3. Air Filter Regulator</strong></td>
                                <td><span class="spec-value">For clean air supply</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">4. Positioners</strong></td>
                                <td><span class="spec-value">Pneumatic / electro Pneumatic</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">5. Quick Exhaust Valves</strong></td>
                                <td><span class="spec-value">Volume boosters / Air Lock relays</span></td>
                            </tr>
                            <tr>
                                <td><strong class="spec-label">6. Manual Overrides</strong></td>
                                <td><span class="spec-value">De-clutchable Gear Boxes</span></td>
                            </tr>
                        </table>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Product 8: Electrically Actuated -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">ELECTRIC</div>
                    <p class="product-title">Electrically Actuated Valves</p>
                    <p class="product-subtitle">Electric motor operated valves for remote control</p>
                </div>

                <div class="product-content">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve8.jpg') }}" alt="Electrically Actuated Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p class="product-description">Electrically operated Ball valves, Butterfly valves, gate valves
                            and globe valves can be supplied for ON/Off duty and control duty applications with various
                            voltage options and control configurations.</p>

                        <h3 class="spec-title">General Specifications</h3>

                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Actuator Type</span>
                                <span class="spec-value">Electric Motor Operated</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Supply Voltage</span>
                                <span class="spec-value">220V/110V/415V/380V/24V DC</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Enclosure</span>
                                <span class="spec-value">Weather/Flame Proof</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Control Type</span>
                                <span class="spec-value">ON-OFF/Modulating</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Manual Override</span>
                                <span class="spec-value">Wheel Type / Handwheel</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Valve Types</span>
                                <span class="spec-value">Ball, Butterfly, Gate, Globe</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Mounting</span>
                                <span class="spec-value">Direct/Flanged Mount</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Control Signals</span>
                                <span class="spec-value">4-20mA, 0-10V, Digital</span>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button class="buy-now-btn" type="button">Book Now</button>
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
            const tableRows = document.querySelectorAll('.spec-table tr');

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

            // Table row hover effects
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.background = 'rgba(0, 57, 105, 0.05)';
                });

                row.addEventListener('mouseleave', function() {
                    if (this.rowIndex % 2 === 0) {
                        this.style.background = 'rgba(0, 57, 105, 0.02)';
                    } else {
                        this.style.background = '';
                    }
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
                            <span>Inquiry for ${productName} submitted!</span>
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
