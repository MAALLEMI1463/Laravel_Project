<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details - RentCars</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background: #f8f9fa;
        }

        /* Header / Navigation */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 80px;
            background: white;
            position: relative;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .logo-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #1e88e5, #64b5f6);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        nav {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: #333;
            font-size: 16px;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #1e88e5;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .sign-in {
            background: transparent;
            border: none;
            color: #333;
            font-size: 16px;
            cursor: pointer;
            padding: 10px 20px;
        }

        .sign-up {
            background: #1e88e5;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .sign-up:hover {
            background: #1565c0;
        }

        /* Car Details Section */
        .car-details-section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 40px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1e88e5;
            text-decoration: none;
            font-size: 16px;
            margin-bottom: 30px;
            transition: gap 0.3s;
        }

        .back-button:hover {
            gap: 12px;
        }

        .details-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .car-image-section {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .discount-badge-large {
            position: absolute;
            top: 30px;
            right: 30px;
            background: #ff5252;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 18px;
        }

        .car-image-section img {
            width: 100%;
            max-width: 500px;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.15));
        }

        .car-info-section {
            padding: 60px;
        }

        .car-brand-detail {
            color: #1e88e5;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .car-model-detail {
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
        }

        .car-price-detail {
            font-size: 48px;
            font-weight: 700;
            color: #1e88e5;
            margin-bottom: 30px;
        }

        .car-price-detail span {
            font-size: 20px;
            color: #666;
            font-weight: 400;
        }

        .info-divider {
            width: 60px;
            height: 4px;
            background: #1e88e5;
            margin: 30px 0;
        }

        .description-title {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }

        .car-description {
            font-size: 16px;
            line-height: 1.8;
            color: #666;
            margin-bottom: 30px;
        }

        .features-section {
            margin-bottom: 40px;
        }

        .features-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            font-size: 15px;
        }

        .feature-icon {
            width: 24px;
            height: 24px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e88e5;
            font-size: 12px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-rent-now {
            flex: 2;
            background: #1e88e5;
            color: white;
            border: none;
            padding: 18px 30px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-rent-now:hover {
            background: #1565c0;
        }

        .btn-contact {
            flex: 1;
            background: transparent;
            color: #1e88e5;
            border: 2px solid #1e88e5;
            padding: 18px 30px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-contact:hover {
            background: #1e88e5;
            color: white;
        }

        /* Footer Section */
        footer {
            background: #1a1a1a;
            color: #fff;
            padding: 60px 80px 30px;
            margin-top: 80px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #fff;
        }

        .footer-column p {
            color: #999;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul li a {
            color: #999;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-column ul li a:hover {
            color: #1e88e5;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: #1e88e5;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 30px;
            text-align: center;
            color: #999;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 968px) {
            header {
                padding: 20px 40px;
            }

            nav {
                gap: 20px;
            }

            .car-details-section {
                margin: 40px auto;
                padding: 0 20px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .car-image-section {
                padding: 40px;
            }

            .car-info-section {
                padding: 40px;
            }

            .features-list {
                grid-template-columns: 1fr;
            }

            footer {
                padding: 50px 40px 30px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
            }

            nav {
                flex-direction: column;
                gap: 15px;
            }

            .car-model-detail {
                font-size: 32px;
            }

            .car-price-detail {
                font-size: 36px;
            }

            .action-buttons {
                flex-direction: column;
            }

            footer {
                padding: 40px 20px 30px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <div class="logo-icon">▷</div>
            RENTCARS
        </div>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            @auth
                <a href="{{ route('cars.create') }}">Add Car</a>
            @endauth
            <a href="#deals">Rental deals</a>
            <a href="#why">Why choose us</a>
        </nav>
        <div class="auth-buttons">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="sign-up">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="sign-in">Log in</a>
                <a href="{{ route('users.create') }}" class="sign-up">Sign up</a>
            @endauth
        </div>
    </header>

    <section class="car-details-section">
        <a href=""{{ route('home') }}"" class="back-button">← Back to Cars</a>

        <div class="details-container">
            <div class="details-grid">
                <div class="car-image-section">
                    @if($car->discount)
                        <div class="discount-badge-large">-{{ $car->discount }}% OFF</div>
                    @endif
                    <img src="{{ asset('Image/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}">
                </div>

                <div class="car-info-section">
                    <div class="car-brand-detail">{{ $car->brand }}</div>
                    <h1 class="car-model-detail">{{ $car->model }}</h1>
                    <div class="car-price-detail">${{ number_format($car->price, 2) }} <span>/ day</span></div>

                    <div class="info-divider"></div>
                @if($car->description)
                    <h3 class="description-title">Description</h3>
                    <p class="car-description">
                        {{ $car->description }}
                    </p>
                @endif

                    <div class="features-section">
                        <h3 class="description-title">Features</h3>
                        <div class="features-list">
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <span>V12 Engine</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <span>Automatic Transmission</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <span>Premium Sound System</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <span>GPS Navigation</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <span>Leather Interior</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <span>Climate Control</span>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-rent-now" onclick="rentCar()">Rent Now</button>
                        <button class="btn-contact" onclick="contactUs()">Contact</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>RENTCARS</h3>
                <p>Your trusted partner for car rentals. Get a car wherever and whenever you need it with ease and convenience.</p>
                <div class="social-links">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="Instagram">📷</a>
                    <a href="#" title="LinkedIn">in</a>
                </div>
            </div>

            <div class="footer-column">
                <h3>Company</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Partners</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Become a Renter</a></li>
                    <li><a href="#">Rental Deals</a></li>
                    <li><a href="#">How it Works</a></li>
                    <li><a href="#">Why Choose Us</a></li>
                    <li><a href="#">Locations</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 RentCars. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Sample car data - In real application, this would come from URL parameters or API
        const carData = {
            brand: 'LAMBORGHINI',
            model: 'Aventador',
            price: 850,
            discount: 15,
            description: 'The Lamborghini Aventador is a masterpiece of Italian engineering and design. With its powerful V12 engine, aerodynamic body, and luxurious interior, this supercar delivers an unforgettable driving experience.',
            image: 'https://www.freepnglogos.com/uploads/car-png/car-lamborghini-aventador-18.png',
            features: [
                'V12 Engine',
                'Automatic Transmission',
                'Premium Sound System',
                'GPS Navigation',
                'Leather Interior',
                'Climate Control'
            ]
        };

        function rentCar() {
            alert('Redirecting to booking page... (Frontend demo)');
            // In real application: window.location.href = '/book?car=' + carId;
        }

        function contactUs() {
            alert('Opening contact form... (Frontend demo)');
            // In real application: window.location.href = '/contact?about=' + carData.model;
        }

        // Function to load car details from URL parameters (for real implementation)
        function loadCarDetails() {
            // const urlParams = new URLSearchParams(window.location.search);
            // const carId = urlParams.get('id');
            // Fetch car data from API using carId
            // Then update the page content
        }
    </script>
</body>
</html>