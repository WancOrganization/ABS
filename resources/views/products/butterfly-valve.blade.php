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
                <h1 class="page-title">Butterfly Valves</h1>
            </div>

            <!-- Product 1: Resilient Seated Wafer -->
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-header">
                        <div class="product-badge">RESILIENT</div>
                        <p class="product-title">Resilient Seated Wafer Butterfly Valve</p>
                        <p class="product-subtitle">API609 / BS5155 compliant design for various applications</p>
                    </div>

                    <div class="product-content">
                        <!-- Product Image -->
                        <div class="product-image-container">
                            <img src="{{ asset('Asset/images/anzox/butterflyvalve1.png') }}"
                                alt="Resilient Seated Wafer Butterfly Valve" class="product-image">
                            <div class="image-overlay"></div>
                        </div>

                        <!-- Specifications -->
                        <div class="specifications">
                            <p class="product-description">The valves may be wafer type / lugged wafer type with lever
                                operation (normally up to DN150 (6")), quarter turn gear operated and actuated operated for
                                sizes DN200 and higher. The valves are bi-directional and suitable for on/off and control
                                applications.</p>

                            <h3 class="spec-title">General Specifications</h3>

                            <table class="spec-table">
                                <tr>
                                    <td><strong class="spec-label">Design STD</strong></td>
                                    <td><span class="spec-value">API609 / BS5155/AWWA C150/IS13095</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Face To Face</strong></td>
                                    <td><span class="spec-value">ASME B16.10 / IS13095</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">To Suit</strong></td>
                                    <td><span class="spec-value">Flanges As Per ANSI B16.5 #150, / BS10</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Size</strong></td>
                                    <td><span class="spec-value">DN40 To DN 900 (1.5" To 36")</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Body</strong></td>
                                    <td><span class="spec-value">CI/DI/WCB/CFB/CFBM Etc.</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Disc</strong></td>
                                    <td><span class="spec-value">DI/WCB/CFB/CFBM/NAB</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Seat</strong></td>
                                    <td><span class="spec-value">NBR/EDM/VITON/SILICON / Food Grades</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">General Applications</strong></td>
                                    <td><span class="spec-value">Water Treatment Plants, Utility Lines, HVAC, Gases, Oil And
                                            Compressed Air With Powder</span></td>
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

            <!-- Product 2: Flanged End Resilient Seated -->
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-header">
                        <div class="product-badge">FLANGED</div>
                        <p class="product-title">Flanged End Resilient Seated Butterfly Valves</p>
                        <p class="product-subtitle">High-performance valves for industrial applications</p>
                    </div>

                    <div class="product-content">
                        <!-- Product Image -->
                        <div class="product-image-container">
                            <img src="{{ asset('Asset/images/anzox/butterflyvalve2.png') }}"
                                alt="Flanged End Resilient Seated Butterfly Valve" class="product-image">
                            <div class="image-overlay"></div>
                        </div>

                        <!-- Specifications -->
                        <div class="specifications">
                            <p class="product-description">Designed for demanding applications with flanged connections for
                                easy installation and maintenance.</p>

                            <h3 class="spec-title">General Specifications</h3>

                            <table class="spec-table">
                                <tr>
                                    <td><strong class="spec-label">Design STD</strong></td>
                                    <td><span class="spec-value">API609 / BS5155/AWWA C150/IS13095</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Face To Face</strong></td>
                                    <td><span class="spec-value">ASME B16.10 / IS13095</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">To Suit</strong></td>
                                    <td><span class="spec-value">Flanges As Per ANSI B16.5 #150, / BS10</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Size</strong></td>
                                    <td><span class="spec-value">DN40 To DN 900 (1.5" To 36")</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Body</strong></td>
                                    <td><span class="spec-value">CI/DI/WCB/CFB/CFBM Etc.</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Disc</strong></td>
                                    <td><span class="spec-value">DI/WCB/CFB/CFBM/NAB</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Seat</strong></td>
                                    <td><span class="spec-value">NBR/EDM/VITON/SILICON / Food Grades</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Pressure Rating</strong></td>
                                    <td><span class="spec-value">PN10 And PN16</span></td>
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

            <!-- Product 3: Double Offset -->
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-header">
                        <div class="product-badge">DOUBLE OFFSET</div>
                        <p class="product-title">Double Offset Butterfly Valves</p>
                        <p class="product-subtitle">High-performance valves for demanding applications</p>
                    </div>

                    <div class="product-content">
                        <!-- Product Image -->
                        <div class="product-image-container">
                            <img src="{{ asset('Asset/images/anzox/butterflyvalve3.png') }}"
                                alt="Double Offset Butterfly Valve" class="product-image">
                            <div class="image-overlay"></div>
                        </div>

                        <!-- Specifications -->
                        <div class="specifications">
                            <p class="product-description">The valves may be wafer type / lugged wafer type / flanged type.
                                The valves are bi-directional and suitable for manual and auto operation (pneumatic /
                                electrical) for on/off and control applications. The valves can be soft seated or metal
                                seated.</p>

                            <h3 class="spec-title">General Specifications</h3>

                            <table class="spec-table">
                                <tr>
                                    <td><strong class="spec-label">Design STD</strong></td>
                                    <td><span class="spec-value">API609 / BS5155/AWWA C150/IS13095</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Face To Face</strong></td>
                                    <td><span class="spec-value">ASME B16.10 / IS13095</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">To Suit</strong></td>
                                    <td><span class="spec-value">Flanges As Per ANSI B16.5 #150, / #300</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Pressure Rating</strong></td>
                                    <td><span class="spec-value">#150 And #300</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Size</strong></td>
                                    <td><span class="spec-value">DN50 To DN 600 (1.5" To 24")</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Body</strong></td>
                                    <td><span class="spec-value">WCB/CF8/CFBM Etc.</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Disc</strong></td>
                                    <td><span class="spec-value">CF8/CF8M/NAB</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Soft Seat</strong></td>
                                    <td><span class="spec-value">RTFE, PTFE, UHMWPE (Up to 200°C)</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Metal Seat</strong></td>
                                    <td><span class="spec-value">SS316 Etc. (Up to 500°C)</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">General Applications</strong></td>
                                    <td><span class="spec-value">Gases like Nitrogen, Ammonia, Chlorine, Air including
                                            HVAC, Steam, Potable Water, Petrol, Diesel and other hydrocarbons, liquids with
                                            abrasive and suspended particles</span></td>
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

            <!-- Product 4: Triple Offset Metal Seated -->
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-header">
                        <div class="product-badge">TRIPLE OFFSET</div>
                        <p class="product-title">Triple Offset Butterfly Valves [Metal Seated]</p>
                        <p class="product-subtitle">Wafer and flanged valves for high-temperature applications</p>
                    </div>

                    <div class="product-content">
                        <!-- Product Image -->
                        <div class="product-image-container">
                            <img src="{{ asset('Asset/images/anzox/butterflyvalve4.png') }}"
                                alt="Triple Offset Butterfly Valve" class="product-image">
                            <div class="image-overlay"></div>
                        </div>

                        <!-- Specifications -->
                        <div class="specifications">
                            <p class="product-description">High-performance triple offset butterfly valves with metal
                                seating for extreme temperature applications and demanding service conditions.</p>

                            <h3 class="spec-title">General Specifications</h3>

                            <table class="spec-table">
                                <tr>
                                    <td colspan="2" class="text-center"><strong>Applicable Standards</strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Design STD</strong></td>
                                    <td><span class="spec-value">ANSI B16.34 DIN 3840</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Flange Drilling</strong></td>
                                    <td><span class="spec-value">ANSI B16.5, ANSI B16.47 (Series A & B)</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Face To Face</strong></td>
                                    <td><span class="spec-value">ISO 5752, ANSI B16.10, API 609</span></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center"><strong>For flanged valves & API 609 for wafer
                                            and lugged design of suitable class</strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Temperature Range</strong></td>
                                    <td><span class="spec-value">From -50°C To 500°C</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Leakage</strong></td>
                                    <td><span class="spec-value">As Per ISO 5208 And EN12266-1 (Rate A)</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Valve Inspection & Testing</strong></td>
                                    <td><span class="spec-value">API 598</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Top Mounting</strong></td>
                                    <td><span class="spec-value">ISO 5211</span></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center"><strong>Material of Construction</strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Body and Disc</strong></td>
                                    <td><span class="spec-value">WCB/LCB/CF8/CF8M, Etc. (With Stellited seats)</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Seat</strong></td>
                                    <td><span class="spec-value">SS316 / Duplex Stainless Steels (Solid/ Laminated With
                                            Graphite)</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Size & Pressure Rating</strong></td>
                                    <td><span class="spec-value">#150 DN 150(6") To DN1200 (48")<br>#300 DN 150 (6") To
                                            DN600 (24")</span></td>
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

            <!-- Product 5: Teflon Lined -->
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-header">
                        <div class="product-badge">TEFLON LINED</div>
                        <p class="product-title">Teflon Lined Butterfly Valves</p>
                        <p class="product-subtitle">Corrosion-resistant valves for chemical applications</p>
                    </div>

                    <div class="product-content">
                        <!-- Product Image -->
                        <div class="product-image-container">
                            <img src="{{ asset('Asset/images/anzox/butterflyvalve5.png') }}"
                                alt="Teflon Lined Butterfly Valve" class="product-image">
                            <div class="image-overlay"></div>
                        </div>

                        <!-- Specifications -->
                        <div class="specifications">
                            <p class="product-description">Lined butterfly valves are used for highly corrosive
                                applications like concentrated acids and alkali with excellent chemical resistance.</p>

                            <h3 class="spec-title">General Specifications</h3>

                            <table class="spec-table">
                                <tr>
                                    <td><strong class="spec-label">Size Range</strong></td>
                                    <td><span class="spec-value">DN40 To DN 600</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Body</strong></td>
                                    <td><span class="spec-value">DI / WCB With Replaceable / Moulded PTFE / FEP / PFA Liner
                                            Of 3mm Thick</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Disc</strong></td>
                                    <td><span class="spec-value">SS304 / SS316 With Minimum 3mm Thick PFA Moulding</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Pressure Rating</strong></td>
                                    <td><span class="spec-value">PN10 Up to 300NB And PN6 Above 300NB</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Body Ends</strong></td>
                                    <td><span class="spec-value">PN10 Up to 300NB And PN6 Above 300NB</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Actuator Mounting Flange</strong></td>
                                    <td><span class="spec-value">Wafer / Lugged Up To 300NB And Double Flanged Above
                                            300NB</span></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center"><strong>Manufacturing Standards</strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Design & Dimensions Standard</strong></td>
                                    <td><span class="spec-value">API 609</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">Test Standard</strong></td>
                                    <td><span class="spec-value">ISO 9393-2 / API 598 / BS EN 12266-1; 2003</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">F to F Dimension</strong></td>
                                    <td><span class="spec-value">API 609 CATEGORY 'A'</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="spec-label">End Connection</strong></td>
                                    <td><span class="spec-value">ANSI B16.5; 150#</span></td>
                                </tr>
                            </table>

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
