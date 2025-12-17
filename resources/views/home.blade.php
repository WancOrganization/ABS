@extends('layouts.base')
@section('content')
    <style>
        :root {
            --primary-dark: #002648;
            --primary-light: #00437a;
            --accent: #e6b400;
            --accent-light: #ffdd00;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --dark-gray: #6c757d;
            --text-dark: #212529;
            --text-light: #ffffff;
            --border-radius: 6px;
            --box-shadow: 0 10px 30px rgba(0, 38, 72, 0.1);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
            background-color: #fdfdfd;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            line-height: 1.2;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section {
            padding: 100px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 15px;
            display: inline-block;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--accent-light));
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .section-header p {
            max-width: 700px;
            margin: 30px auto 0;
            color: var(--dark-gray);
            font-size: 1.1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 32px;
            background-color: var(--primary-dark);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            background-color: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 67, 122, 0.2);
        }

        .btn-accent {
            background-color: var(--accent);
            color: var(--primary-dark);
        }

        .btn-accent:hover {
            background-color: var(--accent-light);
        }

        /* Header & Navigation */
        header {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(0, 38, 72, 0.08);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 20px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 38, 72, 0.2);
        }

        .logo-text {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--primary-dark);
        }

        .logo-text span {
            color: var(--accent);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 35px;
            position: relative;
        }

        nav ul li a {
            font-weight: 600;
            color: var(--primary-dark);
            font-size: 1.05rem;
            position: relative;
            padding: 5px 0;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background-color: var(--accent);
            transition: width 0.4s ease;
            border-radius: 2px;
        }

        nav ul li a:hover {
            color: var(--accent);
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-dark);
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(0, 38, 72, 0.05);
            transition: var(--transition);
        }

        .mobile-menu-btn:hover {
            background-color: rgba(0, 67, 122, 0.1);
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 38, 72, 0.85), rgba(0, 67, 122, 0.9)), url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-content {
            max-width: 850px;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.8rem;
            margin-bottom: 20px;
            color: white;
            line-height: 1.1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 35px;
            opacity: 0.9;
            max-width: 700px;
        }

        .hero-btns {
            display: flex;
            gap: 20px;
            margin-top: 40px;
        }

        /* About Section */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }

        .about-text h3 {
            color: var(--primary-dark);
            margin-bottom: 25px;
            font-size: 2rem;
            position: relative;
            padding-left: 20px;
        }

        .about-text h3::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 5px;
            background-color: var(--accent);
            border-radius: 2px;
        }

        .about-text p {
            margin-bottom: 25px;
            color: var(--dark-gray);
            font-size: 1.05rem;
        }

        .about-features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 40px;
        }

        .about-feature {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .about-feature i {
            color: var(--accent);
            font-size: 1.5rem;
            margin-top: 5px;
        }

        .about-image {
            position: relative;
        }

        .about-image-main {
            width: 100%;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        .about-image-main img {
            width: 100%;
            height: auto;
            transition: transform 0.8s ease;
        }

        .about-image:hover .about-image-main img {
            transform: scale(1.05);
        }

        .about-image-badge {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: var(--primary-dark);
            padding: 25px 20px;
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: 0 15px 30px rgba(230, 180, 0, 0.3);
        }

        .about-image-badge .years {
            font-size: 2.5rem;
            font-weight: 800;
            display: block;
            line-height: 1;
        }

        /* Features Section */
        .features {
            background-color: var(--light-gray);
            position: relative;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%2300437a' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 35px;
            position: relative;
            z-index: 1;
        }

        .feature-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 45px 35px;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-dark), var(--accent));
        }

        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 38, 72, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-dark);
            margin-bottom: 25px;
            height: 90px;
            width: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 38, 72, 0.05);
            border-radius: 50%;
            margin: 0 auto 25px;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            background-color: var(--primary-dark);
            color: white;
            transform: rotateY(180deg);
        }

        .feature-card h3 {
            color: var(--primary-dark);
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        /* Products Section */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 35px;
        }

        .product-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 38, 72, 0.15);
        }

        .product-img {
            height: 220px;
            background-color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .product-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent, rgba(0, 38, 72, 0.7));
        }

        .product-img i {
            font-size: 5rem;
            color: rgba(255, 255, 255, 0.8);
            z-index: 1;
        }

        .product-info {
            padding: 30px;
            position: relative;
        }

        .product-info h3 {
            color: var(--primary-dark);
            margin-bottom: 12px;
            font-size: 1.4rem;
        }

        .product-info p {
            color: var(--dark-gray);
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .product-tag {
            position: absolute;
            top: -15px;
            right: 20px;
            background-color: var(--accent);
            color: var(--primary-dark);
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
            box-shadow: 0 5px 15px rgba(230, 180, 0, 0.3);
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-light));
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--accent);
            margin-bottom: 10px;
            line-height: 1;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 500;
        }

        /* Contact Section */
        .contact-form-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
        }

        .contact-info {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-light));
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-info h3 {
            color: white;
            margin-bottom: 30px;
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 15px;
        }

        .contact-info h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent);
        }

        .contact-details {
            margin-top: 30px;
        }

        .contact-detail {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }

        .contact-detail i {
            color: var(--accent);
            font-size: 1.2rem;
            margin-right: 15px;
            margin-top: 5px;
        }

        .contact-form {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid var(--medium-gray);
            border-radius: var(--border-radius);
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(0, 67, 122, 0.1);
        }

        /* Footer */
        footer {
            background-color: var(--primary-dark);
            color: white;
            padding: 80px 0 30px;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--accent), var(--accent-light));
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            margin-bottom: 50px;
        }

        .footer-column h3 {
            color: white;
            margin-bottom: 25px;
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: var(--accent);
        }

        .footer-column p,
        .footer-column li {
            opacity: 0.8;
            margin-bottom: 12px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }

        .footer-column ul li i {
            color: var(--accent);
            margin-right: 12px;
            margin-top: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-link:hover {
            background-color: var(--accent);
            color: var(--primary-dark);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.7;
            font-size: 0.95rem;
        }

        /* Animations */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        .float-animation {
            animation: float 5s ease-in-out infinite;
        }

        /* Responsive Design */
        @media (max-width: 1100px) {
            .about-content {
                gap: 50px;
            }
        }

        @media (max-width: 992px) {
            .about-content {
                grid-template-columns: 1fr;
            }

            .contact-form-container {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 3.2rem;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            nav ul {
                position: fixed;
                top: 90px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 90px);
                background-color: white;
                flex-direction: column;
                align-items: center;
                padding-top: 60px;
                transition: left 0.4s ease;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                z-index: 999;
            }

            nav ul.active {
                left: 0;
            }

            nav ul li {
                margin: 0 0 30px 0;
            }

            .hero h1 {
                font-size: 2.8rem;
            }

            .hero-btns {
                flex-direction: column;
                align-items: flex-start;
            }

            .section {
                padding: 80px 0;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2.4rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .about-features {
                grid-template-columns: 1fr;
            }

            .feature-card,
            .product-card {
                padding: 35px 25px;
            }

            .contact-info,
            .contact-form {
                padding: 35px 25px;
            }
        }
    </style>
    <!-- Hero Section -->
    <div id="slider" class="inspiro-slider slider-fullscreen dots-dark arrows-dark dots-creative" data-fade="true"
        data-height-xs="360">
        <!-- Slide 1 -->
        <div class="slide kenburns background-image"
            style="background-image: url({{ asset('Asset/images/anzox/abscarousel1.jpg') }})">
            <div class="container">
                <div class="slide-captions text-center">
                    <!-- Captions -->
                    <div class="heading-text heading-section text-center animated fadeInUp visible" data-animate="fadeInUp">
                        <h3 class="fw-semibold" style="font-family: verdana; color:#ffdd00">DEDICATED WORKFORCE FOR PRODUCT
                        </h3>

                    </div>
                    <h1 class="text-danger ">
                    </h1>
                    <!-- end: Captions -->
                </div>
            </div>
        </div>
        <!-- end: Slide 1 -->

        <!-- Slide 2 -->
        <div class="slide kenburns"
            style="background-image: url({{ asset('Asset/images/anzox/abscarousel2.jpg') }}); opacity:0.9">
            <div class="container">
                <div class="slide-captions text-center">
                    <!-- Captions -->
                    <div class="heading-text heading-section text-center animated fadeInUp visible" data-animate="fadeInUp">
                        <h3 class="fw-semibold" style="font-family: verdana; color:#ffdd00">
                            EXCELLENT SOLUTION FOR EVERY PROCESS CHALLENGE
                        </h3>

                    </div>

                    <!-- end: Captions -->
                </div>
            </div>
        </div>
        <!-- end: Slide 2 -->


        <!-- Slide 3 -->
        <div class="slide kenburns" style="background-image: url({{ asset('Asset/images/anzox/abscarousel3.jpg') }})">
            <div class="container">
                <div class="slide-captions text-center">
                    <!-- Captions -->
                    <div class="heading-text heading-section text-center animated fadeInUp visible" data-animate="fadeInUp">
                        <h3 class="fw-semibold" style="font-family: verdana; color:#ffdd00">
                            IN HOUSE TESTING FACILITY
                        </h3>

                    </div>

                    <!-- end: Captions -->
                </div>
            </div>
        </div>
        <!-- end: Slide 3 -->


        <!-- Slide 4 -->
        <div class="slide kenburns" style="background-image: url({{ asset('Asset/images/anzox/abscarousel4.jpg') }})">
            <div class="container">
                <div class="slide-captions text-center">
                    <!-- Captions -->
                    <div class="heading-text heading-section text-center animated fadeInUp visible" data-animate="fadeInUp">
                        <h3 class="fw-semibold" style="font-family: verdana; color:#ffdd00">
                            EXCELLENT PRODUCT PERFORMANCE
                        </h3>

                    </div>
                    <!-- end: Captions -->
                </div>
            </div>
        </div>
        <!-- end: Slide 4 -->
    </div>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="container">
            <div class="section-header">
                <h2>About Our Company</h2>
                <p>Engineering excellence and innovation in industrial valve manufacturing since 1990</p>
            </div>

            <div class="about-content">
                <div class="about-text">
                    <h3>Leading Valve Manufacturer</h3>
                    <p>ABS Valves & Controls is a premier manufacturer of industrial valves, recognized for precision
                        engineering, reliability, and adherence to international quality standards.</p>
                    <p>Our state-of-the-art manufacturing facility in Navi Mumbai produces a comprehensive range of
                        valves including Butterfly, Ball, Gate, Globe, Check, and Cryogenic valves for diverse
                        industrial applications.</p>

                    <div class="about-features">
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>ISO 9001 Certified</h4>
                                <p>Quality management system certified</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-globe"></i>
                            <div>
                                <h4>Global Reach</h4>
                                <p>Exporting to 30+ countries worldwide</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-industry"></i>
                            <div>
                                <h4>Industry Expertise</h4>
                                <p>Serving diverse industrial sectors</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-cogs"></i>
                            <div>
                                <h4>Custom Solutions</h4>
                                <p>Tailored valve designs for specific needs</p>
                            </div>
                        </div>
                    </div>

                    <a href="#contact" class="btn" style="margin-top: 20px;">Get in Touch</a>
                </div>

                <div class="about-image">
                    {{-- <div class="about-image-main"> --}}
                    <div>
                        {{-- <span class="logo-default align-content-center">45 --}}
                        <img class="" src="{{ asset('Asset/images/anzox/ABS_Logo.png') }}" alt=""
                            width="70%"></span>
                    </div>
                    {{-- </div> --}}

                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section features" id="features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose ABS Valves</h2>
                <p>Our commitment to quality, innovation, and customer satisfaction sets us apart in the industry</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Certified Quality</h3>
                    <p>ISO 9001 certified manufacturing with API, ASME, and PED compliance for international standards.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h3>Industry Experience</h3>
                    <p>Over three decades serving oil & gas, power plants, petrochemical, marine, and desalination
                        industries.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Advanced Technology</h3>
                    <p>State-of-the-art CNC machines, testing equipment, and quality control systems ensure precision.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Technical Support</h3>
                    <p>Expert engineering team provides technical consultation, installation support, and after-sales
                        service.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section" id="products">
        <div class="container">
            <div class="section-header">
                <h2>Our Product Range</h2>
                <p>High-performance industrial valves engineered for reliability and precision</p>
            </div>

            <div class="products-single-row">
                <!-- Product 1: Butterfly Valves -->
                <div class="product-card-simple">
                    <div class="product-icon-container">
                        <span class="logo-default align-content-center">
                            <img class="" src="{{ asset('Asset/images/anzox/butterflyvalve1.png') }}"
                                alt="" width="240px"></span>
                        <div class="product-tag-simple">High Performance</div>
                    </div>

                    <div class="product-content-simple">
                        <h3>Butterfly Valves</h3>
                        <p>Double and triple offset valves for precise flow control with bubble-tight shut-off.</p>

                        {{-- <div class="product-specs-simple">
                            <span class="spec">
                                <i class="fas fa-arrows-alt-h"></i>
                                <small>2" - 72"</small>
                            </span>
                            <span class="spec">
                                <i class="fas fa-tachometer-alt"></i>
                                <small>Class 150-600</small>
                            </span>
                        </div> --}}

                        <a href="/butterfly-valve" class="btn-simple">
                            <span>View more</span>
                        </a>
                    </div>
                </div>

                <!-- Product 2: Ball Valves -->
                <div class="product-card-simple">
                    <div class="product-icon-container">
                        <span class="logo-default align-content-center">
                            <img class="" src="{{ asset('Asset/images/anzox/ballvalve7.jpg') }}" alt=""
                                width="200px"></span>
                        <div class="product-tag-simple mt-2">High Performance</div>
                    </div>

                    <div class="product-content-simple">
                        <h3>Ball Valves</h3>
                        <p>Floating and trunnion mounted with soft or metal seating for reliable isolation.</p>

                        {{-- <div class="product-specs-simple">
                            <span class="spec">
                                <i class="fas fa-arrows-alt-h"></i>
                                <small>½" - 60"</small>
                            </span>
                            <span class="spec">
                                <i class="fas fa-tachometer-alt"></i>
                                <small>Class 150-2500</small>
                            </span>
                        </div> --}}

                        <a href="/ball-valve" class="btn-simple">
                            <span>View more</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 3: Gate & Globe Valves -->
                <div class="product-card-simple">
                    <div class="product-icon-container">
                        <span class="logo-default align-content-center">
                            <img class="" src="{{ asset('Asset/images/anzox/gateglobevalve.jpg') }}" alt=""
                                width="240px"></span>
                        <div class="product-tag-simple mt-5">High Performance</div>
                    </div>

                    <div class="product-content-simple">
                        <h3>Gate & Globe Valves</h3>
                        <p>Manufactured to API 602/ISO 15761 standards for critical service applications.</p>

                        {{-- <div class="product-specs-simple">
                            <span class="spec">
                                <i class="fas fa-arrows-alt-h"></i>
                                <small>¼" - 24"</small>
                            </span>
                            <span class="spec">
                                <i class="fas fa-tachometer-alt"></i>
                                <small>Class 150-4500</small>
                            </span>
                        </div> --}}

                        <a href="/gate-globe-check-valve" class="btn-simple">
                            <span>View more</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 4: Check Valves -->
                <div class="product-card-simple">
                    <div class="product-icon-container">
                        <span class="logo-default align-content-center">
                            <img class="" src="{{ asset('Asset/images/anzox/plugvalve.jpg') }}" alt=""
                                width="220px"></span>
                        <div class="product-tag-simple mt-3">High Performance</div>
                    </div>

                    <div class="product-content-simple">
                        <h3>Plug Valves</h3>
                        <p>Swing and lift check valves for efficient backflow prevention with minimal pressure drop.</p>

                        {{-- <div class="product-specs-simple">
                            <span class="spec">
                                <i class="fas fa-arrows-alt-h"></i>
                                <small>2" - 48"</small>
                            </span>
                            <span class="spec">
                                <i class="fas fa-tachometer-alt"></i>
                                <small>Class 150-2500</small>
                            </span>
                        </div> --}}

                        <a href="/plug-valve" class="btn-simple">
                            <span>View more</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Products Single Row Layout */
        .products-single-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 50px;
        }

        /* Product Card Styles */
        .product-card-simple {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 38, 72, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card-simple::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-dark), var(--accent));
        }

        .product-card-simple:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 38, 72, 0.15);
        }

        /* Product Icon Container */
        .product-icon-container {
            position: relative;
            margin-bottom: 20px;
            text-align: center;
        }

        .product-icon-wrapper {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 15px;
        }

        .product-icon-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-dark));
            border-radius: 50%;
            opacity: 0.1;
        }

        .product-tag-simple {
            display: inline-block;
            background: var(--accent);
            color: var(--primary-dark);
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* Valve Animations */
        .valve-animation {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 70px;
            height: 70px;
        }

        .butterfly-animation .disc {
            position: absolute;
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.9);
            border: 3px solid var(--primary-dark);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
            transition: transform 0.6s ease;
        }

        .product-card-simple:hover .butterfly-animation .disc {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        .butterfly-animation .stem {
            position: absolute;
            width: 6px;
            height: 80px;
            background: var(--accent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 3px;
        }

        .ball-animation .ball {
            position: absolute;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.9);
            border: 3px solid var(--primary-dark);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            overflow: hidden;
        }

        .ball-animation .ball::before {
            content: '';
            position: absolute;
            width: 25px;
            height: 100%;
            background: var(--accent);
            left: 50%;
            transform: translateX(-50%);
            transition: transform 0.6s ease;
        }

        .product-card-simple:hover .ball-animation .ball::before {
            transform: translateX(-50%) rotate(90deg);
        }

        .ball-animation .stem {
            position: absolute;
            width: 6px;
            height: 40px;
            background: var(--accent);
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 3px;
        }

        .gate-animation .gate {
            position: absolute;
            width: 40px;
            height: 60px;
            background: rgba(255, 255, 255, 0.9);
            border: 3px solid var(--primary-dark);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: transform 0.6s ease;
        }

        .product-card-simple:hover .gate-animation .gate {
            transform: translate(-50%, calc(-50% - 10px));
        }

        .gate-animation .stem {
            position: absolute;
            width: 6px;
            height: 30px;
            background: var(--accent);
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 3px;
        }

        .check-animation .disc {
            position: absolute;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.9);
            border: 3px solid var(--primary-dark);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(30deg);
            transition: transform 0.6s ease;
            border-radius: 2px;
        }

        .product-card-simple:hover .check-animation .disc {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        .check-animation .hinge {
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--accent);
            border-radius: 50%;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
        }

        /* Product Content */
        .product-content-simple {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-content-simple h3 {
            color: var(--primary-dark);
            font-size: 1.3rem;
            margin-bottom: 12px;
            text-align: center;
        }

        .product-content-simple p {
            color: var(--dark-gray);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 20px;
            text-align: center;
            flex: 1;
        }

        .product-specs-simple {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .spec {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }

        .spec i {
            color: var(--accent);
            font-size: 1.1rem;
        }

        .spec small {
            color: var(--primary-dark);
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Simple Button */
        .btn-simple {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--primary-dark);
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-align: center;
            margin-top: auto;
        }

        .btn-simple:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 67, 122, 0.2);
        }

        .btn-simple i {
            font-size: 0.9rem;
            transition: transform 0.3s ease;
        }

        .btn-simple:hover i {
            transform: translateX(3px);
        }

        /* Materials Indicator */
        .materials-indicator {
            background: linear-gradient(to right, rgba(0, 38, 72, 0.05), rgba(0, 67, 122, 0.08));
            border-radius: 8px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            border-left: 4px solid var(--accent);
        }

        .materials-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-dark);
            font-weight: 600;
        }

        .materials-title i {
            color: var(--accent);
            font-size: 1.2rem;
        }

        .materials-list {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .material-item {
            background: white;
            color: var(--primary-dark);
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid rgba(0, 38, 72, 0.1);
            transition: all 0.3s ease;
        }

        .material-item:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .products-single-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .products-single-row {
                grid-template-columns: 1fr;
                max-width: 400px;
                margin: 0 auto 40px;
            }

            .materials-indicator {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .product-icon-wrapper {
                width: 80px;
                height: 80px;
            }

            .valve-animation {
                width: 60px;
                height: 60px;
            }

            .butterfly-animation .disc {
                width: 50px;
                height: 50px;
            }

            .ball-animation .ball {
                width: 40px;
                height: 40px;
            }

            .gate-animation .gate {
                width: 35px;
                height: 50px;
            }
        }
    </style>

    <script>
        // Add hover effects for product cards
        document.addEventListener('DOMContentLoaded', function() {
            const productCards = document.querySelectorAll('.product-card-simple');

            productCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
            });
        });
    </script>

    <!-- Stats Section -->
    <section class="section stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">1990</div>
                    <div class="stat-label">Established</div>
                </div>

                <div class="stat-item">
                    <div class="stat-number">1500+</div>
                    <div class="stat-label">Clients Worldwide</div>
                </div>

                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Countries Served</div>
                </div>

                <div class="stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Valves Delivered</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="contact">
        <div class="container">
            <div class="section-header">
                <h2>Get In Touch</h2>
                <p>Contact us for inquiries, technical specifications, or custom valve solutions</p>
            </div>

            <div class="contact-form-container">
                <div class="contact-info text-light">
                    <h3>Contact Information</h3>
                    <p>Reach out to our team for expert advice, product information, or to request a quote for your
                        specific requirements.</p>

                    <div class="contact-details">
                        <div class="contact-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Company Address</h4>
                                <p>GROUND FLOOR, PLOT NO 225, SHOP NO -9, TIN SHED, DARUKHANA, KOLSA BUNDER ROAD, MUMBAI –
                                    400010</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Phone</h4>
                                <p>+91-98924 24640</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p>absvalves123@gmail.com<br>info@absvalves.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <form id="contactForm">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <input type="text" id="company" name="company">
                        </div>

                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn mb-0" style="width: 100%;">Send Message <i
                                    class="fas fa-paper-plane" style="margin-left: 10px;"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('mainNav').classList.toggle('active');
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('#mainNav a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mainNav').classList.remove('active');
                document.querySelector('#mobileMenuBtn i').classList.remove('fa-times');
                document.querySelector('#mobileMenuBtn i').classList.add('fa-bars');
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 90,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Simple form validation
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();

            if (name && email && message) {
                // In a real application, you would send data to a server here
                // For demo purposes, show a success message
                alert('Thank you for your inquiry! Our team will contact you within 24 hours.');
                this.reset();
            } else {
                alert('Please fill in all required fields.');
            }
        });

        // Add animation on scroll (simple version)
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.feature-card, .product-card, .stat-item').forEach(el => {
            observer.observe(el);
        });
    </script>
@endsection
