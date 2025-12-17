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

        /* Materials Section */
        .materials-section {
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: var(--shadow);
            margin-top: 40px;
            border-top: 4px solid var(--accent);
        }

        .materials-title {
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .materials-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: var(--primary);
        }

        .materials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .material-item {
            background: linear-gradient(135deg, rgba(0, 57, 105, 0.03), rgba(0, 57, 105, 0.01));
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .material-item:hover {
            background: linear-gradient(135deg, rgba(0, 57, 105, 0.08), rgba(0, 57, 105, 0.04));
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: 0 8px 20px rgba(0, 57, 105, 0.1);
        }

        .material-name {
            font-weight: 600;
            color: var(--primary);
            font-size: 1rem;
            margin-bottom: 8px;
        }

        .material-grade {
            font-size: 0.85rem;
            color: var(--text-medium);
            font-family: 'Courier New', monospace;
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

    <!-- Main Content -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Gate, Globe & Check Valves</h1>
        </div>

        <!-- Product 1: Cast Valve -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">CAST VALVE</div>
                    <h2 class="product-title">Cast Valves</h2>
                    <p class="product-subtitle">High-performance valves for demanding applications</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/gatevalve1.jpg') }}" alt="Cast Valve"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Bonnet Type</span>
                                <span class="spec-value">Bolted OS & Y / Pressure Sealed</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Design STD</span>
                                <span class="spec-value">API 600/ BS1414/ API 6D</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Face To Face</span>
                                <span class="spec-value">As Per ASME B16.10</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">Butt Weld / Flanged Ends</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Testing Standard</span>
                                <span class="spec-value">As Per ISO 5208 / API598</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pr. Rating</span>
                                <span class="spec-value">#150 To #1500</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">1/2" To 24"</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body Bonnet</span>
                                <span class="spec-value">WCB / CF8/CF8M/LCB</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Wedge</span>
                                <span class="spec-value">WCB/C-15/CF8/CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Seat</span>
                                <span class="spec-value">13% Cr / Stellite-6 (Hard Face Welded)</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature Range</span>
                                <span class="spec-value">-100°C To 800°C</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Operators</span>
                                <span class="spec-value">Hand Wheel, Gear Box / Electric / Pn. Actuated</span>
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

        <!-- Product 2: Forged Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">FORGED VALVES</div>
                    <h2 class="product-title">Forged Valves (Gate, Globe and Check)</h2>
                    <p class="product-subtitle">High-performance forged construction for extreme conditions</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/gatevalve2.jpg') }}" alt="Forged Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Type</span>
                                <span class="spec-value">Bolted Bonnet OS & Y / Seal Welded</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Design Code</span>
                                <span class="spec-value">API 602</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">Screwed/ Socket Weld / Butt Weld</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Testing Standard</span>
                                <span class="spec-value">As Per API 598</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pr. Rating</span>
                                <span class="spec-value">#800 To #2500</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">10NB TO 50NB</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body & Bonnet</span>
                                <span class="spec-value">A105 / A182 F304/F316 /F316L/ Monel Etc.</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Wedge / Plug</span>
                                <span class="spec-value">WCB/C-15/CF8 / CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Seat</span>
                                <span class="spec-value">13% Cr / Stellite-6 (Hard Face Welded)</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature Range</span>
                                <span class="spec-value">-100°C To 800°C</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Operators</span>
                                <span class="spec-value">Hand Wheel, Electric</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Flanged Valves</span>
                                <span class="spec-value">Available as Optional. Cryogenic Valves With Testing Available.</span>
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

        <!-- Product 3: Dual Plate Check Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">DUAL PLATE</div>
                    <h2 class="product-title">Dual Plate Check Valves</h2>
                    <p class="product-subtitle">Compact design for efficient flow control</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/gatevalve3.jpg') }}" alt="Dual Plate Check Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Design STD</span>
                                <span class="spec-value">As Per API 6D/ API 594</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Face To Face</span>
                                <span class="spec-value">As Per ASME B16.10</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">Wafer/Lugged/Flanged</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Testing Standard</span>
                                <span class="spec-value">As Per API 598</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pr. Rating</span>
                                <span class="spec-value">#150 To #2500</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">2" To 24"</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body</span>
                                <span class="spec-value">DI/WCB/ CF8/CF8M/ LCB, Etc.</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Door</span>
                                <span class="spec-value">WCB / C-15/CF8/CF8M, Etc.</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Spring</span>
                                <span class="spec-value">Spring Steel/SS304/SS316/Inconel Etc.</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Metal Seat</span>
                                <span class="spec-value">13% Cr / Stellite-6 (Hard Face Welded)</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Soft Seat</span>
                                <span class="spec-value">EPDM/NBR/PTFE/VITON</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature Range</span>
                                <span class="spec-value">-100°C To 800°C</span>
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

        <!-- Product 4: Wafer Check Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">WAFER CHECK</div>
                    <h2 class="product-title">Wafer Check Valves</h2>
                    <p class="product-subtitle">Space-saving design for pipeline applications</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/gatevalve4.jpg') }}" alt="Wafer Check Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Design STD</span>
                                <span class="spec-value">As Per API 6D</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Face To Face</span>
                                <span class="spec-value">As Per ASME B16.10</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">As Per ASME B16.5</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Testing Standard</span>
                                <span class="spec-value">As Per API 6D</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pr. Rating</span>
                                <span class="spec-value">#150 TO #300</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">2" To 24"</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body/Disc</span>
                                <span class="spec-value">DI/WCB/CF8/CF8M/ LCB, Etc.</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Metal Seat</span>
                                <span class="spec-value">13% Cr / Stellite-6 (Hard Face)</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Soft Seat</span>
                                <span class="spec-value">EPDM/NBR/PTFE/VITON</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature Range</span>
                                <span class="spec-value">-100°C To 200°C</span>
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

        <!-- Product 5: Non-Slam Check Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">NON-SLAM</div>
                    <h2 class="product-title">Non-Slam Check Valves</h2>
                    <p class="product-subtitle">Silent operation for noise-sensitive applications</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/gatevalve5.jpg') }}" alt="Non-Slam Check Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Face To Face</span>
                                <span class="spec-value">API 594</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">Wafer Type</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Testing Standard</span>
                                <span class="spec-value">API 598</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pr. Rating</span>
                                <span class="spec-value">#150 To #300</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">1" To 8"</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body</span>
                                <span class="spec-value">CF8/CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Disc</span>
                                <span class="spec-value">CF8/CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Seat</span>
                                <span class="spec-value">Base Material / Stellite-6</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature Range</span>
                                <span class="spec-value">-100°C To 200°C</span>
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

        <!-- Product 6: Wafer Single Disc Check Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">SINGLE DISC</div>
                    <h2 class="product-title">Wafer Single Disc Check Valves</h2>
                    <p class="product-subtitle">Simple and reliable check valve design</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/gatevalve6.jpg') }}" alt="Wafer Single Disc Check Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <h3 class="spec-title">General Specifications</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Face To Face</span>
                                <span class="spec-value">EN 558-1 (Series16)</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Ends</span>
                                <span class="spec-value">Wafer Type</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Testing Standard</span>
                                <span class="spec-value">MSS-SP-61</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Pr. Rating</span>
                                <span class="spec-value">#150 To #300</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Size</span>
                                <span class="spec-value">2" To 24"</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Body</span>
                                <span class="spec-value">CA15 / CF8/CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Disc</span>
                                <span class="spec-value">C-15/CF8 / CF8M</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Seat</span>
                                <span class="spec-value">Base Material / ST 6 (Hard Face)</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Temperature Range</span>
                                <span class="spec-value">-100°C To 200°C</span>
                            </div>
                            <div class="spec-item" style="grid-column: span 2;">
                                <span class="spec-label">Features</span>
                                <span class="spec-value">Counter Weight option With/Without Hydraulic damping Available</span>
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

        <!-- Product 7: Electrically Actuated Valves -->
        <div class="product-grid">
            <div class="product-card">
                <div class="product-header">
                    <div class="product-badge">ELECTRIC</div>
                    <h2 class="product-title">Electrically Actuated Valves</h2>
                    <p class="product-subtitle">Automated control for modern industrial systems</p>
                </div>

                <div class="product-content">
                    <!-- Product Image - Full Height -->
                    <div class="product-image-container">
                        <img src="{{ asset('Asset/images/anzox/ballvalve8.jpg') }}" alt="Electrically Actuated Valves"
                            class="product-image">
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Specifications -->
                    <div class="specifications">
                        <p>Electrically operated Ball valves, Butterfly valves, gate valves and globe valves can be supplied for ON/OFF duty and control duty applications.</p>
                        <h3 class="spec-title">Key Features</h3>
                        <div class="spec-grid">
                            <div class="spec-item">
                                <span class="spec-label">Valve Types</span>
                                <span class="spec-value">Ball, Butterfly, Gate, Globe</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Operation</span>
                                <span class="spec-value">ON/OFF & Control Duty</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Actuation</span>
                                <span class="spec-value">Electric Actuators</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Control Options</span>
                                <span class="spec-value">Local & Remote Control</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Enclosure</span>
                                <span class="spec-value">Weatherproof & Explosion Proof</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Power Supply</span>
                                <span class="spec-value">24V DC to 480V AC</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Position Feedback</span>
                                <span class="spec-value">Limit Switches & Positioners</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Manual Override</span>
                                <span class="spec-value">Handwheel & Emergency Operation</span>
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


            // Material item hover effects
            const materialItems = document.querySelectorAll('.material-item');

            materialItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });

                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@endsection
